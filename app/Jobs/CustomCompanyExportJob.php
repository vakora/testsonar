<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use Filament\Actions\Exports\Models\Export;
use App\Models\User;
use Filament\Notifications\Notification;

class CustomCompanyExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600; // 10 minutes timeout
    public $tries = 1;

    public int $exportId;
    public int $userId;
    public string $sqlQuery;
    public array $bindings;
    public string $fileName;
    public array $selectedColumns;
    public string $format;

    /**
     * Create a new job instance.
     */
    public function __construct(
        int $exportId,
        int $userId,
        string $sqlQuery,
        array $bindings,
        string $fileName,
        array $selectedColumns = [],
        string $format = 'xlsx'
    ) {
        $this->exportId = $exportId;
        $this->userId = $userId;
        $this->sqlQuery = $sqlQuery;
        $this->bindings = $bindings;
        $this->fileName = $fileName;
        $this->selectedColumns = $selectedColumns;
        $this->format = $format;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Starting CustomCompanyExportJob', [
            'export_id' => $this->exportId,
            'user_id' => $this->userId,
            'file_name' => $this->fileName,
            'format' => $this->format,
            'columns' => $this->selectedColumns,
            'sql_query' => $this->sqlQuery,
            'bindings' => $this->bindings
        ]);

        $export = null;
        $companies = null;
        $filePath = null;

        try {
            // Find export record
            $export = Export::find($this->exportId);
            if (!$export) {
                throw new \Exception('Export record not found: ' . $this->exportId);
            }

            Log::info('Export record found', ['export_id' => $this->exportId]);

            // Get companies using query builder
            Log::info('Executing query to get companies', [
                'sql' => $this->sqlQuery,
                'bindings' => $this->bindings,
                'columns' => $this->selectedColumns
            ]);

            $companies = DB::table('companies')
                ->select($this->selectedColumns)
                ->whereRaw("id IN (SELECT id FROM ({$this->sqlQuery}) as subquery)", $this->bindings)
                ->get();

            Log::info('Retrieved companies for export', [
                'count' => $companies->count(),
                'export_id' => $this->exportId
            ]);

            if ($companies->isEmpty()) {
                Log::warning('No companies found for export', [
                    'export_id' => $this->exportId,
                    'sql_query' => $this->sqlQuery,
                    'bindings' => $this->bindings
                ]);
            }

            // Create file path
            $publicPath = 'exports/companies/' . $this->fileName;
            $fullPath = storage_path('app/public/' . $publicPath);

            Log::info('Creating file', [
                'public_path' => $publicPath,
                'full_path' => $fullPath,
                'format' => $this->format
            ]);

            // Create directory if it doesn't exist
            $directory = dirname($fullPath);
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
                Log::info('Created directory', ['directory' => $directory]);
            }

            // Create the file
            if ($this->format === 'csv') {
                $this->createCsvFile($companies, $fullPath);
            } else {
                $this->createExcelFile($companies, $fullPath);
            }

            // Verify file was created
            if (!file_exists($fullPath)) {
                throw new \Exception('File was not created successfully: ' . $fullPath);
            }

            $fileSize = filesize($fullPath);
            Log::info('File created successfully', [
                'file_path' => $fullPath,
                'file_size' => $fileSize,
                'format' => $this->format
            ]);

            // Update export record
            $export->update([
                'completed_at' => now(),
                'processed_rows' => $companies->count(),
                'successful_rows' => $companies->count(),
                'file_name' => $publicPath,
                'file_disk' => 'public'
            ]);

            Log::info('Export record updated', [
                'export_id' => $this->exportId,
                'processed_rows' => $companies->count(),
                'file_name' => $publicPath
            ]);

            // Send notification - with extensive logging
            Log::info('About to send completion notification', [
                'export_id' => $this->exportId,
                'user_id' => $this->userId,
                'total_rows' => $companies->count()
            ]);

            $this->sendCompletionNotification($export, $companies->count(), $publicPath);

            Log::info('Export completed successfully', [
                'export_id' => $this->exportId,
                'file' => $this->fileName,
                'rows' => $companies->count(),
                'file_size' => $fileSize
            ]);
        } catch (\Exception $e) {
            Log::error('Export failed with exception', [
                'export_id' => $this->exportId,
                'user_id' => $this->userId,
                'file_name' => $this->fileName,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Update export record with failure
            if ($export) {
                try {
                    $export->update([
                        'completed_at' => now(),
                        'processed_rows' => $companies ? $companies->count() : 0,
                        'successful_rows' => 0,
                    ]);
                    Log::info('Export record updated with failure status');
                } catch (\Exception $updateException) {
                    Log::error('Failed to update export record', [
                        'export_id' => $this->exportId,
                        'update_error' => $updateException->getMessage()
                    ]);
                }
            }

            // Send failure notification
            try {
                $this->sendFailureNotification($e->getMessage());
                Log::info('Failure notification sent');
            } catch (\Exception $notificationException) {
                Log::error('Failed to send failure notification', [
                    'notification_error' => $notificationException->getMessage()
                ]);
            }

            throw $e;
        }
    }

    /**
     * Send completion notification to user
     */
    private function sendCompletionNotification(Export $export, int $totalRows, string $filePath): void
    {
        dump('sendCompletionNotification');
        Log::info('sendCompletionNotification method called', [
            'export_id' => $export->id,
            'user_id' => $this->userId,
            'total_rows' => $totalRows,
            'file_path' => $filePath
        ]);

        try {
            // Find user
            $user = User::find($this->userId);
            if (!$user) {
                Log::error('User not found for notification', [
                    'user_id' => $this->userId,
                    'export_id' => $export->id
                ]);
                return;
            }

            Log::info('User found for notification', [
                'user_id' => $user->id,
                'user_name' => $user->name ?? 'N/A'
            ]);

            // Create download URL
            $downloadUrl = route('download.export', ['export' => $export->id]);
            Log::info('Download URL created', ['url' => $downloadUrl]);

            // Create notification data manually (simpler approach)
            $notificationData = [
                'title' => 'خروجی شرکت‌ها آماده است',
                'body' => 'خروجی ' . number_format($totalRows) . ' شرکت با موفقیت تکمیل شد.',
                'icon' => 'heroicon-o-check-circle',
                'iconColor' => 'success',
                'color' => 'success',
                'duration' => 'persistent',
                'actions' => [
                    [
                        'name' => 'download',
                        'label' => 'دانلود فایل',
                        'color' => 'success',
                        'icon' => 'heroicon-o-arrow-down-tray',
                        'url' => $downloadUrl,
                        'openUrlInNewTab' => true,
                        'markAsRead' => true
                    ]
                ]
            ];

            Log::info('Notification data prepared', [
                'notification_data' => $notificationData
            ]);

            // Insert notification directly into database
            $notificationId = \Illuminate\Support\Str::uuid();
            $inserted = $user->notifications()->create([
                'id' => $notificationId,
                'type' => 'App\\Notifications\\CompanyExportCompletedNotification',
                'data' => $notificationData,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('Notification inserted into database', [
                'notification_id' => $notificationId,
                'user_id' => $this->userId,
                'export_id' => $this->exportId,
                'inserted' => $inserted ? 'success' : 'failed'
            ]);

            // Alternative: Try to send using Filament notification as well
            try {
                Notification::make()
                    ->title('خروجی شرکت‌ها آماده است')
                    ->body('خروجی ' . number_format($totalRows) . ' شرکت با موفقیت تکمیل شد.')
                    ->icon('heroicon-o-check-circle')
                    ->iconColor('success')
                    ->success()
                    ->persistent()
                    ->actions([
                        \Filament\Notifications\Actions\Action::make('download')
                            ->label('دانلود فایل')
                            ->button()
                            ->color('success')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->url($downloadUrl)
                            ->openUrlInNewTab()
                            ->markAsRead(),
                    ])
                    ->sendToDatabase($user);

                Log::info('Filament notification sent successfully');
            } catch (\Exception $filamentException) {
                Log::warning('Filament notification failed, but database notification was inserted', [
                    'filament_error' => $filamentException->getMessage()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error in sendCompletionNotification', [
                'export_id' => $export->id,
                'user_id' => $this->userId,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }

        Log::info('Completion notification process finished', [
            'user_id' => $this->userId,
            'export_id' => $this->exportId
        ]);
    }

    /**
     * Send failure notification to user
     */
    private function sendFailureNotification(string $errorMessage): void
    {
        Log::info('sendFailureNotification method called', [
            'user_id' => $this->userId,
            'error_message' => $errorMessage
        ]);

        try {
            $user = User::find($this->userId);
            if (!$user) {
                Log::error('User not found for failure notification', ['user_id' => $this->userId]);
                return;
            }

            // Create notification data
            $notificationData = [
                'title' => 'خطا در خروجی گیری',
                'body' => 'متأسفانه خروجی شرکت‌ها با خطا مواجه شد. لطفاً دوباره تلاش کنید.',
                'icon' => 'heroicon-o-x-circle',
                'iconColor' => 'danger',
                'color' => 'danger',
                'duration' => 'persistent',
                'actions' => [
                    [
                        'name' => 'try_again',
                        'label' => 'تلاش مجدد',
                        'color' => 'primary',
                        'url' => route('filament.admin.resources.companies.index'),
                        'markAsRead' => true
                    ]
                ]
            ];

            // Insert into database
            $user->notifications()->create([
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\\Notifications\\CompanyExportFailedNotification',
                'data' => $notificationData,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('Failure notification sent', [
                'user_id' => $this->userId,
                'error' => $errorMessage
            ]);
        } catch (\Exception $e) {
            Log::error('Error sending failure notification', [
                'user_id' => $this->userId,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create Excel file
     */
    private function createExcelFile($companies, string $filePath): void
    {
        Log::info('Creating Excel file', [
            'file_path' => $filePath,
            'companies_count' => $companies->count()
        ]);

        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set headers based on selected columns
            $headers = $this->getColumnHeaders();

            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }

            // Style headers
            $lastColumn = chr(ord('A') + count($headers) - 1);
            $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setBold(true);
            $sheet->getStyle("A1:{$lastColumn}1")->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFE2E8F0');

            // Add data rows
            $row = 2;
            foreach ($companies as $company) {
                $col = 'A';
                foreach ($this->selectedColumns as $column) {
                    $value = $this->getColumnValue($company, $column);
                    $sheet->setCellValue($col . $row, $value);
                    $col++;
                }
                $row++;
            }

            // Auto-resize columns
            foreach (range('A', $lastColumn) as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Add borders
            if ($row > 2) {
                $sheet->getStyle("A1:{$lastColumn}" . ($row - 1))
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            }

            // Save file
            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);

            Log::info('Excel file created successfully', ['file_path' => $filePath]);
        } catch (\Exception $e) {
            Log::error('Error creating Excel file', [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Create CSV file
     */
    private function createCsvFile($companies, string $filePath): void
    {
        Log::info('Creating CSV file', [
            'file_path' => $filePath,
            'companies_count' => $companies->count()
        ]);

        try {
            $file = fopen($filePath, 'w');
            if (!$file) {
                throw new \Exception('Could not open file for writing: ' . $filePath);
            }

            // Add BOM for UTF-8 encoding (helps with Persian characters in Excel)
            fwrite($file, "\xEF\xBB\xBF");

            // Headers
            $headers = $this->getColumnHeaders();
            fputcsv($file, $headers);

            // Data
            foreach ($companies as $company) {
                $row = [];
                foreach ($this->selectedColumns as $column) {
                    $row[] = $this->getColumnValue($company, $column);
                }
                fputcsv($file, $row);
            }

            fclose($file);

            Log::info('CSV file created successfully', ['file_path' => $filePath]);
        } catch (\Exception $e) {
            Log::error('Error creating CSV file', [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get column headers in Persian
     */
    private function getColumnHeaders(): array
    {
        $columnLabels = [
            'id' => 'شناسه',
            'company_name' => 'نام شرکت',
            'slug' => 'نام مستعار',
            'ceo_name' => 'نام مدیرعامل',
            'ceo_tel' => 'تلفن مدیرعامل',
            'ceo_fax' => 'فکس مدیرعامل',
            'email' => 'ایمیل',
            'mobile' => 'موبایل',
            'phone' => 'تلفن',
            'fax' => 'فکس',
            'website' => 'وب‌سایت',
            'address' => 'آدرس',
            'postal_code' => 'کد پستی',
            'status' => 'وضعیت',
            'founded_year' => 'سال تأسیس',
            'employee_count' => 'تعداد کارکنان',
            'export_value' => 'ارزش صادرات',
            'export_volume' => 'حجم صادرات',
            'licensing_authority' => 'مرجع صدور مجوز',
            'price_changes_1402_rate' => 'نرخ تغییرات قیمت ۱۴۰۲',
            'refer_type' => 'نوع ارجاع',
            'distribution_type' => 'نوع توزیع',
            'conference_id' => 'شناسه همایش',
            'supervisor_id' => 'شناسه ناظر',
            'state_id' => 'شناسه استان',
            'created_at' => 'تاریخ ایجاد',
            'updated_at' => 'تاریخ بروزرسانی',
        ];

        $headers = [];
        foreach ($this->selectedColumns as $column) {
            $headers[] = $columnLabels[$column] ?? $column;
        }

        return $headers;
    }

    /**
     * Get formatted value for a column
     */
    private function getColumnValue($company, string $column): string
    {
        $value = $company->$column ?? '';

        // Format specific columns
        switch ($column) {
            case 'created_at':
            case 'updated_at':
                return $value ? date('Y/m/d H:i', strtotime($value)) : '';

            case 'status':
                return $this->translateStatus($value);

            case 'founded_year':
                return $value ? (string)$value : '';

            case 'employee_count':
            case 'export_value':
            case 'export_volume':
                return $value ? number_format($value) : '';

            case 'price_changes_1402_rate':
                return $value ? number_format($value, 2) . '%' : '';

            default:
                return (string)$value;
        }
    }

    /**
     * Translate status values to Persian
     */
    private function translateStatus(?string $status): string
    {
        if (empty($status)) {
            return '';
        }

        $statusTranslations = [
            'active' => 'فعال',
            'inactive' => 'غیرفعال',
            'pending' => 'در انتظار',
            'approved' => 'تأیید شده',
            'rejected' => 'رد شده',
            'draft' => 'پیش‌نویس',
            'under_review' => 'در حال بررسی',
            'suspended' => 'تعلیق شده',
        ];

        return $statusTranslations[$status] ?? $status;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('CustomCompanyExportJob failed in failed() method', [
            'export_id' => $this->exportId,
            'user_id' => $this->userId,
            'file_name' => $this->fileName,
            'error' => $exception->getMessage()
        ]);

        $export = Export::find($this->exportId);
        if ($export) {
            $export->update([
                'completed_at' => now(),
                'processed_rows' => 0,
                'successful_rows' => 0,
            ]);
        }

        // Send failure notification
        try {
            $this->sendFailureNotification($exception->getMessage());
        } catch (\Exception $e) {
            Log::error('Failed to send notification in failed() method', [
                'error' => $e->getMessage()
            ]);
        }
    }
}
