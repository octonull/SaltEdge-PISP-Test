<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentCallback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CallbackController extends Controller
{
    public function success(Request $request): JsonResponse
    {
        return $this->handleCallback($request, 'success');
    }

    public function failure(Request $request): JsonResponse
    {
        return $this->handleCallback($request, 'failure');
    }

    public function notify(Request $request): JsonResponse
    {
        return $this->handleCallback($request, 'notify');
    }

    protected function handleCallback(Request $request, string $type): JsonResponse
    {
        $data = $request->input('data');

        Log::info("Salt Edge {$type} callback received", ['data' => $data]);

        $payment = Payment::where('saltedge_payment_id', $data['payment_id'])->first();

        if (! $payment) {
            Log::error('Payment not found for callback', ['payment_id' => $data['payment_id']]);

            return response()->json(['error' => 'Payment not found'], 404);
        }

        PaymentCallback::create([
            'payment_id' => $payment->id,
            'callback_type' => $type,
            'payload' => $data,
        ]);

        if (isset($data['status'])) {
            $payment->update(['status' => $data['status']]);
        }

        return response()->json(['success' => true]);
    }
}
