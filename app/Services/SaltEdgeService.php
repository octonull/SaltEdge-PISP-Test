<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SaltEdgeService
{
    protected string $apiUrl;

    protected string $appId;

    protected string $secret;

    protected ?string $privateKeyPath;

    protected int $signatureExpiresIn;

    public function __construct()
    {
        $this->apiUrl = config('saltedge.api_url');
        $this->appId = config('saltedge.app_id');
        $this->secret = config('saltedge.secret');
        $this->privateKeyPath = config('saltedge.private_key_path');
        $this->signatureExpiresIn = config('saltedge.signature_expires_in');
    }

    /**
     * Create a new customer
     */
    public function createCustomer(string $identifier): array
    {
        return $this->request('POST', '/customers', [
            'data' => [
                'identifier' => $identifier,
            ],
        ]);
    }

    /**
     * List all customers
     */
    public function listCustomers(): array
    {
        return $this->request('GET', '/customers');
    }

    /**
     * Create a new payment
     */
    public function createPayment(string $customerId, array $paymentData): array
    {
        return $this->request('POST', '/payments/create', [
            'data' => $paymentData,
        ]);
    }

    /**
     * Show payment details
     */
    public function showPayment(string $paymentId): array
    {
        return $this->request('GET', "/payments/{$paymentId}");
    }

    /**
     * Refresh payment status
     */
    public function refreshPayment(string $paymentId): array
    {
        return $this->request('PUT', "/payments/{$paymentId}/refresh");
    }

    /**
     * List providers
     */
    public function listProviders(array $filters = []): array
    {
        return $this->request('GET', '/providers', [], $filters);
    }

    /**
     * Show provider details
     */
    public function showProvider(string $code): array
    {
        return $this->request('GET', "/providers/{$code}");
    }

    /**
     * List payment templates
     */
    public function listPaymentTemplates(): array
    {
        return $this->request('GET', '/payment_templates');
    }

    /**
     * Get a specific payment template with field definitions
     */
    public function getPaymentTemplate(string $identifier): array
    {
        return $this->request('GET', "/payment_templates/{$identifier}");
    }

    /**
     * Make an authenticated request to Salt Edge API
     */
    protected function request(string $method, string $endpoint, array $body = [], array $query = []): array
    {
        $url = $this->apiUrl.$endpoint;

        // Encode body once for both signature and request
        $bodyString = empty($body) ? '' : json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $headers = $this->buildHeaders($method, $endpoint, $bodyString, $query);

        $request = Http::withHeaders($headers);

        $response = match (strtoupper($method)) {
            'GET' => $request->get($url, $query),
            'POST' => $request->withBody($bodyString, 'application/json')->post($url),
            'PUT' => $request->withBody($bodyString, 'application/json')->put($url),
            'DELETE' => $request->withBody($bodyString, 'application/json')->delete($url),
            default => throw new \InvalidArgumentException("Unsupported HTTP method: {$method}"),
        };

        if ($response->failed()) {
            Log::error('Salt Edge API Error', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            throw new \Exception('Salt Edge API request failed: '.$response->body());
        }

        return $response->json();
    }

    /**
     * Build request headers with authentication and signature
     */
    protected function buildHeaders(string $method, string $endpoint, string $bodyString, array $query = []): array
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'App-id' => $this->appId,
            'Secret' => $this->secret,
        ];

        // Add signature for LIVE mode
        if ($this->privateKeyPath && file_exists($this->privateKeyPath)) {
            $expiresAt = time() + $this->signatureExpiresIn;
            $url = $this->apiUrl.$endpoint;

            // Add query parameters to URL for signature calculation
            if (! empty($query)) {
                $url .= '?'.http_build_query($query);
            }

            $signature = $this->generateSignature($expiresAt, $method, $url, $bodyString);

            $headers['Expires-at'] = (string) $expiresAt;
            $headers['Signature'] = $signature;
        }

        return $headers;
    }

    /**
     * Generate request signature
     * Format: base64(sha256_signature(private_key, "expires_at|METHOD|url|body"))
     */
    protected function generateSignature(int $expiresAt, string $method, string $url, string $body): string
    {
        $method = strtoupper($method);
        $message = "{$expiresAt}|{$method}|{$url}|{$body}";

        $privateKey = openssl_pkey_get_private(file_get_contents($this->privateKeyPath));

        if ($privateKey === false) {
            throw new \Exception('Failed to load private key');
        }

        openssl_sign($message, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        openssl_free_key($privateKey);

        return base64_encode($signature);
    }
}
