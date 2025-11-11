<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class CallbackVerifier
{
    protected ?string $publicKeyPath;

    public function __construct()
    {
        $this->publicKeyPath = config('saltedge.public_key_path');
    }

    /**
     * Verify callback signature
     * Signature format: base64(sha256(callback_url|post_body))
     */
    public function verify(string $callbackUrl, string $postBody, string $signature): bool
    {
        if (! $this->publicKeyPath || ! file_exists($this->publicKeyPath)) {
            Log::warning('Salt Edge public key not found, skipping signature verification');

            return true; // Allow callbacks in development mode without public key
        }

        $message = $callbackUrl.'|'.$postBody;
        $signatureBinary = base64_decode($signature);

        $publicKey = openssl_pkey_get_public(file_get_contents($this->publicKeyPath));

        if ($publicKey === false) {
            Log::error('Failed to load Salt Edge public key');

            return false;
        }

        $result = openssl_verify(
            $message,
            $signatureBinary,
            $publicKey,
            OPENSSL_ALGO_SHA256
        );

        openssl_free_key($publicKey);

        return $result === 1;
    }
}
