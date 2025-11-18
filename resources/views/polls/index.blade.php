<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Polls') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($polls->isEmpty())
                        <p>No polls available.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($polls as $poll)
                                <div class="border rounded-lg p-4 hover:shadow-md transition">
                                    <h3 class="text-lg font-semibold mb-2">{{ $poll->title }}</h3>
                                    <p class="text-sm text-gray-600 mb-3">
                                        {{ Str::limit($poll->description, 100) }}
                                    </p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs text-gray-500">
                                            {{ $poll->start_at ? 'Starts: ' . $poll->start_at->format('M d, Y') : 'Open' }}
                                        </span>
                                        <a href="{{ route('polls.show', $poll) }}" class="text-blue-600 hover:underline text-sm">
                                            View Poll →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>