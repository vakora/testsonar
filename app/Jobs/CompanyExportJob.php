<?php

namespace App\Jobs;

use Filament\Actions\Exports\Jobs\ExportJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ExportFailedNotification;

class CompanyExportJob extends ExportJob
{
    public function handle(): void
    {
        try {
            Log::info('CompanyExportJob: Starting export job', [
                'export_id' => $this->export->id,
                'job_id' => $this->job->getJobId(),
                'attempt' => $this->attempts()
            ]);

            parent::handle();

            Log::info('CompanyExportJob: Export job completed successfully', [
                'export_id' => $this->export->id,
                'job_id' => $this->job->getJobId()
            ]);
        } catch (\Throwable $e) {
            Log::error('CompanyExportJob: Export job failed', [
                'export_id' => $this->export->id,
                'job_id' => $this->job->getJobId(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'attempt' => $this->attempts()
            ]);

            // Send failure notification
            $this->sendFailureNotification($e);

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('CompanyExportJob: Export job permanently failed', [
            'export_id' => $this->export->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        $this->sendFailureNotification($exception);

        parent::failed($exception);
    }

    private function sendFailureNotification(\Throwable $exception): void
    {
        try {
            $user = $this->export->user;
            if ($user) {
                $user->notify(new ExportFailedNotification($this->export, $exception));
                Log::info('CompanyExportJob: Failure notification sent', [
                    'export_id' => $this->export->id,
                    'user_id' => $user->id
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('CompanyExportJob: Failed to send failure notification', [
                'export_id' => $this->export->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
