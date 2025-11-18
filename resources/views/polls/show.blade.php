<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $poll->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if ($userCompleted)
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <p class="font-bold">Thank you!</p>
                            <p>You have already completed this poll.</p>
                        </div>

                        <!-- Poll Results Section -->
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold mb-4">Poll Results</h3>

                            @foreach ($questions as $index => $question)
                                <div class="mb-8 p-4 border rounded-lg">
                                    <div class="mb-3">
                                        <h4 class="text-lg font-medium">
                                            {{ $index + 1 }}. {{ $question->question_text }}
                                        </h4>
                                    </div>

                                    <div class="ml-4">
                                        @if ($question->question_type === 'text')
                                            <!-- Show user's text response -->
                                            @if(isset($userResponses[$question->id]))
                                                <p class="text-gray-700 p-2 bg-gray-50 rounded">
                                                    {{ $userResponses[$question->id] }}
                                                </p>
                                            @else
                                                <p class="text-gray-500 italic">No response provided</p>
                                            @endif

                                        @elseif (in_array($question->question_type, ['single_choice', 'yes_no', 'rating']))
                                            <!-- Show selected option and totals -->
                                            @foreach ($question->options as $option)
                                                <div class="mb-3">
                                                    <div class="flex items-center">
                                                        <span class="w-1/3">{{ $option->option_text }}</span>

                                                        @php
                                                            $totalResponses = $question->responses->count();
                                                            $optionResponses = $question->responses->where('option_id', $option->id)->count();
                                                            $percentage = $totalResponses > 0 ? round(($optionResponses / $totalResponses) * 100) : 0;
                                                            $userSelected = isset($userResponses[$question->id]) && $userResponses[$question->id] == $option->id;
                                                        @endphp

                                                        <div class="w-2/3 flex items-center">
                                                            <div class="relative w-full bg-gray-200 h-4 rounded-full mr-2">
                                                                <div class="absolute top-0 left-0 h-4 rounded-full {{ $userSelected ? 'bg-blue-500' : 'bg-gray-400' }}"
                                                                    style="width: {{ $percentage }}%">
                                                                </div>
                                                            </div>
                                                            <span class="text-sm text-gray-600 min-w-[45px]">{{ $percentage }}%</span>
                                                            <span class="text-sm text-gray-500">({{ $optionResponses }})</span>

                                                            @if($userSelected)
                                                                <span class="ml-2 text-blue-500">✓</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach

                                        @elseif ($question->question_type === 'multiple_choice')
                                            <!-- Show multiple choice results -->
                                            @foreach ($question->options as $option)
                                                <div class="mb-3">
                                                    <div class="flex items-center">
                                                        <span class="w-1/3">{{ $option->option_text }}</span>

                                                        @php
                                                            $totalResponses = $question->responses->groupBy('poll_response_id')->count();
                                                            $optionResponses = $question->responses->where('option_id', $option->id)->count();
                                                            $percentage = $totalResponses > 0 ? round(($optionResponses / $totalResponses) * 100) : 0;
                                                            $userSelected = isset($userResponses[$question->id]) &&
                                                                is_array($userResponses[$question->id]) &&
                                                                in_array($option->id, $userResponses[$question->id]);
                                                        @endphp

                                                        <div class="w-2/3 flex items-center">
                                                            <div class="relative w-full bg-gray-200 h-4 rounded-full mr-2">
                                                                <div class="absolute top-0 left-0 h-4 rounded-full {{ $userSelected ? 'bg-blue-500' : 'bg-gray-400' }}"
                                                                    style="width: {{ $percentage }}%">
                                                                </div>
                                                            </div>
                                                            <span class="text-sm text-gray-600 min-w-[45px]">{{ $percentage }}%</span>
                                                            <span class="text-sm text-gray-500">({{ $optionResponses }})</span>

                                                            @if($userSelected)
                                                                <span class="ml-2 text-blue-500">✓</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        @if (session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="mb-6">
                            <h3 class="text-lg font-semibold">{{ $poll->description }}</h3>
                        </div>

                        <form method="POST" action="{{ route('polls.submit', $poll) }}">
                            @csrf

                            @foreach ($questions as $index => $question)
                                <div class="mb-8 p-4 border rounded-lg @if($question->is_required) border-blue-200 @endif">
                                    <div class="mb-3">
                                        <h4 class="text-lg font-medium">
                                            {{ $index + 1 }}. {{ $question->question_text }}
                                            @if ($question->is_required) <span class="text-red-500">*</span> @endif
                                        </h4>
                                    </div>

                                    <div class="ml-4">
                                        <!-- Your existing form fields remain unchanged -->
                                        @if ($question->question_type === 'text')
                                            <textarea
                                                name="answers[{{ $question->id }}]"
                                                rows="3"
                                                class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('answers.' . $question->id) border-red-500 @enderror"
                                                @if ($question->is_required) required @endif
                                            >{{ old('answers.' . $question->id) }}</textarea>

                                        @elseif ($question->question_type === 'single_choice')
                                            @foreach ($question->options as $option)
                                                <div class="mb-2">
                                                    <label class="inline-flex items-center">
                                                        <input
                                                            type="radio"
                                                            name="answers[{{ $question->id }}]"
                                                            value="{{ $option->id }}"
                                                            class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                            @if (old('answers.' . $question->id) == $option->id) checked @endif
                                                            @if ($question->is_required) required @endif
                                                        >
                                                        <span class="ml-2">{{ $option->option_text }}</span>
                                                    </label>
                                                </div>
                                            @endforeach

                                        @elseif ($question->question_type === 'multiple_choice')
                                            @foreach ($question->options as $option)
                                                <div class="mb-2">
                                                    <label class="inline-flex items-center">
                                                        <input
                                                            type="checkbox"
                                                            name="answers[{{ $question->id }}][]"
                                                            value="{{ $option->id }}"
                                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                            @if (is_array(old('answers.' . $question->id)) && in_array($option->id, old('answers.' . $question->id))) checked @endif
                                                        >
                                                        <span class="ml-2">{{ $option->option_text }}</span>
                                                    </label>
                                                </div>
                                            @endforeach

                                        @elseif ($question->question_type === 'yes_no')
                                            @foreach ($question->options as $option)
                                                <div class="mb-2">
                                                    <label class="inline-flex items-center">
                                                        <input
                                                            type="radio"
                                                            name="answers[{{ $question->id }}]"
                                                            value="{{ $option->id }}"
                                                            class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                            @if (old('answers.' . $question->id) == $option->id) checked @endif
                                                            @if ($question->is_required) required @endif
                                                        >
                                                        <span class="ml-2">{{ $option->option_text }}</span>
                                                    </label>
                                                </div>
                                            @endforeach

                                        @elseif ($question->question_type === 'rating')
                                            <div class="flex space-x-3 items-center">
                                                @foreach ($question->options as $option)
                                                    <label class="flex flex-col items-center">
                                                        <input
                                                            type="radio"
                                                            name="answers[{{ $question->id }}]"
                                                            value="{{ $option->id }}"
                                                            class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                                            @if (old('answers.' . $question->id) == $option->id) checked @endif
                                                            @if ($question->is_required) required @endif
                                                        >
                                                        <span class="mt-1">{{ $option->option_text }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            <div class="flex items-center justify-end mt-6">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                                    Submit Response
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>