<?php

return [
    'navigation' => [
        'group' => 'سیستم تیکت',
        'label' => 'تیکت‌ها',
    ],

    'model' => [
        'label' => 'تیکت',
        'plural_label' => 'تیکت‌ها',
    ],

    'fields' => [
        'ticket_number' => 'شماره تیکت',
        'title' => 'عنوان',
        'description' => 'توضیحات',
        'attachments' => 'فایل‌های پیوست',
        'status' => 'وضعیت',
        'priority' => 'اولویت',
        'department' => 'دپارتمان',
        'created_by' => 'ایجادکننده',
        'assigned_to' => 'تخصیص داده شده به',
        'created_at' => 'تاریخ ایجاد',
        'updated_at' => 'تاریخ به‌روزرسانی',
        'resolved_at' => 'تاریخ حل شدن',
        'closed_at' => 'تاریخ بسته شدن',
    ],

    'sections' => [
        'basic_info' => 'اطلاعات پایه',
        'admin_info' => 'اطلاعات مدیریتی',
    ],

    'status' => [
        'open' => 'باز',
        'in_progress' => 'در حال پیگیری',
        'resolved' => 'حل شده',
        'closed' => 'بسته شده',
    ],

    'priority' => [
        'low' => 'پایین',
        'medium' => 'متوسط',
        'high' => 'بالا',
        'urgent' => 'فوری',
    ],

    'filters' => [
        'status' => 'وضعیت',
        'priority' => 'اولویت',
        'department' => 'دپارتمان',
        'assigned_to' => 'تخصیص داده شده به',
        'date_range' => 'بازه تاریخ',
        'from_date' => 'از تاریخ',
        'to_date' => 'تا تاریخ',
    ],

    'placeholders' => [
        'unassigned' => 'تخصیص داده نشده',
    ],

    'helpers' => [
        'attachments' => 'حداکثر 5 فایل، هر فایل حداکثر 10 مگابایت. فرمت‌های مجاز: تصاویر، PDF، Word، متن، ZIP',
    ],

    'messages' => [
        'ticket_number_copied' => 'شماره تیکت کپی شد',
        'created_successfully' => 'تیکت با موفقیت ایجاد شد',
        'updated_successfully' => 'تیکت با موفقیت به‌روزرسانی شد',
        'deleted_successfully' => 'تیکت با موفقیت حذف شد',
    ],

    'department' => [
        'navigation' => [
            'label' => 'دپارتمان‌های تیکت',
        ],

        'model' => [
            'label' => 'دپارتمان تیکت',
            'plural_label' => 'دپارتمان‌های تیکت',
        ],

        'fields' => [
            'name' => 'نام دپارتمان',
            'slug' => 'شناسه یکتا',
            'description' => 'توضیحات',
            'color' => 'رنگ',
            'icon' => 'آیکون',
            'is_active' => 'فعال',
            'sort_order' => 'ترتیب نمایش',
            'active_tickets' => 'تیکت‌های فعال',
            'total_tickets' => 'کل تیکت‌ها',
            'created_at' => 'تاریخ ایجاد',
        ],

        'sections' => [
            'basic_info' => 'اطلاعات پایه',
        ],

        'helpers' => [
            'slug' => 'شناسه یکتا برای آدرس URL (به طور خودکار از نام ایجاد می‌شود)',
            'color' => 'رنگ نمایش دپارتمان در رابط کاربری',
            'sort_order' => 'عدد کمتر = نمایش زودتر در لیست',
            'is_active' => 'آیا این دپارتمان برای کاربران قابل انتخاب باشد؟',
        ],

        'icons' => [
            'folder' => 'پوشه',
            'settings' => 'تنظیمات',
            'tools' => 'ابزارها',
            'technical' => 'فنی',
            'billing' => 'مالی',
            'support' => 'پشتیبانی',
            'security' => 'امنیت',
            'reports' => 'گزارشات',
            'hr' => 'منابع انسانی',
            'legal' => 'حقوقی',
        ],

        'filters' => [
            'status' => 'وضعیت',
            'all' => 'همه',
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
        ],

        'messages' => [
            'slug_copied' => 'شناسه یکتا کپی شد',
            'created_successfully' => 'دپارتمان با موفقیت ایجاد شد',
            'updated_successfully' => 'دپارتمان با موفقیت به‌روزرسانی شد',
            'deleted_successfully' => 'دپارتمان با موفقیت حذف شد',
        ],
    ],
];
