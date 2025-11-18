{{-- resources/views/filament/infolists/ticket-replies.blade.php --}}

<div class="space-y-4" dir="rtl">
    @php
        $messages = collect();
        $record = $getRecord();

        // Try different relationship names and methods
        try {
            // Try messages relationship first
            if (method_exists($record, 'messages')) {
                $messages = $record->messages()->with('user')->orderBy('created_at')->get();
            }
            // If no messages, try replies relationship
            elseif (method_exists($record, 'replies')) {
                $messages = $record->replies()->with('user')->orderBy('created_at')->get();
            }
            // If no relationship methods, try direct model access
            else {
                // Try TicketMessage model
                if (class_exists('App\Models\TicketMessage')) {
                    $messages = App\Models\TicketMessage::where('ticket_id', $record->id)
                        ->with('user')
                        ->orderBy('created_at')
                        ->get();
                }
                // Try TicketReply model
                elseif (class_exists('App\Models\TicketReply')) {
                    $messages = App\Models\TicketReply::where('ticket_id', $record->id)
                        ->with('user')
                        ->orderBy('created_at')
                        ->get();
                }
            }
        } catch (\Exception $e) {
            // If all fails, just use empty collection
            $messages = collect();
        }
    @endphp

    @forelse($messages as $message)
        <div class="relative">
            {{-- Message Card --}}
            <div
                class="fi-in-entry-wrp rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800
                     {{ $message->is_internal ?? false ? 'border-orange-200 bg-orange-50 dark:border-orange-700 dark:bg-orange-900/20' : '' }}">

                {{-- Message Header --}}
                <div class="flex justify-between items-center mb-3">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        {{-- User Avatar --}}
                        <div
                            class="flex justify-center items-center w-10 h-10 bg-gray-100 rounded-full dark:bg-gray-700">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>

                        {{-- User Info --}}
                        <div class="text-right">
                            <div class="font-medium text-gray-900 dark:text-gray-100">
                                {{ $message->user->name ?? 'کاربر ناشناس' }}
                            </div>
                            <div
                                class="flex items-center space-x-2 space-x-reverse text-sm text-gray-500 dark:text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>{{ $message->created_at->format('Y/m/d H:i') }}</span>
                                <span class="text-gray-300 dark:text-gray-600">•</span>
                                <span>{{ $message->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Message Type Badges --}}
                    <div class="flex items-center space-x-2 space-x-reverse">
                        @if ($message->is_internal ?? false)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-orange-800 bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-200">
                                <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                یادداشت داخلی
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-green-800 bg-green-100 rounded-full dark:bg-green-900 dark:text-green-200">
                                <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                پاسخ عمومی
                            </span>
                        @endif

                        {{-- Message Type Badge --}}
                        @if (isset($message->message_type))
                            @if ($message->message_type === 'admin')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-200">
                                    <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 8A8 8 0 11-2 8a8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    پاسخ ادمین
                                </span>
                            @elseif($message->message_type === 'user')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-indigo-800 bg-indigo-100 rounded-full dark:bg-indigo-900 dark:text-indigo-200">
                                    <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd">
                                        </path>
                                    </svg>
                                    پیام کاربر
                                </span>
                            @elseif($message->message_type === 'system')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-gray-800 bg-gray-100 rounded-full dark:bg-gray-900 dark:text-gray-200">
                                    <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    پیام سیستم
                                </span>
                            @endif
                        @endif

                        {{-- Staff Badge --}}
                        @if ($message->user && $message->user->hasAnyRole(['superadmin', 'admin', 'reviewer', 'broker', 'support']))
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-purple-800 bg-purple-100 rounded-full dark:bg-purple-900 dark:text-purple-200">
                                <svg class="ml-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                کارمند
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Message Content --}}
                <div class="max-w-none text-right prose-sm prose dark:prose-invert" dir="auto">
                    {!! $message->message ?? ($message->content ?? 'محتوای پیام موجود نیست') !!}
                </div>

                {{-- Attachments --}}
                @php
                    $attachments = null;
                    if (isset($message->attachments)) {
                        if (is_string($message->attachments)) {
                            $attachments = json_decode($message->attachments, true);
                        } elseif (is_array($message->attachments)) {
                            $attachments = $message->attachments;
                        }
                    }
                @endphp

                @if ($attachments && count($attachments) > 0)
                    <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-600">
                        <div class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            فایل‌های پیوست:
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($attachments as $attachment)
                                @php
                                    $fileName = is_array($attachment)
                                        ? $attachment['name'] ?? basename($attachment['path'] ?? $attachment)
                                        : basename($attachment);
                                    $filePath = is_array($attachment)
                                        ? $attachment['path'] ?? $attachment
                                        : $attachment;
                                @endphp
                                <a href="{{ asset('storage/' . $filePath) }}" target="_blank"
                                    class="inline-flex items-center px-3 py-2 text-sm text-gray-600 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                        </path>
                                    </svg>
                                    {{ $fileName }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Read Status (for admins) --}}
                @if (auth()->user()->hasAnyRole(['superadmin', 'admin', 'reviewer', 'broker', 'support']) && $message->user_id !== auth()->id())
                    <div class="flex justify-end items-center mt-3 text-xs text-gray-500">
                        @if (isset($message->is_read) && $message->is_read)
                            <svg class="ml-1 w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            خوانده شده
                            {{ isset($message->read_at) && $message->read_at ? $message->read_at->diffForHumans() : '' }}
                        @elseif(isset($message->is_read))
                            <svg class="ml-1 w-3 h-3 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            خوانده نشده
                        @endif
                    </div>
                @endif
            </div>

            {{-- Connection Line (except for last message) --}}
            @if (!$loop->last)
                <div class="absolute right-5 top-16 w-0.5 h-4 bg-gray-200 dark:bg-gray-600"></div>
            @endif
        </div>
    @empty
        <div class="p-6 text-center bg-gray-50 rounded-lg border border-gray-200 dark:border-gray-700 dark:bg-gray-800">
            <svg class="mx-auto w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="width: 100px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                </path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">هنوز پیامی وجود ندارد</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">اولین نفری باشید که به این تیکت پاسخ می‌دهد.</p>
        </div>
    @endforelse
</div>
