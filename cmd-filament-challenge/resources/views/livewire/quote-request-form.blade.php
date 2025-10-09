{{-- resources/views/livewire/quote-request-form.blade.php --}}
<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            Request a Service Quote
        </h1>
        <p class="text-gray-600 dark:text-gray-400">
            Get a free quote for our professional services
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <form wire:submit="submit">
            {{ $this->form }}
            
            <div class="mt-6">
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
                >
                    Submit Quote Request
                </button>
            </div>
        </form>
    </div>

    <x-filament-actions::modals />
</div>