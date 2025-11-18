<div>
    @if ($company)
        <form wire:submit.prevent="save" class="space-y-6">
            {{ $this->form }} {{-- This renders the entire Filament form --}}

            <div class="pt-5 mt-8 border-t border-gray-200 dark:border-gray-700">
                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="inline-flex items-center justify-center gap-1 px-4 py-2 text-sm font-medium text-white transition-colors border border-transparent rounded-lg shadow outline-none fi-ac-btn-action filament-button filament-button-size-md focus:ring-offset-2 focus:ring-2 focus:ring-inset focus:ring-white bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700 dark:bg-custom-600 dark:hover:bg-custom-500 dark:focus:bg-custom-700 dark:focus:ring-offset-custom-700">
                        <x-filament::loading-indicator wire:loading wire:target="save" class="w-5 h-5 mr-2" />
                        <span>ذخیره تغییرات</span>
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="p-4 rounded-md bg-red-50 dark:bg-red-900/10">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-red-400 dark:text-red-500" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm-.293-9.707a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-300">Company Not Loaded</h3>
                    <div class="mt-2 text-sm text-red-700 dark:text-red-400">
                        <p>خطا در بارگذاری اسناد مرتبط با پرونده شرکت صورت گرفت.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
