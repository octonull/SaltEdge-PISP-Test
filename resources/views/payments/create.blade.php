@extends('layouts.app')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('payments.index') }}" class="text-sm text-blue-600 hover:text-blue-900">&larr; Back to Payments</a>
    </div>

    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="md:col-span-1">
            <div class="px-4 sm:px-0">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Create Payment</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Initiate a new payment for a customer.
                </p>
            </div>
        </div>
        <div class="mt-5 md:mt-0 md:col-span-2">
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                        <div>
                            <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer</label>
                            <select name="customer_id" id="customer_id" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('customer_id') border-red-300 @enderror">
                                <option value="">Select a customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', request('customer_id')) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->identifier }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="provider_code" class="block text-sm font-medium text-gray-700">Provider</label>
                            <select name="provider_code" id="provider_code" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('provider_code') border-red-300 @enderror">
                                <option value="">Select a provider</option>
                                @foreach($providers['data'] as $provider)
                                    <option value="{{ $provider['code'] }}" data-name="{{ $provider['name'] }}" {{ old('provider_code') == $provider['code'] ? 'selected' : '' }}>
                                        {{ $provider['name'] }} ({{ $provider['code'] }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="provider_name" id="provider_name" value="{{ old('provider_name') }}">
                            @error('provider_code')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="template_identifier" class="block text-sm font-medium text-gray-700">Payment Template</label>
                            <select name="template_identifier" id="template_identifier" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('template_identifier') border-red-300 @enderror">
                                <option value="">Select a template</option>
                                @foreach($templates['data'] as $template)
                                    <option value="{{ $template['identifier'] }}" {{ old('template_identifier') == $template['identifier'] ? 'selected' : '' }}>
                                        {{ $template['description'] }} ({{ $template['identifier'] }})
                                    </option>
                                @endforeach
                            </select>
                            @error('template_identifier')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-4">
                                <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                                <input type="number" name="amount" id="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('amount') border-red-300 @enderror">
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2">
                                <label for="currency" class="block text-sm font-medium text-gray-700">Currency</label>
                                <input type="text" name="currency" id="currency" value="{{ old('currency', 'EUR') }}" maxlength="3" required
                                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('currency') border-red-300 @enderror">
                                @error('currency')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="payment_attributes" class="block text-sm font-medium text-gray-700">Payment Attributes (JSON)</label>
                            <textarea name="payment_attributes_json" id="payment_attributes" rows="10" required
                                class="mt-1 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md @error('payment_attributes') border-red-300 @enderror">{{ old('payment_attributes_json', '{}') }}</textarea>
                            @error('payment_attributes')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-sm text-gray-500">
                                Example: {"creditor_name": "John Doe", "creditor_iban": "GB33BUKB20201555555555"}
                            </p>
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                        <a href="{{ route('payments.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Create Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('provider_code').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    document.getElementById('provider_name').value = selectedOption.getAttribute('data-name') || '';
});

document.querySelector('form').addEventListener('submit', function(e) {
    try {
        var jsonInput = document.getElementById('payment_attributes').value;
        var parsed = JSON.parse(jsonInput);

        var hiddenInputs = document.querySelectorAll('input[name^="payment_attributes["]');
        hiddenInputs.forEach(function(input) {
            input.remove();
        });

        for (var key in parsed) {
            if (parsed.hasOwnProperty(key)) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'payment_attributes[' + key + ']';
                input.value = parsed[key];
                this.appendChild(input);
            }
        }

        document.getElementById('payment_attributes').disabled = true;
    } catch (error) {
        e.preventDefault();
        alert('Invalid JSON in Payment Attributes field');
    }
});
</script>
@endsection
