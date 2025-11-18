<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Pages
            ['name' => 'ایجاد صفحات', 'slug' => 'create-pages', 'module' => 'pages'],
            ['name' => 'ویرایش صفحات', 'slug' => 'edit-pages', 'module' => 'pages'],
            ['name' => 'حذف صفحات', 'slug' => 'delete-pages', 'module' => 'pages'],
            ['name' => 'ایجاد نوشته', 'slug' => 'create-post', 'module' => 'pages'],
            ['name' => 'ویرایش نوشته', 'slug' => 'edit-post', 'module' => 'pages'],
            ['name' => 'حذف نوشته', 'slug' => 'delete-post', 'module' => 'pages'],
            //for post category if anyone able has create-post able to add category


            ['name' => 'ایجاد استان', 'slug' => 'create-state', 'module' => 'system'],
            ['name' => 'ویرایش استان', 'slug' => 'edit-state', 'module' => 'system'],
            ['name' => 'حذف استان', 'slug' => 'delete-state', 'module' => 'system'],


            ['name' => 'ایجاد ناظر', 'slug' => 'create-reviewer', 'module' => 'users'],
            ['name' => 'ویراش ناظر', 'slug' => 'edit-reviewer', 'module' => 'users'],
            ['name' => 'حذف ناظر', 'slug' => 'delete-reviewer', 'module' => 'users'],
            ['name' => 'ایجاد مدیر استانی', 'slug' => 'create-admin', 'module' => 'users'],
            ['name' => 'ویراش مدیر استانی', 'slug' => 'edit-admin', 'module' => 'users'],
            ['name' => 'حذف مدیر استانی', 'slug' => 'delete-admin', 'module' => 'users'],
            ['name' => 'ایجاد مدیر ارشد', 'slug' => 'create-super-admin', 'module' => 'users'],
            ['name' => 'ویرایش مدیر ارشد', 'slug' => 'edit-super-admin', 'module' => 'users'],
            ['name' => 'حذف مدیر ارشد', 'slug' => 'delete-super-admin', 'module' => 'users'],

            ['name' => 'ایجاد کارگزار', 'slug' => 'create-broker', 'module' => 'users'],
            ['name' => 'ویرایش کارگزار', 'slug' => 'edit-broker', 'module' => 'users'],
            ['name' => 'حذف کارگزار', 'slug' => 'delete-broker', 'module' => 'users'],


            ['name' => 'ایجاد نظرسنجی', 'slug' => 'create-poll', 'module' => 'companies'],
            ['name' => 'ویرایش نظرسنجی', 'slug' => 'edit-poll', 'module' => 'companies'],
            ['name' => 'حذف نظرسنجی', 'slug' => 'delete-poll', 'module' => 'companies'],


            ['name' => 'ایجاد شاخصهای گواهینامه', 'slug' => 'create-certificateindicators', 'module' => 'companies'],
            ['name' => 'ویرایش شاخصهای گواهینامه', 'slug' => 'edit-certificateindicators', 'module' => 'companies'],
            ['name' => 'حذف شاخصهای گواهینامه', 'slug' => 'delete-certificateindicators', 'module' => 'companies'],

            ['name' => 'ایجاد شاخصهای تندیس', 'slug' => 'create-awardindicators', 'module' => 'companies'],
            ['name' => 'ویرایش شاخصهای تندیس', 'slug' => 'edit-awardindicators', 'module' => 'companies'],
            ['name' => 'حذف شاخصهای تندیس', 'slug' => 'delete-awardindicators', 'module' => 'companies'],

            ['name' => 'ایجاد همایش', 'slug' => 'create-confrence', 'module' => 'system'],
            ['name' => 'ویرایش همایش', 'slug' => 'edit-confrence', 'module' => 'system'],
            ['name' => 'حذف همایش', 'slug' => 'delete-confrence', 'module' => 'system'],

            ['name' => 'ایجاد نقش', 'slug' => 'create-roll', 'module' => 'system'],
            ['name' => 'ویرایش نقش', 'slug' => 'edit-roll', 'module' => 'system'],
            ['name' => 'حذف نقش', 'slug' => 'delete-roll', 'module' => 'system'],

            ['name' => 'ایجاد دسترسی', 'slug' => 'create-permision', 'module' => 'system'],
            ['name' => 'ویرایش دسترسی', 'slug' => 'edit-permision', 'module' => 'system'],
            ['name' => 'حذف دسترسی', 'slug' => 'delete-permision', 'module' => 'system'],

            // Companies
            ['name' => 'نظارت شرکتها', 'slug' => 'review-companies', 'module' => 'companies'],
            ['name' => 'نظارت شرکت برای کارگزار', 'slug' => 'review-companies-broker', 'module' => 'companies'],
            ['name' => 'حذف شرکتها', 'slug' => 'remove-companies', 'module' => 'companies'],

            //ticket
            ['name' => 'ایجاد تیکتها', 'slug' => 'create-ticket', 'module' => 'ticket'],
            ['name' => 'ویرایش تیکتها', 'slug' => 'edit-ticket', 'module' => 'ticket'],
            ['name' => 'حذف تیکتها', 'slug' => 'remove-ticket', 'module' => 'ticket'],


            // System
            ['name' => 'مدیریت تنظیمات', 'slug' => 'access-settings', 'module' => 'system'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
    }
}
