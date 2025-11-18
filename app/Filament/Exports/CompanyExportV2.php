<?php

namespace App\Filament\Exports;

use App\Models\Company;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Exports\Enums\ExportFormat;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CompanyExportV2 extends Exporter
{
    protected static ?string $model = Company::class;

    protected static ?string $job = \App\Jobs\CompanyExportJob::class;

    public static function getColumns(): array
    {
        Log::info('CompanyExporter: Getting columns for export');

        return [
            // Basic Info
            ExportColumn::make('id')
                ->label('شناسه'),
            ExportColumn::make('company_name')
                ->label('نام شرکت'),
            ExportColumn::make('slug')
                ->label('نام مستعار'),
            ExportColumn::make('ceo_name')
                ->label('نام مدیرعامل'),
            ExportColumn::make('bio')
                ->label('معرفی شرکت'),

            // Contact Info
            ExportColumn::make('ceo_tel')
                ->label('تلفن مدیرعامل'),
            ExportColumn::make('ceo_fax')
                ->label('فکس مدیرعامل'),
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
            ExportColumn::make('postal_code')
                ->label('کد پستی'),

            // Relationships
            ExportColumn::make('state.name')
                ->label('استان'),
            ExportColumn::make('conference.name')
                ->label('همایش'),
            ExportColumn::make('productGroup.name')
                ->label('گروه محصول'),
            ExportColumn::make('supervisor.name')
                ->label('ارزیاب'),

            // Product Info
            ExportColumn::make('goods_name')
                ->label('نام کالا'),
            ExportColumn::make('brand_name')
                ->label('نام برند'),

            // Legal Info
            ExportColumn::make('licensing_authority')
                ->label('مرجع صدور مجوز'),
            ExportColumn::make('operating_license_number')
                ->label('شماره پروانه بهره‌برداری'),
            ExportColumn::make('hygiene_license_number')
                ->label('شماره پروانه بهداشت'),
            ExportColumn::make('registration_location')
                ->label('محل ثبت'),
            ExportColumn::make('registration_date')
                ->label('تاریخ ثبت')
                ->formatStateUsing(fn($state) => $state ? Carbon::parse($state)->format('Y/m/d') : ''),
            ExportColumn::make('staff_member')
                ->label('تعداد کارکنان'),

            // Distribution Info
            ExportColumn::make('distribution_type')
                ->label('نوع توزیع')
                ->formatStateUsing(fn($state) => match ($state) {
                    'distribution_type_companies' => 'توزیع از طریق شرکت‌ها',
                    'distribution_type_self' => 'توزیع مستقیم',
                    'distribution_type_agents' => 'توزیع از طریق نمایندگی‌ها',
                    'distribution_type_retails' => 'توزیع خرده‌فروشی',
                    'distribution_type_others' => 'سایر',
                    default => $state
                }),
            ExportColumn::make('distribution_type_others_names')
                ->label('نام سایر روش‌های توزیع'),
            ExportColumn::make('distribution_area')
                ->label('منطقه توزیع')
                ->formatStateUsing(fn($state) => match ($state) {
                    '10_to_20' => '10 تا 20 استان',
                    '20_to_more' => '20 استان به بالا',
                    default => $state
                }),
            ExportColumn::make('distribution_area_names')
                ->label('نام مناطق توزیع'),

            // Financial Info
            ExportColumn::make('stock_private')
                ->label('سهام خصوصی (%)'),
            ExportColumn::make('stock_cooperative')
                ->label('سهام تعاونی (%)'),
            ExportColumn::make('stock_gov')
                ->label('سهام دولتی (%)'),
            ExportColumn::make('stock_other')
                ->label('سایر سهام (%)'),
            ExportColumn::make('production_1402_rate')
                ->label('میزان تولید 1402 (میلیون ریال)'),
            ExportColumn::make('nominal_production_capacity')
                ->label('ظرفیت تولید اسمی'),
            ExportColumn::make('export_volume')
                ->label('حجم صادرات'),
            ExportColumn::make('export_value')
                ->label('ارزش صادرات'),
            ExportColumn::make('income_forecast_year')
                ->label('پیش‌بینی درآمد سال'),
            ExportColumn::make('income_realization_rate')
                ->label('نرخ تحقق درآمد (%)'),
            ExportColumn::make('financial_loss')
                ->label('زیان مالی (%)'),
            ExportColumn::make('join_ngo')
                ->label('عضویت در انجمن')
                ->formatStateUsing(fn($state) => match ($state) {
                    'yes' => 'بله',
                    'no' => 'خیر',
                    default => $state
                }),
            ExportColumn::make('join_ngo_name')
                ->label('نام انجمن'),
            ExportColumn::make('stock_exchange')
                ->label('وضعیت بورس')
                ->formatStateUsing(fn($state) => match ($state) {
                    'status_ok' => 'فعال',
                    'status_nok' => 'غیرفعال',
                    'status_unknown' => 'نامشخص',
                    default => $state
                }),

            // After Sales
            ExportColumn::make('after_sales')
                ->label('خدمات پس از فروش')
                ->formatStateUsing(fn($state) => $state === 'yes' ? 'دارد' : 'ندارد'),
            ExportColumn::make('after_sales_units_names')
                ->label('نام واحدهای خدمات پس از فروش'),
            ExportColumn::make('warranty_own')
                ->label('نوع گارانتی')
                ->formatStateUsing(fn($state) => match ($state) {
                    'warranty_type1' => 'گارانتی شرکت',
                    'warranty_type2' => 'گارانتی نمایندگی',
                    'warranty_type3' => 'گارانتی مشترک',
                    'warranty_type4' => 'فاقد گارانتی',
                    'warranty_type5' => 'سایر',
                    default => $state
                }),
            ExportColumn::make('warranty_type_other')
                ->label('سایر انواع گارانتی'),

            // Customer Feedback
            ExportColumn::make('customer_feedback_type')
                ->label('نوع بازخورد مشتری')
                ->formatStateUsing(fn($state) => match ($state) {
                    'feedback_type1' => 'تلفنی',
                    'feedback_type2' => 'آنلاین',
                    'feedback_type3' => 'حضوری',
                    'feedback_type4' => 'سایر',
                    default => $state
                }),
            ExportColumn::make('feedback_other_name')
                ->label('سایر روش‌های بازخورد'),
            ExportColumn::make('interaction_customers_type')
                ->label('تعامل با مشتریان')
                ->formatStateUsing(fn($state) => $state === 'feedback_type1' ? 'دارد' : 'ندارد'),
            ExportColumn::make('interaction_customers_year')
                ->label('سال تعامل با مشتریان'),
            ExportColumn::make('interaction_customers_info')
                ->label('اطلاعات تعامل با مشتریان'),
            ExportColumn::make('customer_feedback_validator')
                ->label('تأییدکننده بازخورد مشتری'),
            ExportColumn::make('customer_complaints')
                ->label('شکایات مشتری')
                ->formatStateUsing(fn($state) => match ($state) {
                    'customer_complaints1' => 'کیفیت محصول',
                    'customer_complaints2' => 'خدمات پس از فروش',
                    'customer_complaints3' => 'تأخیر در تحویل',
                    'customer_complaints4' => 'سایر',
                    default => $state
                }),
            ExportColumn::make('customer_complaints_other')
                ->label('سایر شکایات'),

            // Price Info
            ExportColumn::make('price_changes')
                ->label('تغییرات قیمت')
                ->formatStateUsing(fn($state) => $state === 'yes' ? 'دارد' : 'ندارد'),
            ExportColumn::make('price_changes_1402_rate')
                ->label('نرخ تغییر قیمت 1402 (%)'),
            ExportColumn::make('price_changes_1403_rate')
                ->label('نرخ تغییر قیمت 1403 (%)'),

            // Certification
            ExportColumn::make('required_license')
                ->label('مجوز لازم')
                ->formatStateUsing(fn($state) => $state === 'yes' ? 'دارد' : 'ندارد'),
            ExportColumn::make('standard_certificate_number')
                ->label('شماره گواهی استاندارد'),
            ExportColumn::make('standard_certificate_date')
                ->label('تاریخ گواهی استاندارد')
                ->formatStateUsing(fn($state) => $state ? Carbon::parse($state)->format('Y/m/d') : ''),
            ExportColumn::make('is_own_iso')
                ->label('گواهی ISO')
                ->formatStateUsing(fn($state) => match ($state) {
                    'own' => 'دارد',
                    'not_own' => 'ندارد',
                    default => $state
                }),
            ExportColumn::make('environmental_certificate')
                ->label('گواهی محیط زیست')
                ->formatStateUsing(fn($state) => match ($state) {
                    'own' => 'دارد',
                    'not_own' => 'ندارد',
                    default => $state
                }),
            ExportColumn::make('quality_certificate')
                ->label('گواهی کیفیت')
                ->formatStateUsing(fn($state) => match ($state) {
                    'own' => 'دارد',
                    'not_own' => 'ندارد',
                    default => $state
                }),
            ExportColumn::make('others_certificate')
                ->label('سایر گواهی‌ها'),

            // Additional Info
            ExportColumn::make('invoice_sales_type')
                ->label('نوع فاکتور فروش')
                ->formatStateUsing(fn($state) => match ($state) {
                    'invoice_type1' => 'رسمی',
                    'invoice_type2' => 'غیررسمی',
                    'invoice_type3' => 'مختلط',
                    default => $state
                }),
            ExportColumn::make('refer_type')
                ->label('نحوه آشنایی')
                ->formatStateUsing(fn($state) => match ($state) {
                    'refer_type1' => 'وب‌سایت',
                    'refer_type2' => 'شبکه‌های اجتماعی',
                    'refer_type3' => 'معرفی دوستان',
                    'refer_type4' => 'تبلیغات',
                    'refer_type5' => 'سایر',
                    default => $state
                }),
            ExportColumn::make('refer_type_other')
                ->label('سایر روش‌های آشنایی'),

            // System Fields
            ExportColumn::make('status')
                ->label('وضعیت')
                ->formatStateUsing(fn($state) => match ($state) {
                    'pending' => 'در انتظار تایید',
                    'approved' => 'تأیید شده',
                    'rejected' => 'رد شده',
                    'reviewing' => 'در حال بررسی',
                    default => $state
                }),
            ExportColumn::make('rank')
                ->label('رتبه'),
            ExportColumn::make('created_at')
                ->label('تاریخ ایجاد')
                ->formatStateUsing(fn($state) => $state ? Carbon::parse($state)->format('Y/m/d H:i') : ''),
            ExportColumn::make('updated_at')
                ->label('تاریخ بروزرسانی')
                ->formatStateUsing(fn($state) => $state ? Carbon::parse($state)->format('Y/m/d H:i') : ''),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        Log::info('CompanyExporter: Building query for export');

        $query = parent::getEloquentQuery();
        $user = auth()->user();

        Log::info('CompanyExporter: User info', [
            'user_id' => $user->id,
            'user_roles' => $user->roles->pluck('name')->toArray()
        ]);

        // Apply role-based filtering
        if ($user->isSuperAdmin()) {
            Log::info('CompanyExporter: SuperAdmin - showing all companies');
            return $query->with(['state', 'conference', 'productGroup', 'supervisor']);
        }

        if ($user->isAdmin()) {
            Log::info('CompanyExporter: Admin - filtering by state', ['state_id' => $user->state_id]);
            return $query->whereHas('conference', function ($q) use ($user) {
                $q->where('state_id', $user->state_id);
            })->with(['state', 'conference', 'productGroup', 'supervisor']);
        }

        if ($user->isReviewer()) {
            $conferenceIds = $user->reviewingConferences()->pluck('conferences.id');
            Log::info('CompanyExporter: Reviewer - filtering by conferences', [
                'conference_ids' => $conferenceIds->toArray()
            ]);

            return $query->where(function ($q) use ($user, $conferenceIds) {
                $q->whereIn('conference_id', $conferenceIds)
                    ->orWhere('supervisor_id', $user->id);
            })->with(['state', 'conference', 'productGroup', 'supervisor']);
        }

        if ($user->isBrokerUser()) {
            Log::info('CompanyExporter: BrokerUser - filtering by supervisor');
            return $query->where('supervisor_id', $user->id)
                ->with(['state', 'conference', 'productGroup', 'supervisor']);
        }

        Log::warning('CompanyExporter: Unknown user role, returning empty query');
        return $query->whereRaw('1 = 0'); // Return empty result for unknown roles
    }

    public function start(): void
    {
        Log::info('CompanyExporter: Export started', [
            'export_id' => $this->export->id,
            'user_id' => auth()->id(),
            'timestamp' => now()
        ]);

        parent::start();
    }

    public function complete(): void
    {
        Log::info('CompanyExporter: Export completed', [
            'export_id' => $this->export->id,
            'successful_rows' => $this->export->successful_rows,
            'processed_rows' => $this->export->processed_rows,
            'failed_rows' => $this->export->getFailedRowsCount(),
            'timestamp' => now()
        ]);

        parent::complete();
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        Log::info('CompanyExporter: Creating completion notification', [
            'export_id' => $export->id,
            'successful_rows' => $export->successful_rows,
            'failed_rows' => $export->getFailedRowsCount()
        ]);

        $body = 'خروجی ' . number_format($export->successful_rows) . ' شرکت با موفقیت تکمیل شد.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ردیف ناموفق بود.';
        }

        $body .= ' فایل آماده دانلود است.';

        Log::info('CompanyExporter: Notification body created', ['body' => $body]);

        return $body;
    }

    public static function getCompletedNotificationActions(Export $export): array
    {
        Log::info('CompanyExporter: Creating notification actions', [
            'export_id' => $export->id,
            'file_name' => $export->file_name
        ]);

        return [
            \Filament\Notifications\Actions\Action::make('download')
                ->label('دانلود فایل')
                ->url(route('filament.admin.exports.download', $export))
                ->button()
                ->color('success'),
        ];
    }

    public function getJobBatchName(): ?string
    {
        return 'company-export-' . auth()->id() . '-' . now()->format('Y-m-d-H-i-s');
    }

    public function getJobQueue(): ?string
    {
        return 'exports';
    }

    public function getJobConnection(): ?string
    {
        return config('queue.default');
    }

    public function getJobTags(): array
    {
        return [
            'export',
            'company',
            'user:' . auth()->id(),
        ];
    }
}
