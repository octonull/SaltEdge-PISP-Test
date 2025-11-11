@extends('layouts.app')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-gray-900">Payment Templates</h1>
            <p class="mt-2 text-sm text-gray-700">Available payment templates for different regions and payment types.</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($templates as $template)
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900">{{ $template['name'] ?? $template['identifier'] ?? 'Unknown Template' }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $template['identifier'] ?? 'N/A' }}</p>

                    @if(!empty($template['description']))
                        <p class="mt-2 text-sm text-gray-600">{{ $template['description'] }}</p>
                    @endif

                    @if(isset($template['fields']) && count($template['fields']) > 0)
                        <div class="mt-4">
                            <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wide">Required Fields</h4>
                            <ul class="mt-2 space-y-1">
                                @foreach($template['fields'] as $field)
                                    <li class="flex items-center text-sm text-gray-600">
                                        <svg class="h-4 w-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        {{ is_array($field) ? ($field['name'] ?? $field['id'] ?? 'Unknown') : $field }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3">
                <div class="text-center bg-white shadow sm:rounded-lg py-12">
                    <p class="text-sm text-gray-500">No templates found.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
