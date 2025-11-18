<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>خطای سرور - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Vazir', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="text-6xl font-bold text-red-500 mb-4">500</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-4">خطای سرور</h1>
        <p class="text-gray-600 mb-6">متأسفانه مشکلی در سرور رخ داده است. لطفا بعداً تلاش کنید.</p>
        <div class="space-y-3">
            <a href="{{ url('/') }}" class="block bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                بازگشت به صفحه اصلی
            </a>
            <button onclick="history.back()" class="block w-full bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition">
                بازگشت به صفحه قبل
            </button>
        </div>
    </div>
</body>
</html>


