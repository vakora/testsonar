<?php

namespace App\Filament\Exports;

use App\Models\Company;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;

class CompanyExporterPro extends Exporter
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
            // Basic Information
            ExportColumn::make('id')
                ->label('شناسه'),
            ExportColumn::make('company_name')
                ->label('نام شرکت'),
            ExportColumn::make('slug')
                ->label('نام مستعار'),
            ExportColumn::make('ceo_name')
                ->label('نام مدیرعامل'),
            ExportColumn::make('ceo_tel')
                ->label('تلفن مدیرعامل'),
            ExportColumn::make('ceo_fax')
                ->label('فکس مدیرعامل'),
            ExportColumn::make('bio')
                ->label('معرفی شرکت')
                ->formatStateUsing(fn($state) => strip_tags($state)),

            // Contact Information
            ExportColumn::make('tel_factory')
                ->label('تلفن کارخانه'),
            ExportColumn::make('tel_office')
                ->label('تلفن دفتر'),
            ExportColumn::make('fax')
                ->label('فکس'),
            ExportColumn::make('website')
                ->label('وبسایت'),
            ExportColumn::make('postal_code')
                ->label('کد پستی'),

            // Address Information
            ExportColumn::make('address_factory')
                ->label('آدرس کارخانه'),
            ExportColumn::make('address_office')
                ->label('آدرس دفتر'),

            // Related Data
            ExportColumn::make('state.name')
                ->label('استان'),
            ExportColumn::make('productGroup.name')
                ->label('گروه محصول'),
            ExportColumn::make('conference.name')
                ->label('همایش'),
            ExportColumn::make('supervisor.name')
                ->label('ناظر'),
            ExportColumn::make('user.name')
                ->label('کاربر ثبت‌کننده'),
            ExportColumn::make('user.email')
                ->label('ایمیل کاربر'),

            // Product Information
            ExportColumn::make('goods_name')
                ->label('نام کالا'),
            ExportColumn::make('brand_name')
                ->label('نام برند'),

            // License Information
            ExportColumn::make('licensing_authority')
                ->label('مرجع صدور مجوز'),
            ExportColumn::make('operating_license_number')
                ->label('شماره پروانه فعالیت'),
            ExportColumn::make('hygiene_license_number')
                ->label('شماره پروانه بهداشت'),
            ExportColumn::make('registration_location')
                ->label('محل ثبت'),
            ExportColumn::make('registration_date')
                ->label('تاریخ ثبت')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d') : ''),

            // Financial Information
            ExportColumn::make('export_value')
                ->label('ارزش صادرات'),
            ExportColumn::make('export_volume')
                ->label('حجم صادرات'),
            ExportColumn::make('income_forecast_year')
                ->label('پیش‌بینی درآمد سال'),
            ExportColumn::make('income_realization_rate')
                ->label('نرخ تحقق درآمد'),
            ExportColumn::make('financial_loss')
                ->label('ضرر مالی'),

            // Production Information
            ExportColumn::make('production_1402_rate')
                ->label('نرخ تولید ۱۴۰۲'),
            ExportColumn::make('nominal_production_capacity')
                ->label('ظرفیت تولید اسمی'),
            ExportColumn::make('staff_member')
                ->label('تعداد کارکنان'),

            // Stock Information
            ExportColumn::make('stock_private')
                ->label('سهام خصوصی'),
            ExportColumn::make('stock_cooperative')
                ->label('سهام تعاونی'),
            ExportColumn::make('stock_gov')
                ->label('سهام دولتی'),
            ExportColumn::make('stock_other')
                ->label('سایر سهام'),

            // NGO and Stock Exchange
            ExportColumn::make('join_ngo')
                ->label('عضو تشکل')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),
            ExportColumn::make('join_ngo_name')
                ->label('نام تشکل'),
            ExportColumn::make('stock_exchange')
                ->label('عضو بورس')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),

            // Distribution Information
            ExportColumn::make('distribution_type')
                ->label('نوع توزیع'),
            ExportColumn::make('distribution_type_others_names')
                ->label('نام سایر انواع توزیع'),
            ExportColumn::make('distribution_area')
                ->label('منطقه توزیع'),
            ExportColumn::make('distribution_area_name')
                ->label('نام منطقه توزیع'),

            // After Sales Services
            ExportColumn::make('after_sales')
                ->label('خدمات پس از فروش'),
            ExportColumn::make('after_sales_units')
                ->label('واحدهای خدمات پس از فروش'),
            ExportColumn::make('after_sales_units_names')
                ->label('نام واحدهای خدمات پس از فروش'),

            // Warranty Information
            ExportColumn::make('warranty_own')
                ->label('گارانتی شخصی'),
            ExportColumn::make('warranty_type_other')
                ->label('نوع گارانتی دیگر'),

            // Customer Feedback
            ExportColumn::make('customer_feedback_type')
                ->label('نوع بازخورد مشتری'),
            ExportColumn::make('customer_feedback_validator')
                ->label('اعتبارسنج بازخورد مشتری'),
            ExportColumn::make('feedback_other_name')
                ->label('نام سایر بازخوردها'),
            ExportColumn::make('customer_complaints')
                ->label('شکایات مشتریان'),
            ExportColumn::make('customer_complaints_other')
                ->label('سایر شکایات مشتریان'),

            // Price Changes
            ExportColumn::make('price_changes')
                ->label('تغییرات قیمت'),
            ExportColumn::make('price_changes_1402_rate')
                ->label('نرخ تغییرات قیمت ۱۴۰۲'),
            ExportColumn::make('price_changes_1403_rate')
                ->label('نرخ تغییرات قیمت ۱۴۰۳'),

            // Customer Interaction
            ExportColumn::make('interaction_customers_type')
                ->label('نوع تعامل با مشتریان'),
            ExportColumn::make('interaction_customers_year')
                ->label('سال تعامل با مشتریان'),
            ExportColumn::make('interaction_customers_info')
                ->label('اطلاعات تعامل با مشتریان'),

            // Referral Information
            ExportColumn::make('refer_type')
                ->label('نوع ارجاع'),
            ExportColumn::make('refer_type_other')
                ->label('نوع ارجاع دیگر'),

            // Certificates
            ExportColumn::make('standard_certificate_number')
                ->label('شماره گواهینامه استاندارد'),
            ExportColumn::make('standard_certificate_date')
                ->label('تاریخ گواهینامه استاندارد')
                ->formatStateUsing(fn($state) => $state ? $state->format('Y/m/d') : ''),
            ExportColumn::make('is_own_iso')
                ->label('دارای ISO شخصی')
                ->formatStateUsing(fn($state) => $state ? 'بله' : 'خیر'),
            ExportColumn::make('required_license')
                ->label('مجوز مورد نیاز'),
            ExportColumn::make('quality_certificate')
                ->label('گواهینامه کیفیت'),
            ExportColumn::make('environmental_certificate')
                ->label('گواهینامه زیست‌محیطی'),
            ExportColumn::make('others_certificate')
                ->label('سایر گواهینامه‌ها'),

            // Invoice and Sales
            ExportColumn::make('invoice_sales_type')
                ->label('نوع فروش فاکتور'),

            // Status and Timestamps
            ExportColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(function ($state) {
                    return match ($state) {
                        'pending' => 'در انتظار بررسی',
                        'under_review' => 'در حال بررسی',
                        'approved' => 'تایید شده',
                        'rejected' => 'رد شده',
                        'needs_revision' => 'نیاز به اصلاح',
                        default => $state,
                    };
                }),
            ExportColumn::make('created_at')
                ->label('تاریخ ایجاد')
                ->formatStateUsing(fn($state) => $state->format('Y/m/d H:i')),
            ExportColumn::make('updated_at')
                ->label('تاریخ بروزرسانی')
                ->formatStateUsing(fn($state) => $state->format('Y/m/d H:i')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'صادرات شرکت‌ها تکمیل شد و ' . number_format($export->successful_rows) . ' ' . 'ردیف صادر شد.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . 'ردیف ناموفق بود.';
        }

        return $body;
    }
}
