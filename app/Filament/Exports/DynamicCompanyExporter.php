<?php

namespace App\Filament\Exports;

use App\Models\Company;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class DynamicCompanyExporter extends Exporter
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        // Add debug logging
        Log::info('DynamicCompanyExporter::getColumns called');

        // Get selected columns from session
        $selectedColumns = session('export_selected_columns', []);

        Log::info('Selected columns from session', [
            'columns' => $selectedColumns
        ]);

        // If no columns selected, use default columns
        if (empty($selectedColumns)) {
            $selectedColumns = [
                'id',
                'company_name',
                'ceo_name',
                'status',
                'created_at'
            ];
            Log::info('Using default columns', ['columns' => $selectedColumns]);
        }

        // Define all available columns
        $allColumns = [
            'id' => ExportColumn::make('id')->label('شناسه'),
            'company_name' => ExportColumn::make('company_name')->label('نام شرکت'),
            'slug' => ExportColumn::make('slug')->label('نام مستعار'),
            'ceo_name' => ExportColumn::make('ceo_name')->label('نام مدیرعامل'),
            'ceo_tel' => ExportColumn::make('ceo_tel')->label('تلفن مدیرعامل'),
            'ceo_fax' => ExportColumn::make('ceo_fax')->label('فکس مدیرعامل'),
            'bio' => ExportColumn::make('bio')
                ->label('معرفی شرکت')
                ->formatStateUsing(fn($state) => strip_tags($state ?? '')),
            'tel_factory' => ExportColumn::make('tel_factory')->label('تلفن کارخانه'),
            'tel_office' => ExportColumn::make('tel_office')->label('تلفن دفتر'),
            'fax' => ExportColumn::make('fax')->label('فکس'),
            'website' => ExportColumn::make('website')->label('وبسایت'),
            'postal_code' => ExportColumn::make('postal_code')->label('کد پستی'),
            'address_factory' => ExportColumn::make('address_factory')->label('آدرس کارخانه'),
            'address_office' => ExportColumn::make('address_office')->label('آدرس دفتر'),
            'state.name' => ExportColumn::make('state.name')->label('استان'),
            'productGroup.name' => ExportColumn::make('productGroup.name')->label('گروه محصول'),
            'conference.name' => ExportColumn::make('conference.name')->label('همایش'),
            'supervisor.name' => ExportColumn::make('supervisor.name')->label('ناظر'),
            'user.name' => ExportColumn::make('user.name')->label('کاربر ثبت‌کننده'),
            'user.email' => ExportColumn::make('user.email')->label('ایمیل کاربر'),
            'goods_name' => ExportColumn::make('goods_name')->label('نام کالا'),
            'brand_name' => ExportColumn::make('brand_name')->label('نام برند'),
            'licensing_authority' => ExportColumn::make('licensing_authority')->label('مرجع صدور مجوز'),
            'operating_license_number' => ExportColumn::make('operating_license_number')->label('شماره پروانه فعالیت'),
            'hygiene_license_number' => ExportColumn::make('hygiene_license_number')->label('شماره پروانه بهداشت'),
            'registration_location' => ExportColumn::make('registration_location')->label('محل ثبت'),
            'registration_date' => ExportColumn::make('registration_date')
                ->label('تاریخ ثبت')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d') : ''),
            'export_value' => ExportColumn::make('export_value')->label('ارزش صادرات'),
            'export_volume' => ExportColumn::make('export_volume')->label('حجم صادرات'),
            'income_forecast_year' => ExportColumn::make('income_forecast_year')->label('پیش‌بینی درآمد سال'),
            'income_realization_rate' => ExportColumn::make('income_realization_rate')->label('نرخ تحقق درآمد'),
            'financial_loss' => ExportColumn::make('financial_loss')->label('ضرر مالی'),
            'production_1402_rate' => ExportColumn::make('production_1402_rate')->label('نرخ تولید ۱۴۰۲'),
            'nominal_production_capacity' => ExportColumn::make('nominal_production_capacity')->label('ظرفیت تولید اسمی'),
            'staff_member' => ExportColumn::make('staff_member')->label('تعداد کارکنان'),
            'stock_private' => ExportColumn::make('stock_private')->label('سهام خصوصی'),
            'stock_cooperative' => ExportColumn::make('stock_cooperative')->label('سهام تعاونی'),
            'stock_gov' => ExportColumn::make('stock_gov')->label('سهام دولتی'),
            'stock_other' => ExportColumn::make('stock_other')->label('سایر سهام'),
            'join_ngo' => ExportColumn::make('join_ngo')
                ->label('عضو تشکل')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),
            'join_ngo_name' => ExportColumn::make('join_ngo_name')->label('نام تشکل'),
            'stock_exchange' => ExportColumn::make('stock_exchange')
                ->label('عضو بورس')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),
            'distribution_type' => ExportColumn::make('distribution_type')->label('نوع توزیع'),
            'distribution_type_others_names' => ExportColumn::make('distribution_type_others_names')->label('نام سایر انواع توزیع'),
            'distribution_area' => ExportColumn::make('distribution_area')->label('منطقه توزیع'),
            'distribution_area_name' => ExportColumn::make('distribution_area_name')->label('نام منطقه توزیع'),
            'after_sales' => ExportColumn::make('after_sales')->label('خدمات پس از فروش'),
            'after_sales_units' => ExportColumn::make('after_sales_units')->label('واحدهای خدمات پس از فروش'),
            'after_sales_units_names' => ExportColumn::make('after_sales_units_names')->label('نام واحدهای خدمات پس از فروش'),
            'warranty_own' => ExportColumn::make('warranty_own')->label('گارانتی شخصی'),
            'warranty_type_other' => ExportColumn::make('warranty_type_other')->label('نوع گارانتی دیگر'),
            'customer_feedback_type' => ExportColumn::make('customer_feedback_type')->label('نوع بازخورد مشتری'),
            'customer_feedback_validator' => ExportColumn::make('customer_feedback_validator')->label('اعتبارسنج بازخورد مشتری'),
            'feedback_other_name' => ExportColumn::make('feedback_other_name')->label('نام سایر بازخوردها'),
            'customer_complaints' => ExportColumn::make('customer_complaints')->label('شکایات مشتریان'),
            'customer_complaints_other' => ExportColumn::make('customer_complaints_other')->label('سایر شکایات مشتریان'),
            'price_changes' => ExportColumn::make('price_changes')->label('تغییرات قیمت'),
            'price_changes_1402_rate' => ExportColumn::make('price_changes_1402_rate')->label('نرخ تغییرات قیمت ۱۴۰۲'),
            'price_changes_1403_rate' => ExportColumn::make('price_changes_1403_rate')->label('نرخ تغییرات قیمت ۱۴۰۳'),
            'interaction_customers_type' => ExportColumn::make('interaction_customers_type')->label('نوع تعامل با مشتریان'),
            'interaction_customers_year' => ExportColumn::make('interaction_customers_year')->label('سال تعامل با مشتریان'),
            'interaction_customers_info' => ExportColumn::make('interaction_customers_info')->label('اطلاعات تعامل با مشتریان'),
            'refer_type' => ExportColumn::make('refer_type')->label('نوع ارجاع'),
            'refer_type_other' => ExportColumn::make('refer_type_other')->label('نوع ارجاع دیگر'),
            'standard_certificate_number' => ExportColumn::make('standard_certificate_number')->label('شماره گواهینامه استاندارد'),
            'standard_certificate_date' => ExportColumn::make('standard_certificate_date')
                ->label('تاریخ گواهینامه استاندارد')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d') : ''),
            'is_own_iso' => ExportColumn::make('is_own_iso')
                ->label('دارای ISO شخصی')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),
            'required_license' => ExportColumn::make('required_license')->label('مجوز مورد نیاز'),
            'quality_certificate' => ExportColumn::make('quality_certificate')->label('گواهینامه کیفیت'),
            'environmental_certificate' => ExportColumn::make('environmental_certificate')->label('گواهینامه زیست‌محیطی'),
            'others_certificate' => ExportColumn::make('others_certificate')->label('سایر گواهینامه‌ها'),
            'invoice_sales_type' => ExportColumn::make('invoice_sales_type')->label('نوع فروش فاکتور'),
            'status' => ExportColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(fn($state) => match ($state) {
                    'active' => 'فعال',
                    'inactive' => 'غیرفعال',
                    'pending' => 'در انتظار',
                    'approved' => 'تأیید شده',
                    'rejected' => 'رد شده',
                    'draft' => 'پیش‌نویس',
                    'under_review' => 'در حال بررسی',
                    'suspended' => 'تعلیق شده',
                    default => $state ?? ''
                }),
            'created_at' => ExportColumn::make('created_at')
                ->label('تاریخ ایجاد')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d H:i') : ''),
            'updated_at' => ExportColumn::make('updated_at')
                ->label('تاریخ بروزرسانی')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d H:i') : ''),
        ];

        // Return only selected columns
        $exportColumns = [];
        foreach ($selectedColumns as $columnKey) {
            if (isset($allColumns[$columnKey])) {
                $exportColumns[] = $allColumns[$columnKey];
                Log::info('Added column to export', ['column' => $columnKey]);
            } else {
                Log::warning('Column not found in allColumns', ['column' => $columnKey]);
            }
        }

        // Clear the session after getting the columns
        session()->forget('export_selected_columns');

        Log::info('Final export columns count', ['count' => count($exportColumns)]);

        return $exportColumns;
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'صادرات شرکت‌ها تکمیل شد و ' . number_format($export->successful_rows) . ' ' . 'ردیف صادر شد.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . 'ردیف ناموفق بود.';
        }

        return $body;
    }

    public static function getEloquentQuery(): Builder
    {
        Log::info('DynamicCompanyExporter::getEloquentQuery called');

        return parent::getEloquentQuery()->with([
            'state',
            'productGroup',
            'conference',
            'user',
            'supervisor'
        ]);
    }

    public static function modifyQuery(Builder $query): Builder
    {
        Log::info('DynamicCompanyExporter::modifyQuery called');

        $user = auth()->user();

        // For debugging, let's first try without any restrictions
        Log::info('User role check', [
            'user_id' => $user->id,
            'user_roles' => $user->roles->pluck('name')->toArray() ?? []
        ]);

        // Temporarily remove all restrictions for testing
        return $query;

        /* Original code - uncomment after debugging
        // SuperAdmin can see all companies
        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Admin can see companies in their state's conferences
        if ($user->isAdmin()) {
            return $query->whereHas('conference', function ($q) use ($user) {
                $q->where('state_id', $user->state_id);
            });
        }

        // Reviewer can only see companies in their assigned conferences
        if ($user->isReviewer()) {
            return $query->where(function ($q) use ($user) {
                $q->whereIn(
                    'conference_id',
                    $user->reviewingConferences()->pluck('conferences.id')
                )->orWhere('supervisor_id', $user->id);
            });
        }

        // BrokerUser can only see companies assigned to them
        if ($user->isBrokerUser()) {
            return $query->where('supervisor_id', $user->id);
        }

        return $query;
        */
    }
}
