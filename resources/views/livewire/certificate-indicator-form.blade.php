<div>
    @if (empty($indicators))
        <div class="p-4 mb-4 text-yellow-700 bg-yellow-100 rounded-lg">
            هیچ شاخصی یافت نشد. لطفا مطمئن شوید که شاخص های گواهینامه در سیستم تعریف شده اند.
        </div>
    @else
        <div class="mb-4 text-right">
            <button type="button" wire:click="saveAllIndicators"
                class="filament-button fi-ac-btn-action filament-button-size-md inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset dark:focus:ring-offset-0 min-h-[2.25rem] px-4 text-sm text-white shadow focus:ring-white border-transparent bg-primary-600 hover:bg-primary-500 focus:bg-primary-700 focus:ring-offset-primary-700 filament-page-button-action">
                <svg xmlns="http://www.w3.org/2000/svg" class="-mr-1 ml-1 w-5 h-5 rtl:mr-1 rtl:-ml-1" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                </svg>
                ذخیره همه تغییرات
            </button>
        </div>

        @foreach ($indicators as $indicator)
            <div class="overflow-hidden mb-6 bg-white rounded-xl shadow dark:bg-gray-800">
                <div class="flex justify-between items-center px-4 py-3 bg-gray-100 dark:bg-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                        {{ $indicator['title'] ?? 'بدون عنوان' }}
                    </h3>

                    <div class="flex space-x-2 rtl:space-x-reverse">
                        @php
                            $indicatorExists = $company->certificateIndicators->contains($indicator['id']);
                        @endphp

                        <button type="button" wire:click="saveIndicator({{ $indicator['id'] }})"
                            style="background-color:rgb(37, 99, 235)"
                            class="filament-button fi-ac-btn-action filament-button-size-sm inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset dark:focus:ring-offset-0 min-h-[2rem] px-3 text-sm text-white shadow focus:ring-white border-transparent bg-success-600 hover:bg-success-500 focus:bg-success-700 focus:ring-offset-success-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            ذخیره این شاخص
                        </button>

                        @if ($indicatorExists)
                            <button type="button" wire:click="removeIndicator({{ $indicator['id'] }})"
                                style="background-color:rgb(217,119,6)"
                                class="filament-button bg-custom-600 fi-btn-color-primary filament-button-size-sm inline-flex items-center justify-center py-1 gap-1 font-medium rounded-lg border transition-colors outline-none focus:ring-offset-2 focus:ring-2 focus:ring-inset dark:focus:ring-offset-0 min-h-[2rem] px-3 text-sm text-white shadow focus:ring-white border-transparent bg-danger-600 hover:bg-danger-500 focus:bg-danger-700 focus:ring-offset-danger-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                حذف این شاخص
                            </button>
                        @endif
                    </div>
                </div>

                @if (!empty($indicator['description']))
                    <div class="px-4 py-2 text-sm text-gray-600 bg-gray-50 dark:bg-gray-700 dark:text-gray-200">
                        {{ $indicator['description'] }}
                    </div>
                @endif

                <div class="p-4">
                    @if (empty($indicator['questions']))
                        <div class="p-3 text-yellow-700 bg-yellow-50 rounded border border-yellow-200">
                            هیچ سوالی برای این شاخص تعریف نشده است.
                        </div>
                    @else
                        @foreach ($indicator['questions'] as $question)
                            <div class="pb-4 mb-4 border-b last:border-0">
                                <div class="flex justify-between mb-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                        {{ $question['title'] ?? 'بدون عنوان' }} ({{ $question['max_score'] ?? '0' }}
                                        امتیاز)
                                    </label>

                                    @if (!empty($answers[$question['id']]))
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-green-800 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                            پاسخ داده شده
                                        </span>
                                    @endif
                                </div>

                                @if (empty($question['options']))
                                    <div class="p-2 text-sm text-red-700 bg-red-50 rounded border border-red-200">
                                        هیچ گزینه‌ای برای این سوال تعریف نشده است.
                                    </div>
                                @else
                                    <select wire:model="answers.{{ $question['id'] }}"
                                        class="w-full text-sm rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-800 focus:ring focus:ring-opacity-50 focus:ring-primary-500 focus:border-primary-500">
                                        <option value="">انتخاب کنید</option>
                                        @foreach ($question['options'] as $option)
                                            <option value="{{ $option['id'] }}">{{ $option['title'] ?? 'بدون عنوان' }}
                                                ({{ $option['score'] ?? '0' }} امتیاز)
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    <div class="mt-4">
                        <label
                            class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">یادداشت‌ها</label>
                        <textarea wire:model="notes.{{ $indicator['id'] }}" rows="3"
                            class="w-full text-sm rounded-md border-gray-300 shadow-sm dark:border-gray-700 dark:bg-gray-800 focus:ring focus:ring-opacity-50 focus:ring-primary-500 focus:border-primary-500"
                            placeholder="یادداشت های این شاخص را وارد کنید"></textarea>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
