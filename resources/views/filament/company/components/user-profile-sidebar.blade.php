<div class="user-profile-sidebar">
    <div class="flex items-center space-x-3 rtl:space-x-reverse">
        <!-- User Avatar -->
        <div class="flex-shrink-0">
            @if ($user->avatar ?? false)
                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="user-avatar">
            @else
                <div class="flex items-center justify-center bg-white user-avatar bg-opacity-20">
                    <span class="text-lg font-semibold text-white">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </span>
                </div>
            @endif
        </div>

        <!-- User Info -->
        <div class="flex-1 min-w-0 user-info">
            <h3 class="truncate">{{ $user->name ?? 'کاربر' }}</h3>
            <p class="truncate">{{ $user->email }}</p>

            @if ($user->nationalId)
                <p class="truncate">کد ملی: {{ $user->nationalId }}</p>
            @endif

            <!-- User Roles -->
            @if ($user->roles && $user->roles->count() > 0)
                <div class="mt-2">
                    @foreach ($user->roles->take(2) as $role)
                        <span class="user-role-badge">{{ $role->name }}</span>
                    @endforeach
                    @if ($user->roles->count() > 2)
                        <span class="user-role-badge">+{{ $user->roles->count() - 2 }}</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="user-profile-actions">
        <a href="{{ \App\Filament\Company\Pages\Profile::getUrl() }}" class="profile-action-btn">
            <svg class="inline-block w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            پروفایل
        </a>

        <form method="POST" action="{{ route('filament.company.auth.logout') }}" class="inline">
            @csrf
            <button type="submit" class="profile-action-btn">
                <svg class="inline-block w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                    </path>
                </svg>
                خروج
            </button>
        </form>
    </div>
</div>
