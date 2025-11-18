<?php

namespace App\Filament\Exports;

use App\Models\Company;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class CompanyExporter extends Exporter
{
    protected static ?string $model = Company::class;

    public static function getColumns(): array
    {
        return [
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

            ExportColumn::make('postal_code')
                ->label('کد پستی'),

            ExportColumn::make('logo')
                ->label('لوگو'),

            ExportColumn::make('goods_name')
                ->label('نام کالا'),

            ExportColumn::make('brand_name')
                ->label('نام برند'),

            ExportColumn::make('product_group_id')
                ->label('شناسه گروه محصول'),

            ExportColumn::make('productGroup.name')
                ->label('گروه محصول'),

            ExportColumn::make('state_id')
                ->label('شناسه استان'),

            ExportColumn::make('state.name')
                ->label('استان'),

            ExportColumn::make('address_factory')
                ->label('آدرس کارخانه'),

            ExportColumn::make('address_office')
                ->label('آدرس دفتر'),

            ExportColumn::make('tel_factory')
                ->label('تلفن کارخانه'),

            ExportColumn::make('tel_office')
                ->label('تلفن دفتر'),

            ExportColumn::make('fax')
                ->label('فکس'),

            ExportColumn::make('website')
                ->label('وب‌سایت'),

            ExportColumn::make('licensing_authority')
                ->label('مرجع صدور مجوز'),

            ExportColumn::make('operating_license_number')
                ->label('شماره مجوز فعالیت'),

            ExportColumn::make('hygiene_license_number')
                ->label('شماره مجوز بهداشت'),

            ExportColumn::make('registration_location')
                ->label('محل ثبت'),

            ExportColumn::make('registration_date')
                ->label('تاریخ ثبت'),

            ExportColumn::make('staff_member')
                ->label('تعداد کارکنان'),

            ExportColumn::make('stock_private')
                ->label('سهام خصوصی'),

            ExportColumn::make('stock_cooperative')
                ->label('سهام تعاونی'),

            ExportColumn::make('stock_gov')
                ->label('سهام دولتی'),

            ExportColumn::make('stock_other')
                ->label('سهام سایر'),

            ExportColumn::make('join_ngo')
                ->label('عضویت در انجمن'),

            ExportColumn::make('join_ngo_name')
                ->label('نام انجمن'),

            ExportColumn::make('stock_exchange')
                ->label('بورس'),

            ExportColumn::make('production_1402_rate')
                ->label('نرخ تولید ۱۴۰۲'),

            ExportColumn::make('nominal_production_capacity')
                ->label('ظرفیت تولید اسمی'),

            ExportColumn::make('export_volume')
                ->label('حجم صادرات'),

            ExportColumn::make('export_value')
                ->label('ارزش صادرات'),

            ExportColumn::make('income_forecast_year')
                ->label('پیش‌بینی درآمد سال'),

            ExportColumn::make('income_realization_rate')
                ->label('نرخ تحقق درآمد'),

            ExportColumn::make('financial_loss')
                ->label('ضرر مالی'),

            ExportColumn::make('distribution_type')
                ->label('نوع توزیع'),

            ExportColumn::make('distribution_type_others_names')
                ->label('نام سایر انواع توزیع'),

            ExportColumn::make('distribution_area')
                ->label('منطقه توزیع'),

            ExportColumn::make('distribution_area_name')
                ->label('نام منطقه توزیع'),

            ExportColumn::make('after_sales')
                ->label('خدمات پس از فروش'),

            ExportColumn::make('after_sales_units')
                ->label('واحدهای خدمات پس از فروش'),

            ExportColumn::make('after_sales_units_names')
                ->label('نام واحدهای خدمات پس از فروش'),

            ExportColumn::make('warranty_own')
                ->label('گارانتی خود'),

            ExportColumn::make('warranty_type_other')
                ->label('نوع گارانتی سایر'),

            ExportColumn::make('customer_feedback_type')
                ->label('نوع بازخورد مشتری'),

            ExportColumn::make('customer_feedback_validator')
                ->label('اعتبارسنج بازخورد مشتری'),

            ExportColumn::make('price_changes')
                ->label('تغییرات قیمت'),

            ExportColumn::make('feedback_other_name')
                ->label('نام سایر بازخوردها'),

            ExportColumn::make('price_changes_1402_rate')
                ->label('نرخ تغییرات قیمت ۱۴۰۲'),

            ExportColumn::make('price_changes_1403_rate')
                ->label('نرخ تغییرات قیمت ۱۴۰۳'),

            ExportColumn::make('standard_certificate_number')
                ->label('شماره گواهی استاندارد'),

            ExportColumn::make('standard_certificate_date')
                ->label('تاریخ گواهی استاندارد'),

            ExportColumn::make('is_own_iso')
                ->label('ISO خود')
                ->formatStateUsing(fn($state) => $state ? 'دارد' : 'ندارد'),

            ExportColumn::make('required_license')
                ->label('مجوز مورد نیاز'),

            ExportColumn::make('quality_certificate')
                ->label('گواهی کیفیت'),

            ExportColumn::make('environmental_certificate')
                ->label('گواهی زیست‌محیطی'),

            ExportColumn::make('others_certificate')
                ->label('سایر گواهی‌ها'),

            ExportColumn::make('invoice_sales_type')
                ->label('نوع فروش فاکتور'),

            ExportColumn::make('interaction_customers_type')
                ->label('نوع تعامل با مشتریان'),

            ExportColumn::make('interaction_customers_year')
                ->label('سال تعامل با مشتریان'),

            ExportColumn::make('refer_type')
                ->label('نوع ارجاع'),

            ExportColumn::make('refer_type_other')
                ->label('نوع ارجاع سایر'),

            ExportColumn::make('interaction_customers_info')
                ->label('اطلاعات تعامل با مشتریان'),

            ExportColumn::make('customer_complaints')
                ->label('شکایات مشتریان'),

            ExportColumn::make('customer_complaints_other')
                ->label('شکایات مشتریان سایر'),

            ExportColumn::make('user_id')
                ->label('شناسه کاربر'),

            ExportColumn::make('user.name')
                ->label('نام کاربر'),

            ExportColumn::make('supervisor_id')
                ->label('شناسه ناظر'),

            ExportColumn::make('supervisor.name')
                ->label('نام ناظر'),

            ExportColumn::make('conference_id')
                ->label('شناسه همایش'),

            ExportColumn::make('conference.name')
                ->label('نام همایش'),

            ExportColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(function ($state) {
                    return match ($state) {
                        'active' => 'فعال',
                        'inactive' => 'غیرفعال',
                        'pending' => 'در انتظار',
                        'rejected' => 'رد شده',
                        default => $state
                    };
                }),

            ExportColumn::make('bio')
                ->label('بیوگرافی'),

            ExportColumn::make('created_at')
                ->label('تاریخ ایجاد')
                ->formatStateUsing(fn($state) => $state?->format('Y/m/d H:i')),

            ExportColumn::make('updated_at')
                ->label('تاریخ بروزرسانی')
                ->formatStateUsing(fn($state) => $state?->format('Y/m/d H:i')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'خروجی شرکت‌ها با موفقیت تکمیل شد و ' . number_format($export->successful_rows) . ' رکورد صادر شد.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' رکورد به دلیل خطا صادر نشد.';
        }

        return $body;
    }
}
