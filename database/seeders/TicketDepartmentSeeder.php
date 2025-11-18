<?php

namespace Database\Seeders;

use App\Models\TicketDepartment;
use Illuminate\Database\Seeder;

class TicketDepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'پشتیبانی فنی',
                'slug' => 'technical-support',
                'description' => 'مسائل فنی، باگ‌ها و مشکلات سیستم',
                'color' => '#ef4444',
                'icon' => 'heroicon-o-cog-6-tooth',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'پشتیبانی عمومی',
                'slug' => 'general-support',
                'description' => 'سوالات عمومی و کمک و راهنمایی',
                'color' => '#3b82f6',
                'icon' => 'heroicon-o-question-mark-circle',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'حسابداری و صورت‌حساب',
                'slug' => 'billing',
                'description' => 'استعلامات صورت‌حساب و مسائل پرداخت',
                'color' => '#10b981',
                'icon' => 'heroicon-o-currency-dollar',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'درخواست ویژگی جدید',
                'slug' => 'feature-request',
                'description' => 'درخواست ویژگی‌های جدید یا بهبودهای سیستم',
                'color' => '#f59e0b',
                'icon' => 'heroicon-o-light-bulb',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'گزارش خطا',
                'slug' => 'bug-report',
                'description' => 'گزارش باگ‌ها و مشکلات نرم‌افزاری',
                'color' => '#dc2626',
                'icon' => 'heroicon-o-bug-ant',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'امنیت',
                'slug' => 'security',
                'description' => 'نگرانی‌های امنیتی و آسیب‌پذیری‌ها',
                'color' => '#7c3aed',
                'icon' => 'heroicon-o-shield-check',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'مدیریت حساب کاربری',
                'slug' => 'account-management',
                'description' => 'مسائل مربوط به حساب کاربری و پروفایل',
                'color' => '#059669',
                'icon' => 'heroicon-o-user-circle',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'آموزش و راهنما',
                'slug' => 'training-guide',
                'description' => 'آموزش نحوه استفاده و راهنمای کاربری',
                'color' => '#0891b2',
                'icon' => 'heroicon-o-academic-cap',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'مشکلات شبکه و اتصال',
                'slug' => 'network-connectivity',
                'description' => 'مشکلات شبکه، اتصال اینترنت و دسترسی',
                'color' => '#c2410c',
                'icon' => 'heroicon-o-wifi',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'بازخورد و پیشنهادات',
                'slug' => 'feedback-suggestions',
                'description' => 'بازخوردها، پیشنهادات و نظرات کاربران',
                'color' => '#7c2d12',
                'icon' => 'heroicon-o-chat-bubble-left-right',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'مسائل قانونی',
                'slug' => 'legal-issues',
                'description' => 'مسائل قانونی، حریم خصوصی و قوانین استفاده',
                'color' => '#4c1d95',
                'icon' => 'heroicon-o-scale',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'پشتیبانی موبایل',
                'slug' => 'mobile-support',
                'description' => 'مسائل مربوط به اپلیکیشن موبایل',
                'color' => '#be123c',
                'icon' => 'heroicon-o-device-phone-mobile',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            TicketDepartment::updateOrCreate(
                ['slug' => $department['slug']], // Check by slug to avoid duplicates
                $department
            );
        }
    }
}
