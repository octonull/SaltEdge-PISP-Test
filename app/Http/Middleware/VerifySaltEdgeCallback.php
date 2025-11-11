<?php

namespace App\Http\Middleware;

use App\Services\CallbackVerifier;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySaltEdgeCallback
{
    public function __construct(
        protected CallbackVerifier $verifier
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $signature = $request->header('Signature');

        if (! $signature) {
            return response()->json(['error' => 'Missing signature'], 401);
        }

        $callbackUrl = $request->fullUrl();
        $postBody = $request->getContent();

        if (! $this->verifier->verify($callbackUrl, $postBody, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        return $next($request);
    }
}
