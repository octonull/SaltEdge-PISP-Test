<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\SaltEdgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        protected SaltEdgeService $saltEdge
    ) {}

    public function index(): View
    {
        $customers = Customer::query()
            ->withCount('payments')
            ->latest()
            ->get();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => 'required|string|max:255',
        ]);

        try {
            $response = $this->saltEdge->createCustomer($validated['identifier']);

            // Log the response for debugging
            \Log::info('Salt Edge Create Customer Response', ['response' => $response]);

            // Check if response has the expected structure
            if (! isset($response['data']['customer_id'])) {
                throw new \Exception('Invalid response structure from Salt Edge API. Response: '.json_encode($response));
            }

            $customer = Customer::create([
                'saltedge_customer_id' => $response['data']['customer_id'],
                'identifier' => $validated['identifier'],
            ]);

            return redirect()
                ->route('customers.show', $customer)
                ->with('success', 'Customer created successfully');
        } catch (\Exception $e) {
            \Log::error('Failed to create customer', [
                'error' => $e->getMessage(),
                'identifier' => $validated['identifier'],
            ]);

            return back()
                ->withInput()
                ->with('error', 'Failed to create customer: '.$e->getMessage());
        }
    }

    public function show(Customer $customer): View
    {
        $customer->load(['payments' => function ($query) {
            $query->latest();
        }]);

        return view('customers.show', compact('customer'));
    }
}
