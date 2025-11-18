<div class="space-y-6">
    {{-- Conference and Product Group --}}
    <div class="p-4 bg-white rounded-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">همایش و گروه محصول</h4>
        <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
            <div>
                <span class="text-gray-600 dark:text-gray-400">همایش:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['conference'] }}</span>
            </div>
            <div>
                <span class="text-gray-600 dark:text-gray-400">گروه محصول:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['product_group'] }}</span>
            </div>
        </div>
    </div>

    {{-- Company Information --}}
    <div class="p-4 bg-white rounded-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">اطلاعات شرکت</h4>
        <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
            <div>
                <span class="text-gray-600 dark:text-gray-400">نام شرکت:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['company_name'] }}</span>
            </div>
            <div>
                <span class="text-gray-600 dark:text-gray-400">مدیرعامل:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['ceo_name'] }}</span>
            </div>
            <div>
                <span class="text-gray-600 dark:text-gray-400">تلفن:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['phone'] }}</span>
            </div>
            <div>
                <span class="text-gray-600 dark:text-gray-400">ایمیل:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['email'] }}</span>
            </div>
            @if ($data['website'] !== 'وارد نشده')
                <div class="col-span-full">
                    <span class="text-gray-600 dark:text-gray-400">وب‌سایت:</span>
                    <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['website'] }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Location Information --}}
    <div class="p-4 bg-white rounded-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
        <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">موقعیت جغرافیایی</h4>
        <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
            <div>
                <span class="text-gray-600 dark:text-gray-400">استان:</span>
                <span class="mr-2 font-medium text-gray-900 dark:text-white">{{ $data['state'] }}</span>
            </div>

        </div>
    </div>

    {{-- Logo --}}
    @if ($data['logo'])
        <div class="p-4 bg-white rounded-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
            <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">لوگو شرکت</h4>
            <div class="flex items-center">
                <img src="{{ Illuminate\Support\Facades\Storage::url($data['logo']) }}" alt="لوگو شرکت"
                    class="object-cover w-16 h-16 rounded-lg border border-gray-200 dark:border-gray-700">
                <span class="mr-3 text-sm text-green-600 dark:text-green-400">✓ لوگو آپلود شده</span>
            </div>
        </div>
    @endif
</div>
