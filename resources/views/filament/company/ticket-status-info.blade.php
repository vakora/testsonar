<div class="p-4 space-y-4 border border-gray-300 rounded-lg dark:border-gray-600">
    @props([
        'record' => null,
    ])
    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
        تاریخچه وضعیت
    </h3>

    <ul class="space-y-2 text-sm">
        <li class="flex items-center justify-between">
            <span class="text-gray-600 dark:text-gray-400">تاریخ ایجاد:</span>
            <span class="font-mono text-gray-800 dark:text-gray-200">
                {{ $record->created_at->format('Y/m/d H:i') }}
            </span>
        </li>

        @if ($record->resolved_at)
            <li class="flex items-center justify-between">
                <span class="text-gray-600 dark:text-gray-400">تاریخ حل شدن:</span>
                <span class="font-mono text-gray-800 dark:text-gray-200">
                    {{ $record->resolved_at->format('Y/m/d H:i') }}
                </span>
            </li>
        @endif

        @if ($record->closed_at)
            <li class="flex items-center justify-between">
                <span class="text-gray-600 dark:text-gray-400">تاریخ بسته شدن:</span>
                <span class="font-mono text-gray-800 dark:text-gray-200">
                    {{ $record->closed_at->format('Y/m/d H:i') }}
                </span>
            </li>
        @endif

        @if ($record->last_message_at)
            <li class="flex items-center justify-between">
                <span class="text-gray-600 dark:text-gray-400">آخرین پاسخ:</span>
                <span class="font-mono text-gray-800 dark:text-gray-200">
                    {{ $record->last_message_at->format('Y/m/d H:i') }}
                </span>
            </li>
        @endif
    </ul>
</div>
