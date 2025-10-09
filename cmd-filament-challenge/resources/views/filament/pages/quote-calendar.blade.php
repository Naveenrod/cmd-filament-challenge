<x-filament-panels::page>
    <div class="space-y-4">
        @php
            $quotes = $this->getScheduledQuotes();
        @endphp

        @if($quotes->isEmpty())
            <div class="text-center py-12">
                <div class="text-gray-400 mb-2">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">No Scheduled Quotes</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Scheduled quotes will appear here</p>
            </div>
        @else
            @foreach($quotes as $date => $dayQuotes)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                    </h3>
                    
                    <div class="space-y-3">
                        @foreach($dayQuotes as $quote)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3">
                                            <span class="font-medium text-gray-900 dark:text-white">
                                                {{ $quote->booking_date->format('g:i A') }}
                                            </span>
                                            <span class="text-sm text-gray-500">
                                                {{ $quote->duration }} hours
                                            </span>
                                            <x-filament::badge :color="$quote->service->value">
                                                {{ $quote->service->label() }}
                                            </x-filament::badge>
                                        </div>
                                        <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">
                                            <strong>{{ $quote->name }}</strong> - {{ $quote->phone }}
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $quote->address }}
                                        </p>
                                        @if($quote->notes)
                                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 italic">
                                                {{ $quote->notes }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ $quote->formatted_final_price }}
                                        </p>
                                        <a 
                                            href="{{ route('filament.admin.resources.quotes.view', $quote) }}"
                                            class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400"
                                        >
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-filament-panels::page>