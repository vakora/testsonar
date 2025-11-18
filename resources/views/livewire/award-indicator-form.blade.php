<div class="space-y-6">
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">شاخصهای تندیس</h2>
        <button wire:click="saveAllAnswers"
            class="px-4 py-2 text-white rounded-lg fi-ac-btn-action bg-primary-600 hover:bg-primary-700">
            ذخیره همه شاخصها
        </button>
    </div>

    @if ($indicators->isEmpty())
        <div class="p-4 text-yellow-800 bg-yellow-50 rounded-lg">
            {{ __('No award indicators are available for this company\'s product groups.') }}
        </div>
    @endif

    @foreach ($indicators as $indicator)
        <div class="p-6 mb-4 bg-white rounded-lg shadow">


            @if ($indicator->description)
                <p class="mb-4 text-gray-600">{{ $indicator->description }}</p>
            @endif

            <div class="space-y-4">
                @foreach ($indicator->questions as $question)
                    <div class="pt-4 border-t">
                        <div class="flex justify-between items-center mb-2">
                            <label class="font-medium text-gray-700">{{ $question->question_text }}</label>
                            @php
                                $fieldName = "question_{$question->id}";
                            @endphp
                            @if (!empty($formData[$fieldName]))
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-green-800 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                    پاسخ داده شده
                                </span>
                            @endif
                        </div>
                        <select wire:model="formData.question_{{ $question->id }}"
                            class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">پاسخ مورد نظر را انتخاب کنید</option>
                            @foreach ($question->options as $option)
                                <option value="{{ $option->id }}">
                                    {{ $option->option_text }} ({{ $option->score }} {{ __('points') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach

                <div class="pt-4 mt-4 border-t">
                    <label class="block mb-2 font-medium text-gray-700">یادداشت</label>
                    <textarea wire:model="notes.{{ $indicator->id }}" class="w-full rounded-md border-gray-300 shadow-sm" rows="3"
                        placeholder="یادداشت نظارتی خود را وارد کنید."></textarea>
                </div>
            </div>
        </div>
    @endforeach
</div>
