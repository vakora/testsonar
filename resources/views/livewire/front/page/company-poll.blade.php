{{-- Enhanced Company Poll Form with Validation --}}
<div class="company-poll-container">
    {{-- Success Message Modal --}}
    @if ($showSuccessMessage)
        <div class="cpoll-modal-overlay" wire:click="closeSuccessMessage">
            <div class="cpoll-modal-content" wire:click.stop>
                <div class="cpoll-success-card">
                    {{-- Background Pattern --}}
                    <div class="cpoll-bg-pattern">
                        <svg class="cpoll-pattern-svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <pattern id="cpoll-grid" width="10" height="10" patternUnits="userSpaceOnUse">
                                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor"
                                        stroke-width="0.5" />
                                </pattern>
                            </defs>
                            <rect width="100" height="100" fill="url(#cpoll-grid)" />
                        </svg>
                    </div>

                    {{-- Floating Particles --}}
                    <div class="cpoll-particle cpoll-particle-1"></div>
                    <div class="cpoll-particle cpoll-particle-2"></div>
                    <div class="cpoll-particle cpoll-particle-3"></div>

                    {{-- Close Button --}}
                    <button wire:click="closeSuccessMessage" class="cpoll-close-btn">
                        <svg class="cpoll-close-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    {{-- Success Content --}}
                    <div class="cpoll-content-wrapper">
                        <div class="cpoll-icon-container">
                            <div class="cpoll-ripple"></div>
                            <div class="cpoll-success-icon">
                                <svg class="cpoll-check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        </div>

                        <div class="cpoll-text-content">
                            <div class="cpoll-main-content">
                                <h3 class="cpoll-title">
                                    <span class="cpoll-emoji">🎉</span>
                                    نظرسنجی موفق!
                                </h3>
                                <p class="cpoll-description">
                                    نظر شما در نظرسنجی ثبت شد. از مشارکت‌تان در این نظرسنجی متشکریم و امیدواریم نتایج
                                    مفید باشد.
                                </p>

                                {{-- Countdown Timer --}}
                                <div class="cpoll-countdown" id="cpoll-countdown-text">
                                    این پیام در <span id="cpoll-countdown">8</span> ثانیه بسته خواهد شد
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="cpoll-actions">
                                <button onclick="cpollShareResult()" class="cpoll-btn cpoll-btn-primary">
                                    <svg class="cpoll-btn-icon" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z">
                                        </path>
                                    </svg>
                                    اشتراک‌گذاری
                                </button>
                                <button onclick="cpollViewResults()" class="cpoll-btn cpoll-btn-secondary">
                                    <svg class="cpoll-btn-icon" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                        </path>
                                    </svg>
                                    مشاهده نتایج
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Error Modal (Hidden by default) --}}
    <div id="cpoll-error-modal" class="cpoll-error-modal-overlay" style="display: none;">
        <div class="cpoll-error-modal-content">
            <div class="cpoll-error-card">
                {{-- Close Button --}}
                <button onclick="cpollCloseErrorModal()" class="cpoll-error-close-btn">
                    <svg class="cpoll-close-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                {{-- Error Content --}}
                <div class="cpoll-error-content-wrapper">
                    <div class="cpoll-error-icon-container">
                        <div class="cpoll-error-ripple"></div>
                        <div class="cpoll-error-icon">
                            <svg class="cpoll-warning-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="cpoll-error-text-content">
                        <h3 class="cpoll-error-title">سوالات ناتمام</h3>
                        <p class="cpoll-error-description" id="cpoll-error-message">
                            لطفاً تمام سوالات اجباری را پاسخ دهید.
                        </p>

                        {{-- Unanswered Questions List --}}
                        <div id="cpoll-unanswered-list" class="cpoll-unanswered-list" style="display: none;">
                            <h4 class="cpoll-unanswered-title">سوالات بدون پاسخ:</h4>
                            <ul id="cpoll-unanswered-items" class="cpoll-unanswered-items"></ul>
                        </div>

                        <button onclick="cpollCloseErrorModal()" class="cpoll-error-btn">
                            متوجه شدم
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Poll Content --}}
    @if ($poll)
        <div class="cpoll-main-container">
            <div class="cpoll-poll-header">
                <h2 class="cpoll-poll-title">{{ $poll->title }}</h2>
                @if ($poll->description)
                    <p class="cpoll-poll-description">{{ $poll->description }}</p>
                @endif
            </div>

            {{-- Show participation status --}}
            @if ($hasParticipated)
                <div class="cpoll-participated-message">
                    <div class="cpoll-participated-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="cpoll-participated-content">
                        <h3>شما قبلاً در این نظرسنجی شرکت کرده‌اید</h3>
                        <p>از مشارکت شما در این نظرسنجی متشکریم!</p>
                    </div>
                </div>
            @endif

            {{-- Poll Form --}}
            @if (!$hasParticipated && !$showSuccessMessage)
                @auth
                    <form id="cpoll-form" wire:submit.prevent="submitPoll" class="cpoll-form">
                        <div class="cpoll-questions-container">
                            @foreach ($questions as $question)
                                <div class="cpoll-question-item" data-question-id="{{ $question->id }}"
                                    data-required="{{ $question->is_required ? 'true' : 'false' }}">
                                    <label class="cpoll-question-label">
                                        {{ $question->question_text }}
                                        @if ($question->description)
                                            <span class="cpoll-question-description">{{ $question->description }}</span>
                                        @endif
                                        @if ($question->is_required)
                                            <span class="cpoll-required">*</span>
                                        @endif
                                    </label>

                                    <div class="cpoll-radio-group">
                                        @for ($i = 1; $i <= 10; $i++)
                                            <label class="cpoll-radio-item">
                                                <input type="radio" wire:model="responses.{{ $question->id }}"
                                                    value="{{ $i }}" class="cpoll-radio-input"
                                                    {{ $loading ? 'disabled' : '' }}>
                                                <span class="cpoll-radio-label">{{ $i }}</span>
                                            </label>
                                        @endfor
                                    </div>

                                    @error('responses.' . $question->id)
                                        <p class="cpoll-error-message">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="cpoll-submit-container">
                            <button type="button" onclick="cpollValidateAndSubmit()"
                                class="cpoll-submit-btn {{ $loading ? 'cpoll-loading' : '' }}"
                                {{ $loading ? 'disabled' : '' }}>
                                @if ($loading)
                                    <span class="cpoll-spinner"></span>
                                    در حال ارسال نظرسنجی...
                                @else
                                    ارسال نظرسنجی
                                @endif
                            </button>
                        </div>
                    </form>
                @else
                    <div class="cpoll-auth-required">
                        <p class="cpoll-auth-message">برای شرکت در نظرسنجی باید وارد شوید.</p>
                        <a href="{{ route('login') }}" class="cpoll-login-btn">ورود</a>
                    </div>
                @endauth
            @endif

        </div>
    @else
        <div class="cpoll-no-poll">
            <p class="cpoll-no-poll-message">در حال حاضر نظرسنجی فعالی وجود ندارد.</p>
        </div>
    @endif

    <style>
        /* Base Styles */
        .company-poll-container {
            font-family: 'Vazir', 'Tahoma', sans-serif !important;
            direction: rtl !important;
            position: relative !important;
        }

        /* Modal Overlay Styles */
        .cpoll-modal-overlay,
        .cpoll-error-modal-overlay {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            display: flex;
            height: 100% !important;
            background: rgba(0, 0, 0, 0.6) !important;
            backdrop-filter: blur(8px) !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 9999 !important;
            animation: cpoll-fadeIn 0.3s ease-out !important;
        }

        /* Error Modal Specific Styles */
        .cpoll-error-modal-overlay {
            background: rgba(220, 38, 38, 0.1) !important;
        }

        /* Modal Content */
        .cpoll-modal-content,
        .cpoll-error-modal-content {
            position: relative !important;
            max-width: 500px !important;
            width: 90% !important;
            max-height: 90vh !important;
            overflow-y: auto !important;
            margin: 20px !important;
        }

        /* Success Card */
        .cpoll-success-card {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border-radius: 20px !important;
            padding: 40px !important;
            position: relative !important;
            overflow: hidden !important;
            box-shadow: 0 25px 50px rgba(16, 185, 129, 0.3) !important;
            animation: cpoll-bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55) !important;
        }

        /* Error Card */
        .cpoll-error-card {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            border-radius: 20px !important;
            padding: 40px !important;
            position: relative !important;
            overflow: hidden !important;
            box-shadow: 0 25px 50px rgba(239, 68, 68, 0.3) !important;
            animation: cpoll-shakeIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55) !important;
        }

        /* Background Pattern */
        .cpoll-bg-pattern {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            opacity: 0.1 !important;
            pointer-events: none !important;
        }

        .cpoll-pattern-svg {
            width: 100% !important;
            height: 100% !important;
            color: white !important;
        }

        /* Floating Particles */
        .cpoll-particle {
            position: absolute !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border-radius: 50% !important;
            pointer-events: none !important;
        }

        .cpoll-particle-1 {
            width: 60px !important;
            height: 60px !important;
            top: 10% !important;
            right: 10% !important;
            animation: cpoll-pulse 3s ease-in-out infinite !important;
        }

        .cpoll-particle-2 {
            width: 40px !important;
            height: 40px !important;
            bottom: 20% !important;
            left: 15% !important;
            animation: cpoll-pulse 2s ease-in-out infinite 0.5s !important;
        }

        .cpoll-particle-3 {
            width: 30px !important;
            height: 30px !important;
            top: 60% !important;
            right: 20% !important;
            animation: cpoll-pulse 2.5s ease-in-out infinite 1s !important;
        }

        /* Close Button */
        .cpoll-close-btn,
        .cpoll-error-close-btn {
            position: absolute !important;
            top: 15px !important;
            left: 15px !important;
            width: 40px !important;
            height: 40px !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border: none !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            z-index: 10 !important;
        }

        .cpoll-close-btn:hover,
        .cpoll-error-close-btn:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            transform: scale(1.1) !important;
        }

        .cpoll-close-icon {
            width: 20px !important;
            height: 20px !important;
            color: white !important;
        }

        /* Content Wrapper */
        .cpoll-content-wrapper,
        .cpoll-error-content-wrapper {
            display: flex !important;
            align-items: center !important;
            gap: 24px !important;
            position: relative !important;
            z-index: 2 !important;
        }

        /* Icon Container */
        .cpoll-icon-container,
        .cpoll-error-icon-container {
            position: relative !important;
            flex-shrink: 0 !important;
        }

        .cpoll-ripple,
        .cpoll-error-ripple {
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            width: 100px !important;
            height: 100px !important;
            background: rgba(255, 255, 255, 0.3) !important;
            border-radius: 50% !important;
            transform: translate(-50%, -50%) !important;
            animation: cpoll-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite !important;
        }

        .cpoll-success-icon,
        .cpoll-error-icon {
            width: 80px !important;
            height: 80px !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            position: relative !important;
            z-index: 2 !important;
        }

        .cpoll-check-icon,
        .cpoll-warning-icon {
            width: 40px !important;
            height: 40px !important;
            color: white !important;
        }

        /* Text Content */
        .cpoll-text-content,
        .cpoll-error-text-content {
            flex: 1 !important;
            color: white !important;
        }

        .cpoll-title,
        .cpoll-error-title {
            font-size: 24px !important;
            font-weight: 700 !important;
            margin: 0 0 12px 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .cpoll-emoji {
            font-size: 28px !important;
        }

        .cpoll-description,
        .cpoll-error-description {
            font-size: 16px !important;
            line-height: 1.6 !important;
            margin: 0 0 24px 0 !important;
            opacity: 0.9 !important;
        }

        /* Countdown */
        .cpoll-countdown {
            font-size: 14px !important;
            opacity: 0.8 !important;
            margin-bottom: 24px !important;
        }

        /* Action Buttons */
        .cpoll-actions {
            display: flex !important;
            gap: 12px !important;
            flex-wrap: wrap !important;
        }

        .cpoll-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 12px 20px !important;
            border-radius: 8px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            border: none !important;
            text-decoration: none !important;
        }

        .cpoll-btn-primary {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }

        .cpoll-btn-primary:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            transform: translateY(-2px) !important;
        }

        .cpoll-btn-secondary {
            background: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
        }

        .cpoll-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: translateY(-2px) !important;
        }

        .cpoll-btn-icon {
            width: 16px !important;
            height: 16px !important;
        }

        /* Error Button */
        .cpoll-error-btn {
            background: rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            border: none !important;
            padding: 12px 24px !important;
            border-radius: 8px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            margin-top: 20px !important;
        }

        .cpoll-error-btn:hover {
            background: rgba(255, 255, 255, 0.3) !important;
            transform: translateY(-2px) !important;
        }

        /* Unanswered Questions List */
        .cpoll-unanswered-list {
            margin-top: 16px !important;
            padding: 16px !important;
            background: rgba(255, 255, 255, 0.1) !important;
            border-radius: 8px !important;
        }

        .cpoll-unanswered-title {
            font-size: 16px !important;
            font-weight: 600 !important;
            margin: 0 0 12px 0 !important;
            color: white !important;
        }

        .cpoll-unanswered-items {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .cpoll-unanswered-items li {
            padding: 8px 0 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .cpoll-unanswered-items li:last-child {
            border-bottom: none !important;
        }

        /* Main Container */
        .cpoll-main-container {
            max-width: 800px !important;
            margin: 0 auto !important;
            padding: 24px !important;
            background: white !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
        }

        /* Poll Header */
        .cpoll-poll-header {
            margin-bottom: 32px !important;
            text-align: center !important;
        }

        .cpoll-poll-title {
            font-size: 28px !important;
            font-weight: 700 !important;
            color: #1f2937 !important;
            margin: 0 0 16px 0 !important;
        }

        .cpoll-poll-description {
            font-size: 16px !important;
            color: #6b7280 !important;
            line-height: 1.6 !important;
            margin: 0 !important;
        }

        /* Participated Message */
        .cpoll-participated-message {
            display: flex !important;
            align-items: center !important;
            gap: 16px !important;
            padding: 20px !important;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
            border-radius: 12px !important;
            color: white !important;
            margin-bottom: 24px !important;
        }

        .cpoll-participated-icon {
            width: 48px !important;
            height: 48px !important;
            flex-shrink: 0 !important;
        }

        .cpoll-participated-icon svg {
            width: 100% !important;
            height: 100% !important;
        }

        .cpoll-participated-content h3 {
            font-size: 18px !important;
            font-weight: 600 !important;
            margin: 0 0 4px 0 !important;
        }

        .cpoll-participated-content p {
            font-size: 14px !important;
            margin: 0 !important;
            opacity: 0.9 !important;
        }

        /* Form Container */
        .cpoll-form {
            display: flex !important;
            flex-direction: column !important;
            gap: 24px !important;
        }

        .cpoll-questions-container {
            display: flex !important;
            flex-direction: column !important;
            gap: 24px !important;
        }

        /* Question Item */
        .cpoll-question-item {
            padding: 24px !important;
            border: 2px solid #e5e7eb !important;
            border-radius: 12px !important;
            background: #f9fafb !important;
            transition: all 0.3s ease !important;
        }

        .cpoll-question-item:hover {
            border-color: #d1d5db !important;
            background: #f3f4f6 !important;
        }

        .cpoll-question-item.cpoll-error {
            border-color: #ef4444 !important;
            background: #fef2f2 !important;
            animation: cpoll-shake 0.5s ease-in-out !important;
        }

        .cpoll-question-label {
            display: block !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            color: #1f2937 !important;
            margin-bottom: 16px !important;
        }

        .cpoll-question-description {
            display: block !important;
            font-size: 14px !important;
            color: #6b7280 !important;
            font-weight: 400 !important;
            margin-top: 8px !important;
        }

        .cpoll-required {
            color: #ef4444 !important;
            margin-right: 4px !important;
        }

        /* Radio Group */
        .cpoll-radio-group {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            justify-content: flex-start !important;
        }

        .cpoll-radio-item {
            display: flex !important;
            align-items: center !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }

        .cpoll-radio-input {
            width: 20px !important;
            height: 20px !important;
            margin-left: 8px !important;
            accent-color: #3b82f6 !important;
            cursor: pointer !important;
        }

        .cpoll-radio-label {
            font-size: 16px !important;
            font-weight: 500 !important;
            color: #374151 !important;
            min-width: 24px !important;
            text-align: center !important;
            padding: 8px 12px !important;
            border-radius: 6px !important;
            background: #e5e7eb !important;
            transition: all 0.2s ease !important;
        }

        .cpoll-radio-item:hover .cpoll-radio-label {
            background: #d1d5db !important;
        }

        .cpoll-radio-input:checked+.cpoll-radio-label {
            background: #3b82f6 !important;
            color: white !important;
        }

        /* Error Message */
        .cpoll-error-message {
            color: #ef4444 !important;
            font-size: 14px !important;
            margin-top: 8px !important;
        }

        /* Submit Container */
        .cpoll-submit-container {
            display: flex !important;
            justify-content: center !important;
            margin-top: 32px !important;
        }

        .cpoll-submit-btn {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
            color: white !important;
            border: none !important;
            padding: 12px 32px !important;
            border-radius: 8px !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            min-width: 160px !important;
            justify-content: center !important;
        }

        .cpoll-submit-btn:hover:not(:disabled) {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3) !important;
        }

        .cpoll-submit-btn:disabled {
            opacity: 0.6 !important;
            cursor: not-allowed !important;
            transform: none !important;
        }

        .cpoll-loading {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%) !important;
        }

        .cpoll-spinner {
            width: 20px !important;
            height: 20px !important;
            border: 2px solid transparent !important;
            border-top: 2px solid currentColor !important;
            border-radius: 50% !important;
            animation: cpoll-spin 1s linear infinite !important;
        }

        /* Auth Required */
        .cpoll-auth-required {
            text-align: center !important;
            padding: 32px !important;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
            border-radius: 12px !important;
            border: 2px dashed #cbd5e1 !important;
        }

        .cpoll-auth-message {
            font-size: 16px !important;
            color: #64748b !important;
            margin-bottom: 16px !important;
        }

        .cpoll-login-btn {
            display: inline-flex !important;
            align-items: center !important;
            padding: 12px 24px !important;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .cpoll-login-btn:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3) !important;
        }

        /* Poll Info */
        .cpoll-poll-info {
            margin-top: 24px !important;
            padding: 16px !important;
            background: #f8fafc !important;
            border-radius: 8px !important;
            border: 1px solid #e2e8f0 !important;
        }

        .cpoll-poll-meta {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 16px !important;
            font-size: 14px !important;
            color: #64748b !important;
        }

        /* No Poll */
        .cpoll-no-poll {
            text-align: center !important;
            padding: 48px 24px !important;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
            border-radius: 12px !important;
            border: 2px dashed #cbd5e1 !important;
        }

        .cpoll-no-poll-message {
            font-size: 18px !important;
            color: #64748b !important;
            margin: 0 !important;
        }

        /* Animations */
        @keyframes cpoll-fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes cpoll-bounceIn {
            0% {
                transform: scale(0.3) translateY(-50px);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        @keyframes cpoll-shakeIn {
            0% {
                transform: scale(0.3) translateX(-50px);
                opacity: 0;
            }

            25% {
                transform: scale(1.05) translateX(10px);
            }

            50% {
                transform: scale(0.95) translateX(-5px);
            }

            75% {
                transform: scale(1.02) translateX(2px);
            }

            100% {
                transform: scale(1) translateX(0);
                opacity: 1;
            }
        }

        @keyframes cpoll-shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        @keyframes cpoll-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes cpoll-pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes cpoll-ping {

            75%,
            100% {
                transform: translate(-50%, -50%) scale(2);
                opacity: 0;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .cpoll-main-container {
                margin: 16px !important;
                padding: 16px !important;
            }

            .cpoll-modal-content,
            .cpoll-error-modal-content {
                margin: 16px !important;
            }

            .cpoll-success-card,
            .cpoll-error-card {
                padding: 20px !important;
            }

            .cpoll-content-wrapper,
            .cpoll-error-content-wrapper {
                flex-direction: column !important;
                text-align: center !important;
            }

            .cpoll-radio-group {
                justify-content: center !important;
            }

            .cpoll-poll-meta {
                flex-direction: column !important;
                gap: 8px !important;
            }

            .cpoll-question-item {
                padding: 16px !important;
            }
        }
    </style>

    {{-- JavaScript for Validation and Interactions --}}
    <script>
        let cpollCountdownTimer;

        // Initialize Livewire listeners
        document.addEventListener('livewire:init', () => {
            Livewire.on('startSuccessTimer', () => {
                cpollStartCountdown();
            });

            Livewire.on('pollSubmitted', (event) => {
                console.log('Poll submitted for company:', event.company);
                cpollShowConfetti();
            });
        });

        // Validation function to check if all required questions are answered
        function cpollValidateAndSubmit() {
            const requiredQuestions = document.querySelectorAll('.cpoll-question-item[data-required="true"]');
            const unansweredQuestions = [];
            let isValid = true;

            // Reset previous error states
            document.querySelectorAll('.cpoll-question-item').forEach(item => {
                item.classList.remove('cpoll-error');
            });

            // Check each required question
            requiredQuestions.forEach(questionItem => {
                const questionId = questionItem.getAttribute('data-question-id');
                const radioInputs = questionItem.querySelectorAll('input[type="radio"]');
                const isAnswered = Array.from(radioInputs).some(input => input.checked);

                if (!isAnswered) {
                    isValid = false;
                    questionItem.classList.add('cpoll-error');

                    // Get question text for the error list
                    const questionLabel = questionItem.querySelector('.cpoll-question-label');
                    const questionText = questionLabel ? questionLabel.textContent.replace('*', '').trim() :
                        `سوال ${questionId}`;
                    unansweredQuestions.push(questionText);
                }
            });

            if (!isValid) {
                cpollShowErrorModal(unansweredQuestions);
                return false;
            }

            // If validation passes, submit the form
            @this.call('submitPoll');
        }

        // Show error modal with unanswered questions
        function cpollShowErrorModal(unansweredQuestions = []) {
            const modal = document.getElementById('cpoll-error-modal');
            const errorMessage = document.getElementById('cpoll-error-message');
            const unansweredList = document.getElementById('cpoll-unanswered-list');
            const unansweredItems = document.getElementById('cpoll-unanswered-items');

            if (unansweredQuestions.length > 0) {
                errorMessage.textContent = `لطفاً ${unansweredQuestions.length} سوال باقی‌مانده را پاسخ دهید.`;

                // Show the unanswered questions list
                unansweredList.style.display = 'block';
                unansweredItems.innerHTML = '';

                unansweredQuestions.forEach(question => {
                    const li = document.createElement('li');
                    li.textContent = question;
                    unansweredItems.appendChild(li);
                });
            } else {
                errorMessage.textContent = 'لطفاً تمام سوالات اجباری را پاسخ دهید.';
                unansweredList.style.display = 'none';
            }

            modal.style.display = 'flex';

            // Add animation class
            setTimeout(() => {
                modal.querySelector('.cpoll-error-modal-content').style.animation =
                    'cpoll-shakeIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            }, 10);
        }

        // Close error modal
        function cpollCloseErrorModal() {

            const modal = document.getElementById('cpoll-error-modal');
            modal.style.display = 'none';
        }

        // Close error modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('cpoll-error-modal');
            if (event.target === modal) {
                cpollCloseErrorModal();
            }
        });

        // Success message countdown
        function cpollStartCountdown() {
            let seconds = 8;
            const countdownElement = document.getElementById('cpoll-countdown');

            if (!countdownElement) return;

            cpollCountdownTimer = setInterval(() => {
                seconds--;
                countdownElement.textContent = seconds;

                if (seconds <= 0) {
                    clearInterval(cpollCountdownTimer);
                    @this.call('closeSuccessMessage');
                }
            }, 1000);
        }

        // Confetti animation
        function cpollShowConfetti() {
            const colors = ['#10b981', '#34d399', '#6ee7b7', '#a7f3d0'];

            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    cpollCreateConfettiPiece(colors[Math.floor(Math.random() * colors.length)]);
                }, i * 50);
            }
        }

        function cpollCreateConfettiPiece(color) {
            const confetti = document.createElement('div');
            confetti.style.position = 'fixed';
            confetti.style.width = '10px';
            confetti.style.height = '10px';
            confetti.style.backgroundColor = color;
            confetti.style.left = Math.random() * window.innerWidth + 'px';
            confetti.style.top = '-10px';
            confetti.style.zIndex = '9999';
            confetti.style.borderRadius = '50%';
            confetti.style.pointerEvents = 'none';

            document.body.appendChild(confetti);

            const animation = confetti.animate([{
                    transform: 'translateY(0) rotate(0deg)',
                    opacity: 1
                },
                {
                    transform: `translateY(${window.innerHeight + 100}px) rotate(720deg)`,
                    opacity: 0
                }
            ], {
                duration: 3000,
                easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
            });

            animation.onfinish = () => {
                confetti.remove();
            };
        }

        // Share result function
        function cpollShareResult() {
            if (navigator.share) {
                navigator.share({
                    title: 'نتیجه نظرسنجی',
                    text: 'نظر خود را در نظرسنجی ثبت کردم!',
                    url: window.location.href
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    alert('لینک کپی شد!');
                });
            }
        }

        // View results function
        function cpollViewResults() {
            alert('نمایش نتایج به زودی اضافه خواهد شد.');
        }

        // Clean up timer when component is destroyed
        document.addEventListener('livewire:navigating', () => {
            if (cpollCountdownTimer) {
                clearInterval(cpollCountdownTimer);
            }
        });

        // Add keyboard support for accessibility
        document.addEventListener('keydown', function(event) {
            // Close modals with Escape key
            if (event.key === 'Escape') {
                const errorModal = document.getElementById('cpoll-error-modal');
                if (errorModal && errorModal.style.display === 'flex') {
                    cpollCloseErrorModal();
                }
            }
        });
    </script>
</div>
