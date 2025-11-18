@php
    // Handle different ways the record might be passed
    $company = $record ?? ($this->record ?? null);

    // If still null, try to get it from the current Livewire component
    if (!$company && isset($this) && method_exists($this, 'getRecord')) {
        try {
            $company = $this->getRecord();
        } catch (Exception $e) {
            $company = null;
        }
    }
@endphp

@if ($company)
    <div class="company-review-component">
        <div class="space-y-6">
            {{-- Company Basic Information --}}
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    اطلاعات پایه شرکت
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            نام شرکت
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $company->company_name ?? 'نامشخص' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            نام مدیرعامل
                        </label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $company->ceo_name ?? 'نامشخص' }}
                        </p>
                    </div>

                    @if ($company->logo)
                        <div class="col-span-full">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                لوگو شرکت
                            </label>
                            <div class="mt-2">
                                <img src="{{ Storage::url($company->logo) }}" alt="لوگو شرکت"
                                    class="object-cover w-20 h-20 rounded-lg">
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Company Status --}}
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    وضعیت شرکت
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            وضعیت فعلی
                        </label>
                        <p class="mt-1">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if ($company->status === 'approved') bg-green-100 text-green-800
                            @elseif($company->status === 'rejected') bg-red-100 text-red-800
                            @elseif($company->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                                {{ match ($company->status ?? 'unknown') {
                                    'approved' => 'تایید شده',
                                    'rejected' => 'رد شده',
                                    'pending' => 'در انتظار بررسی',
                                    default => 'نامشخص',
                                } }}
                            </span>
                        </p>
                    </div>

                    @if ($company->conference)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                همایش
                            </label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $company->conference->name }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Additional Information --}}
            @if ($company->bio)
                <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        بیوگرافی شرکت
                    </h3>
                    <div class="max-w-none prose dark:prose-invert">
                        {!! $company->bio !!}
                    </div>
                </div>
            @endif

            {{-- Contact Information --}}
            @if ($company->phone || $company->email || $company->website)
                <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        اطلاعات تماس
                    </h3>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        @if ($company->phone)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    تلفن
                                </label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    {{ $company->phone }}
                                </p>
                            </div>
                        @endif

                        @if ($company->email)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    ایمیل
                                </label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    {{ $company->email }}
                                </p>
                            </div>
                        @endif

                        @if ($company->website)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    وب‌سایت
                                </label>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                    <a href="{{ $company->website }}" target="_blank"
                                        class="text-blue-600 hover:text-blue-800">
                                        {{ $company->website }}
                                    </a>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="p-6 text-center text-gray-500 dark:text-gray-400">
        <div class="flex flex-col items-center">
            <svg class="mb-4 w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="width:100px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                </path>
            </svg>
            <p class="text-lg font-medium">اطلاعات شرکت در دسترس نیست</p>
            <p class="mt-1 text-sm text-gray-400">لطفاً دوباره تلاش کنید</p>
        </div>
    </div>
@endif
