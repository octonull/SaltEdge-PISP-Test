@extends('layouts.app')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-gray-900">Payment Providers</h1>
            <p class="mt-2 text-sm text-gray-700">Browse available payment providers that support payment initiation.</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($providers as $provider)
            <div class="relative rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm hover:border-gray-400">
                <div class="flex items-center space-x-3">
                    @if(!empty($provider['logo_url']))
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full" src="{{ $provider['logo_url'] }}" alt="{{ $provider['name'] }}">
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        <p class="text-sm font-medium text-gray-900">{{ $provider['name'] }}</p>
                        <p class="text-sm text-gray-500 truncate">{{ $provider['code'] }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm text-gray-500">
                        <span class="truncate">{{ $provider['country_code'] ?? 'N/A' }}</span>
                    </div>
                    @if(isset($provider['supported_payment_templates']) && count($provider['supported_payment_templates']) > 0)
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach(array_slice($provider['supported_payment_templates'], 0, 3) as $template)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $template }}
                                </span>
                            @endforeach
                            @if(count($provider['supported_payment_templates']) > 3)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    +{{ count($provider['supported_payment_templates']) - 3 }} more
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3">
                <div class="text-center bg-white shadow sm:rounded-lg py-12">
                    <p class="text-sm text-gray-500">No providers found.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
