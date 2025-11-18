<div class="p-6">
    <div class="mb-6">
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">
            ارزیابی شرکت: {{ $company->name }}
        </h3>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            لطفاً فایل‌های مورد نیاز را آپلود کنید.
        </p>
    </div>

    <form wire:submit="save">
        {{ $this->form }}

        <div class="flex justify-end mt-6">
            <x-filament::button type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove>ذخیره فایل‌ها</span>
                <span wire:loading>در حال ذخیره...</span>
            </x-filament::button>
        </div>
    </form>

    <x-filament-actions::modals />
</div>
