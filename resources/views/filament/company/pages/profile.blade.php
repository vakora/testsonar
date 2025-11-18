<x-filament-panels::page>
    <div class="space-y-6">
        <!-- User Info Card -->
        <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                <div class="flex-shrink-0">
                    @if (auth()->user()->avatar ?? false)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}"
                            class="object-cover w-16 h-16 rounded-full">
                    @else
                        <div class="flex items-center justify-center w-16 h-16 bg-blue-500 rounded-full">
                            <span class="text-xl font-semibold text-white">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                    @if (auth()->user()->nationalId)
                        <p class="text-sm text-gray-500 dark:text-gray-400">کد ملی: {{ auth()->user()->nationalId }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- User Roles -->
        @if (auth()->user()->roles && auth()->user()->roles->count() > 0)
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <h4 class="mb-4 font-medium text-gray-900 text-md dark:text-white">نقش‌های کاربری</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach (auth()->user()->roles as $role)
                        <span
                            class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-200">
                            {{ $role->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- SSO Information -->
        @if (auth()->user()->sso_data)
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <h4 class="mb-4 font-medium text-gray-900 text-md dark:text-white">اطلاعات SSO</h4>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-2 sm:grid-cols-2">
                    @if (auth()->user()->sso_id)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">شناسه SSO</dt>
                            <dd class="text-sm text-gray-900 dark:text-white">{{ auth()->user()->sso_id }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        @endif
    </div>
</x-filament-panels::page>
