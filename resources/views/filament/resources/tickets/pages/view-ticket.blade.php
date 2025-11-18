{{-- resources/views/filament/resources/tickets/pages/view-ticket.blade.php --}}

<x-filament-panels::page>
    @php
        $user = auth()->user();
        $isAdmin = $user->hasAnyRole(['superadmin', 'admin', 'reviewer', 'broker', 'support']);
        $ticket = $this->record;
        $replies = $this->getViewData()['replies'];
        $responseTime = $this->getViewData()['responseTime'];
        $ticketAge = $this->getViewData()['ticketAge'];
        $stats = $this->getViewData()['stats'];
    @endphp

    <style>
        .modern-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .modern-card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .gradient-border {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2px;
            border-radius: 1.5rem;
        }

        .gradient-border .inner {
            background: white;
            border-radius: 1.4rem;
            padding: 2rem;
        }

        .timeline-container {
            position: relative;
            padding: 2rem 0;
        }

        .timeline-line {
            position: absolute;
            left: 2rem;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #3b82f6, #8b5cf6, #ec4899);
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            padding-left: 5rem;
        }

        .timeline-avatar {
            position: absolute;
            left: 0.5rem;
            top: 0;
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 10;
        }

        .message-bubble {
            position: relative;
            padding: 1.5rem;
            border-radius: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .message-bubble:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .message-bubble::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 20px;
            width: 0;
            height: 0;
            border-style: solid;
        }

        .bubble-customer {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 1px solid #93c5fd;
        }

        .bubble-customer::before {
            border-width: 8px 8px 8px 0;
            border-color: transparent #bfdbfe transparent transparent;
        }

        .bubble-staff {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
        }

        .bubble-staff::before {
            border-width: 8px 8px 8px 0;
            border-color: transparent #a7f3d0 transparent transparent;
        }

        .bubble-internal {
            background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
            border: 1px solid #fb923c;
        }

        .bubble-internal::before {
            border-width: 8px 8px 8px 0;
            border-color: transparent #fdba74 transparent transparent;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .priority-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .attachment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .attachment-item {
            position: relative;
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .attachment-item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1.5rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }

        .quick-stat {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            padding: 1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dark .modern-card {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
        }
    </style>

    <div class="animate-fade-in">
        {{-- Header Section --}}
        <div class="mb-8">
            <div class="gradient-border">
                <div class="inner">
                    {{-- Status Row --}}
                    <div class="flex flex-wrap items-center gap-4 mb-6">
                        <div
                            class="inline-flex items-center px-4 py-2 text-lg font-bold text-white shadow-lg rounded-2xl bg-gradient-to-r from-blue-600 to-purple-600">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            #{{ $ticket->ticket_number }}
                        </div>

                        <span
                            class="status-badge
                            @switch($ticket->status)
                                @case('open') bg-gradient-to-r from-yellow-400 to-orange-400 text-white @break
                                @case('in_progress') bg-gradient-to-r from-blue-400 to-indigo-400 text-white @break
                                @case('resolved') bg-gradient-to-r from-green-400 to-emerald-400 text-white @break
                                @case('closed') bg-gradient-to-r from-gray-400 to-slate-400 text-white @break
                            @endswitch">
                            <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                @switch($ticket->status)
                                    @case('open')
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    @break

                                    @case('in_progress')
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                        </path>
                                    @break

                                    @case('resolved')
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    @break

                                    @case('closed')
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                            clip-rule="evenodd"></path>
                                    @break
                                @endswitch
                            </svg>
                            @switch($ticket->status)
                                @case('open')
                                    باز
                                @break

                                @case('in_progress')
                                    در حال بررسی
                                @break

                                @case('resolved')
                                    حل شده
                                @break

                                @case('closed')
                                    بسته شده
                                @break
                            @endswitch
                        </span>

                        <span
                            class="priority-badge
                            @switch($ticket->priority)
                                @case('low') bg-gray-100 text-gray-700 border border-gray-300 @break
                                @case('medium') bg-yellow-100 text-yellow-700 border border-yellow-300 @break
                                @case('high') bg-orange-100 text-orange-700 border border-orange-300 @break
                                @case('critical') bg-red-100 text-red-700 border border-red-300 @break
                            @endswitch">
                            <div
                                class="w-2 h-2 rounded-full ml-2
                                @switch($ticket->priority)
                                    @case('low') bg-gray-500 @break
                                    @case('medium') bg-yellow-500 @break
                                    @case('high') bg-orange-500 @break
                                    @case('critical') bg-red-500 animate-pulse @break
                                @endswitch">
                            </div>
                            @switch($ticket->priority)
                                @case('low')
                                    کم اهمیت
                                @break

                                @case('medium')
                                    متوسط
                                @break

                                @case('high')
                                    مهم
                                @break

                                @case('critical')
                                    بحرانی
                                @break
                            @endswitch
                        </span>

                        @if ($ticket->department)
                            <div class="inline-flex items-center px-3 py-1 text-sm font-medium border-2 rounded-full"
                                style="background-color: {{ $ticket->department->color }}20; color: {{ $ticket->department->color }}; border-color: {{ $ticket->department->color }};">
                                @if ($ticket->department->icon)
                                    <x-dynamic-component :component="$ticket->department->icon" class="w-4 h-4 ml-2" />
                                @endif
                                {{ $ticket->department->name }}
                            </div>
                        @endif
                    </div>

                    {{-- Title --}}
                    <h1 class="mb-6 text-3xl font-black leading-tight text-gray-900 dark:text-white">
                        {{ $ticket->title }}
                    </h1>

                    {{-- Meta Information Grid --}}
                    <div class="grid grid-cols-2 gap-6 mb-8 md:grid-cols-4">
                        <div class="p-4 text-center bg-blue-50 dark:bg-blue-900/20 rounded-xl">
                            <svg class="w-8 h-8 mx-auto mb-2 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div class="text-sm text-gray-600 dark:text-gray-400">ایجاد کننده</div>
                            <div class="font-bold text-gray-900 dark:text-white">{{ $ticket->user->name }}</div>
                        </div>

                        <div class="p-4 text-center bg-green-50 dark:bg-green-900/20 rounded-xl">
                            <svg class="w-8 h-8 mx-auto mb-2 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="text-sm text-gray-600 dark:text-gray-400">مدت زمان</div>
                            <div class="font-bold text-gray-900 dark:text-white">{{ $ticketAge }}</div>
                        </div>

                        @if ($responseTime)
                            <div class="p-4 text-center bg-purple-50 dark:bg-purple-900/20 rounded-xl">
                                <svg class="w-8 h-8 mx-auto mb-2 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <div class="text-sm text-gray-600 dark:text-gray-400">زمان پاسخ</div>
                                <div class="font-bold text-gray-900 dark:text-white">{{ $responseTime }}</div>
                            </div>
                        @endif

                        @if ($isAdmin && $ticket->assignedUser)
                            <div class="p-4 text-center bg-orange-50 dark:bg-orange-900/20 rounded-xl">
                                <svg class="w-8 h-8 mx-auto mb-2 text-orange-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                    </path>
                                </svg>
                                <div class="text-sm text-gray-600 dark:text-gray-400">مسئول</div>
                                <div class="font-bold text-gray-900 dark:text-white">{{ $ticket->assignedUser->name }}
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Description --}}
                    <div class="p-6 mb-6 bg-gray-50 dark:bg-gray-800 rounded-2xl">
                        <h3 class="flex items-center mb-4 text-lg font-bold text-gray-900 dark:text-white">
                            <svg class="w-5 h-5 ml-2 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            شرح مسئله
                        </h3>
                        <div class="prose prose-lg text-gray-800 max-w-none dark:text-gray-200 dark:prose-invert">
                            {!! $ticket->description !!}
                        </div>
                    </div>

                    {{-- Initial Attachments --}}
                    @if ($ticket->attachments && count($ticket->attachments) > 0)
                        <div
                            class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl">
                            <h3 class="flex items-center mb-4 text-lg font-bold text-gray-900 dark:text-white">
                                <svg class="w-5 h-5 ml-2 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.586-6.586a4 4 0 00-5.656-5.656l-6.586 6.586a6 6 0 108.486 8.486L20.5 13">
                                    </path>
                                </svg>
                                فایل‌های پیوست ({{ count($ticket->attachments) }})
                            </h3>
                            <div class="attachment-grid">
                                @foreach ($ticket->attachments as $attachment)
                                    <div class="attachment-item">
                                        @php $extension = pathinfo($attachment, PATHINFO_EXTENSION); @endphp
                                        @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                            <img src="{{ Storage::url($attachment) }}" alt="attachment"
                                                class="object-cover w-full h-32">
                                        @else
                                            <div
                                                class="flex flex-col items-center justify-center w-full h-32 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600">
                                                <svg class="w-8 h-8 mb-2 text-gray-500 dark:text-gray-400"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                                <span
                                                    class="text-sm font-medium text-gray-600 uppercase dark:text-gray-300">{{ $extension }}</span>
                                            </div>
                                        @endif
                                        <a href="{{ Storage::url($attachment) }}" target="_blank"
                                            class="absolute inset-0 flex items-center justify-center transition-all duration-300 bg-black bg-opacity-0 hover:bg-opacity-50 group">
                                            <svg class="w-8 h-8 text-white transition-opacity duration-300 opacity-0 group-hover:opacity-100"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
            {{-- Conversation Timeline --}}
            <div class="lg:col-span-3">
                <div class="p-8 modern-card">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="flex items-center text-2xl font-black text-gray-900 dark:text-white">
                            <svg class="ml-3 text-blue-600 w-7 h-7" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                            گفتگو و پاسخ‌ها
                            <span
                                class="px-4 py-2 mr-4 text-sm text-white rounded-full bg-gradient-to-r from-blue-500 to-purple-500">
                                {{ $replies->count() }} پیام
                            </span>
                        </h2>
                    </div>

                    @if ($replies->count() > 0)
                        <div class="timeline-container">
                            <div class="timeline-line"></div>
                            @foreach ($replies as $reply)
                                @if (!$reply->is_internal || $isAdmin)
                                    @php
                                        $isCustomer = $reply->user_id === $ticket->user_id;
                                        $isInternal = $reply->is_internal;
                                        $bubbleClass = $isInternal
                                            ? 'bubble-internal'
                                            : ($isCustomer
                                                ? 'bubble-customer'
                                                : 'bubble-staff');
                                        $avatarColor = $isInternal
                                            ? 'bg-gradient-to-r from-orange-500 to-red-500'
                                            : ($isCustomer
                                                ? 'bg-gradient-to-r from-blue-500 to-indigo-500'
                                                : 'bg-gradient-to-r from-green-500 to-emerald-500');
                                    @endphp

                                    <div class="timeline-item">
                                        {{-- Avatar --}}
                                        <div class="timeline-avatar {{ $avatarColor }}">
                                            {{ strtoupper(substr($reply->user->name, 0, 2)) }}
                                        </div>

                                        {{-- Message Content --}}
                                        <div class="message-bubble {{ $bubbleClass }}">
                                            {{-- Header --}}
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center space-x-3 space-x-reverse">
                                                    <h4 class="text-lg font-bold text-gray-900 dark:text-white">
                                                        {{ $reply->user->name }}
                                                    </h4>
                                                    @if ($isInternal)
                                                        <span
                                                            class="inline-flex items-center px-3 py-1 text-xs font-bold text-orange-800 bg-orange-200 border border-orange-300 rounded-full">
                                                            <svg class="w-3 h-3 ml-1" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z"
                                                                    clip-rule="evenodd"></path>
                                                                <path
                                                                    d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z">
                                                                </path>
                                                            </svg>
                                                            یادداشت محرمانه
                                                        </span>
                                                    @elseif($isCustomer)
                                                        <span
                                                            class="inline-flex items-center px-3 py-1 text-xs font-bold text-blue-800 bg-blue-200 border border-blue-300 rounded-full">
                                                            مشتری
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center px-3 py-1 text-xs font-bold text-green-800 bg-green-200 border border-green-300 rounded-full">
                                                            پشتیبانی
                                                        </span>
                                                    @endif
                                                </div>
                                                <div
                                                    class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    {{ $reply->created_at->format('Y/m/d H:i') }}
                                                </div>
                                            </div>

                                            {{-- Message Body --}}
                                            <div
                                                class="prose text-gray-800 prose-gray max-w-none dark:text-gray-200 dark:prose-invert">
                                                {!! $reply->message !!}
                                            </div>

                                            {{-- Reply Attachments --}}
                                            @if ($reply->attachments && count($reply->attachments) > 0)
                                                <div
                                                    class="p-4 mt-6 border border-gray-200 bg-white/50 dark:bg-gray-800/50 rounded-xl dark:border-gray-600">
                                                    <div class="flex items-center mb-3">
                                                        <svg class="w-5 h-5 ml-2 text-gray-600" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.586-6.586a4 4 0 00-5.656-5.656l-6.586 6.586a6 6 0 108.486 8.486L20.5 13">
                                                            </path>
                                                        </svg>
                                                        <span
                                                            class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                            {{ count($reply->attachments) }} فایل پیوست
                                                        </span>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                                                        @foreach ($reply->attachments as $attachment)
                                                            <div class="relative group">
                                                                @php $extension = pathinfo($attachment, PATHINFO_EXTENSION); @endphp
                                                                @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                                    <img src="{{ Storage::url($attachment) }}"
                                                                        alt="attachment"
                                                                        class="object-cover w-full h-20 border border-gray-300 rounded-lg">
                                                                @else
                                                                    <div
                                                                        class="flex flex-col items-center justify-center w-full h-20 border border-gray-300 rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-600 dark:to-gray-700 dark:border-gray-600">
                                                                        <svg class="w-6 h-6 mb-1 text-gray-500 dark:text-gray-400"
                                                                            fill="none" stroke="currentColor"
                                                                            viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                stroke-width="2"
                                                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                                            </path>
                                                                        </svg>
                                                                        <span
                                                                            class="text-xs font-medium text-gray-600 uppercase dark:text-gray-300">{{ $extension }}</span>
                                                                    </div>
                                                                @endif
                                                                <a href="{{ Storage::url($attachment) }}"
                                                                    target="_blank"
                                                                    class="absolute inset-0 flex items-center justify-center transition-all duration-300 bg-black bg-opacity-0 rounded-lg group-hover:bg-opacity-30">
                                                                    <svg class="w-5 h-5 text-white transition-opacity duration-300 opacity-0 group-hover:opacity-100"
                                                                        fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="py-16 text-center">
                            <svg class="w-20 h-20 mx-auto mb-6 text-gray-300 dark:text-gray-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                </path>
                            </svg>
                            <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">هنوز پاسخی ارسال نشده</h3>
                            <p class="text-gray-500 dark:text-gray-400">اولین نفری باشید که به این تیکت پاسخ می‌دهد.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Stats Card --}}
                <div class="stats-card">
                    <h3 class="flex items-center justify-center mb-6 text-xl font-bold">
                        <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 00-2-2z">
                            </path>
                        </svg>
                        آمار تیکت
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="quick-stat">
                            <div class="text-2xl font-bold">{{ $stats['totalReplies'] }}</div>
                            <div class="text-sm opacity-80">کل پاسخ‌ها</div>
                        </div>
                        <div class="quick-stat">
                            <div class="text-2xl font-bold">{{ $ticket->created_at->diffInDays() }}</div>
                            <div class="text-sm opacity-80">روز فعال</div>
                        </div>
                        <div class="quick-stat">
                            <div class="text-2xl font-bold">{{ $stats['attachmentsCount'] }}</div>
                            <div class="text-sm opacity-80">فایل پیوست</div>
                        </div>
                        <div class="quick-stat">
                            <div class="text-2xl font-bold">{{ $stats['staffReplies'] }}</div>
                            <div class="text-sm opacity-80">پاسخ پشتیبانی</div>
                        </div>
                    </div>
                </div>

                {{-- Ticket Details --}}
                <div class="p-6 modern-card">
                    <h3 class="flex items-center mb-6 text-lg font-bold text-gray-900 dark:text-white">
                        <svg class="w-5 h-5 ml-2 text-blue-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        جزئیات تیکت
                    </h3>
                    <div class="space-y-4">
                        <div
                            class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                            <span class="font-medium text-gray-600 dark:text-gray-400">تاریخ ایجاد:</span>
                            <span class="font-bold">{{ $ticket->created_at->format('Y/m/d H:i') }}</span>
                        </div>
                        @if ($ticket->resolved_at)
                            <div
                                class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                <span class="font-medium text-gray-600 dark:text-gray-400">تاریخ حل:</span>
                                <span
                                    class="font-bold text-green-600">{{ $ticket->resolved_at->format('Y/m/d H:i') }}</span>
                            </div>
                        @endif
                        @if ($ticket->closed_at)
                            <div
                                class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                                <span class="font-medium text-gray-600 dark:text-gray-400">تاریخ بسته شدن:</span>
                                <span
                                    class="font-bold text-gray-600">{{ $ticket->closed_at->format('Y/m/d H:i') }}</span>
                            </div>
                        @endif
                        @if ($responseTime)
                            <div class="flex items-center justify-between py-2">
                                <span class="font-medium text-gray-600 dark:text-gray-400">زمان پاسخ:</span>
                                <span class="font-bold text-blue-600">{{ $responseTime }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Quick Actions Guide --}}
                <div class="p-6 modern-card">
                    <h3 class="flex items-center mb-4 text-lg font-bold text-gray-900 dark:text-white">
                        <svg class="w-5 h-5 ml-2 text-green-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        راهنمای سریع
                    </h3>
                    <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex items-center">
                            <div class="w-2 h-2 ml-3 bg-blue-500 rounded-full"></div>
                            از دکمه‌های بالا برای مدیریت تیکت استفاده کنید
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 ml-3 bg-green-500 rounded-full"></div>
                            فایل‌های پیوست را با کلیک مشاهده کنید
                        </div>
                        <div class="flex items-center">
                            <div class="w-2 h-2 ml-3 bg-purple-500 rounded-full"></div>
                            پاسخ‌های جدید به‌طور خودکار نمایش داده می‌شوند
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
