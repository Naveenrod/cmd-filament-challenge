<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-3">
                Request a Service Quote
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Get a free, no-obligation quote for our professional services
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-8">
            <form wire:submit="submit">
                {{ $this->form }}
                
                <div class="mt-8">
                    <button 
                        type="submit" 
                        class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors"
                    >
                        Submit Quote Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <x-filament-actions::modals />
</div>