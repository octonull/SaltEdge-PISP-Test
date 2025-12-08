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
                    Initiate a new payment for a customer. Select a template to see required fields.
                </p>
            </div>
        </div>
        <div class="mt-5 md:mt-0 md:col-span-2">
            <form action="{{ route('payments.store') }}" method="POST" id="paymentForm">
                @csrf
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                        <!-- Customer Selection -->
                        <div>
                            <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer *</label>
                            <select name="customer_id" id="customer_id" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('customer_id') border-red-300 @enderror">
                                <option value="">Select a customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $duplicatePayment->customer_id ?? request('customer_id')) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->identifier }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Provider Selection -->
                        <div>
                            <label for="provider_code" class="block text-sm font-medium text-gray-700">Provider *</label>
                            <select name="provider_code" id="provider_code" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('provider_code') border-red-300 @enderror">
                                <option value="">Select a provider</option>
                                @foreach($providers['data'] as $provider)
                                    <option value="{{ $provider['code'] }}" data-name="{{ $provider['name'] }}" {{ old('provider_code', $duplicatePayment->provider_code ?? '') == $provider['code'] ? 'selected' : '' }}>
                                        {{ $provider['name'] }} ({{ $provider['code'] }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="provider_name" id="provider_name" value="{{ old('provider_name', $duplicatePayment->provider_name ?? '') }}">
                            @error('provider_code')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Template Selection -->
                        <div>
                            <label for="template_identifier" class="block text-sm font-medium text-gray-700">Payment Template *</label>
                            <select name="template_identifier" id="template_identifier" required
                                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('template_identifier') border-red-300 @enderror">
                                <option value="">Select a template</option>
                                @foreach($templates['data'] as $template)
                                    <option value="{{ $template['identifier'] }}" {{ old('template_identifier', $duplicatePayment->template_identifier ?? '') == $template['identifier'] ? 'selected' : '' }}>
                                        {{ $template['description'] }} ({{ $template['identifier'] }})
                                    </option>
                                @endforeach
                            </select>
                            @error('template_identifier')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Amount and Currency -->
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-4">
                                <label for="amount" class="block text-sm font-medium text-gray-700">Amount *</label>
                                <input type="number" name="amount" id="amount" step="0.01" min="0.01" value="{{ old('amount', $duplicatePayment->amount ?? '') }}" required
                                    class="mt-2 px-3 py-3 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('amount') border-red-300 @enderror">
                                @error('amount')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2">
                                <label for="currency" class="block text-sm font-medium text-gray-700">Currency *</label>
                                <input type="text" name="currency" id="currency" value="{{ old('currency', $duplicatePayment->currency ?? 'EUR') }}" maxlength="3" required
                                    class="mt-2 px-3 py-3 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('currency') border-red-300 @enderror">
                                @error('currency')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Loading Message -->
                        <div id="loadingMessage" class="hidden">
                            <div class="flex items-center justify-center p-4 bg-blue-50 rounded-md">
                                <svg class="animate-spin h-5 w-5 mr-3 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-sm text-blue-600">Loading template fields...</span>
                            </div>
                        </div>

                        <!-- Dynamic Payment Fields Container -->
                        <div id="paymentFieldsContainer" class="hidden space-y-6">
                            <div class="border-t border-gray-200 pt-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-6">Payment Details</h4>
                                <div id="requiredFields" class="space-y-6"></div>
                            </div>

                            <div id="optionalFieldsSection" class="hidden border-t border-gray-200 pt-6">
                                <h4 class="text-sm font-medium text-gray-700 mb-6">Optional Fields</h4>
                                <div id="optionalFields" class="space-y-6"></div>
                            </div>
                        </div>

                        <!-- Template Selection Prompt -->
                        <div id="templatePrompt" class="p-4 bg-gray-50 rounded-md">
                            <p class="text-sm text-gray-600">Please select a payment template to see the required fields.</p>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                        <a href="{{ route('payments.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancel
                        </a>
                        <button type="submit" id="submitButton" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Create Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-fill data from server
const autoFillData = @json($autoFillData);

// Update provider name on selection
document.getElementById('provider_code').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    document.getElementById('provider_name').value = selectedOption.getAttribute('data-name') || '';
});

// Handle template selection and load fields
document.getElementById('template_identifier').addEventListener('change', async function() {
    const templateIdentifier = this.value;
    const loadingMessage = document.getElementById('loadingMessage');
    const fieldsContainer = document.getElementById('paymentFieldsContainer');
    const templatePrompt = document.getElementById('templatePrompt');
    const requiredFieldsDiv = document.getElementById('requiredFields');
    const optionalFieldsDiv = document.getElementById('optionalFields');
    const optionalSection = document.getElementById('optionalFieldsSection');

    // Clear previous fields
    requiredFieldsDiv.innerHTML = '';
    optionalFieldsDiv.innerHTML = '';

    if (!templateIdentifier) {
        fieldsContainer.classList.add('hidden');
        templatePrompt.classList.remove('hidden');
        return;
    }

    // Show loading
    templatePrompt.classList.add('hidden');
    fieldsContainer.classList.add('hidden');
    loadingMessage.classList.remove('hidden');

    try {
        const response = await fetch(`/payment-templates/${templateIdentifier}`);
        if (!response.ok) {
            throw new Error('Failed to fetch template details');
        }

        const template = await response.json();
        const paymentFields = template.payment_fields || [];

        // Separate required and optional fields
        const requiredFields = paymentFields.filter(field => !field.optional);
        const optionalFields = paymentFields.filter(field => field.optional);

        // Generate required fields
        requiredFields.forEach(field => {
            const fieldElement = createFieldElement(field, true);
            requiredFieldsDiv.appendChild(fieldElement);
        });

        // Generate optional fields
        if (optionalFields.length > 0) {
            optionalSection.classList.remove('hidden');
            optionalFields.forEach(field => {
                const fieldElement = createFieldElement(field, false);
                optionalFieldsDiv.appendChild(fieldElement);
            });
        } else {
            optionalSection.classList.add('hidden');
        }

        // Show the fields container
        loadingMessage.classList.add('hidden');
        fieldsContainer.classList.remove('hidden');

    } catch (error) {
        console.error('Error loading template:', error);
        loadingMessage.classList.add('hidden');
        templatePrompt.innerHTML = '<p class="text-sm text-red-600">Failed to load template fields. Please try again.</p>';
        templatePrompt.classList.remove('hidden');
    }
});

// Create field element based on field definition
function createFieldElement(field, isRequired) {
    const div = document.createElement('div');

    // Auto-fill certain fields
    let defaultValue = '';
    if (autoFillData.hasOwnProperty(field.name)) {
        defaultValue = autoFillData[field.name];
    }

    const fieldId = `payment_attributes_${field.name}`;
    const fieldName = `payment_attributes[${field.name}]`;
    const requiredAttr = isRequired ? 'required' : '';
    const requiredLabel = isRequired ? ' *' : '';

    // Create label
    const label = document.createElement('label');
    label.setAttribute('for', fieldId);
    label.className = 'block text-sm font-medium text-gray-700';
    label.textContent = field.english_name + requiredLabel;
    div.appendChild(label);

    // Create appropriate input based on field nature
    let input;
    if (field.nature === 'select' && field.field_options) {
        input = document.createElement('select');
        input.className = 'mt-2 block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md';

        const emptyOption = document.createElement('option');
        emptyOption.value = '';
        emptyOption.textContent = `Select ${field.english_name}`;
        input.appendChild(emptyOption);

        field.field_options.forEach(option => {
            const opt = document.createElement('option');
            opt.value = option.option_value;
            opt.textContent = option.english_name;
            opt.selected = option.selected || false;
            input.appendChild(opt);
        });
    } else if (field.nature === 'number') {
        input = document.createElement('input');
        input.type = 'number';
        input.step = '0.01';
        input.className = 'mt-2 px-3 py-3 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md';
    } else if (field.nature === 'date') {
        input = document.createElement('input');
        input.type = 'date';
        input.className = 'mt-2 px-3 py-3 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md';
    } else {
        // Default to text input
        input = document.createElement('input');
        input.type = field.nature === 'password' ? 'password' : 'text';
        input.className = 'mt-2 px-3 py-3 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md';
    }

    input.id = fieldId;
    input.name = fieldName;
    if (requiredAttr) input.required = true;
    if (defaultValue) input.value = defaultValue;

    // Add validation pattern if available
    if (field.extra && field.extra.validation_regexp) {
        input.pattern = field.extra.validation_regexp;
    }

    div.appendChild(input);

    // Add help text if available
    if (field.localized_name && field.localized_name !== field.english_name) {
        const helpText = document.createElement('p');
        helpText.className = 'mt-1 text-xs text-gray-500';
        helpText.textContent = field.localized_name;
        div.appendChild(helpText);
    }

    return div;
}

// Form submission - no special handling needed since fields are already in proper format
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    // Enable submit button feedback
    const submitButton = document.getElementById('submitButton');
    submitButton.disabled = true;
    submitButton.textContent = 'Creating Payment...';
});

// Trigger template loading on page load if duplicating a payment
@if($duplicatePayment)
document.addEventListener('DOMContentLoaded', function() {
    // Trigger provider name update
    const providerSelect = document.getElementById('provider_code');
    const selectedOption = providerSelect.options[providerSelect.selectedIndex];
    document.getElementById('provider_name').value = selectedOption.getAttribute('data-name') || '';

    // Trigger template loading
    const templateSelect = document.getElementById('template_identifier');
    if (templateSelect.value) {
        templateSelect.dispatchEvent(new Event('change'));
    }
});
@endif
</script>
@endsection
