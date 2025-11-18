<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه یافت نشد - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Vazir', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <div class="text-6xl font-bold text-red-500 mb-4">404</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-4">صفحه یافت نشد</h1>
        <p class="text-gray-600 mb-6">متأسفانه صفحه‌ای که دنبال آن می‌گردید وجود ندارد.</p>
        <div class="space-y-3">
            <a href="{{ url('/') }}" class="block bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
                بازگشت به صفحه اصلی
            </a>
        </div>
    </div>
</body>
</html>


