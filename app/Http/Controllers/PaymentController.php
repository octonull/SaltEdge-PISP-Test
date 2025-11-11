<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Services\SaltEdgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        protected SaltEdgeService $saltEdge
    ) {}

    public function index(): View
    {
        $payments = Payment::query()
            ->with('customer')
            ->latest()
            ->get();

        return view('payments.index', compact('payments'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $providers = $this->saltEdge->listProviders(['payment_initiation' => true, 'country_code' => 'HU']);
        $templates = $this->saltEdge->listPaymentTemplates();

        return view('payments.create', compact('customers', 'providers', 'templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'provider_code' => 'required|string',
            'provider_name' => 'required|string',
            'template_identifier' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'payment_attributes' => 'required|array',
        ]);

        try {
            $customer = Customer::findOrFail($validated['customer_id']);

            $paymentData = [
                'customer_id' => $customer->saltedge_customer_id,
                'provider_code' => $validated['provider_code'],
                'return_to' => config('saltedge.return_url'),
                'template_identifier' => $validated['template_identifier'],
                'payment_attributes' => $validated['payment_attributes'],
            ];

            $response = $this->saltEdge->createPayment(
                $customer->saltedge_customer_id,
                $paymentData
            );

            $payment = Payment::create([
                'customer_id' => $customer->id,
                'saltedge_payment_id' => $response['data']['id'],
                'provider_code' => $validated['provider_code'],
                'provider_name' => $validated['provider_name'],
                'payment_url' => $response['data']['payment_url'],
                'status' => $response['data']['status'],
                'end_to_end_id' => $response['data']['end_to_end_id'] ?? null,
                'template_identifier' => $validated['template_identifier'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'payment_attributes' => $validated['payment_attributes'],
            ]);

            return redirect($response['data']['payment_url']);
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create payment: '.$e->getMessage());
        }
    }

    public function show(Payment $payment): View
    {
        $payment->load(['customer', 'callbacks' => function ($query) {
            $query->latest();
        }]);

        try {
            $freshData = $this->saltEdge->showPayment($payment->saltedge_payment_id);
            $payment->update(['status' => $freshData['data']['status']]);
        } catch (\Exception $e) {
            // Continue with cached data if API fails
        }

        return view('payments.show', compact('payment'));
    }

    public function return(): View
    {
        return view('payments.return');
    }
}
