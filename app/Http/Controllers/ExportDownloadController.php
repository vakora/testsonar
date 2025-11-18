<?php

namespace App\Http\Controllers;

use Filament\Actions\Exports\Models\Export;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportDownloadController extends Controller
{
    public function download(Export $export): StreamedResponse|Response
    {
        // Check if user has permission to download this export
        if ($export->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'شما مجاز به دانلود این فایل نیستید.');
        }

        // Check if export is completed
        if (!$export->completed_at) {
            abort(404, 'خروجی هنوز تکمیل نشده است.');
        }

        // Get the file path
        $filePath = $export->file_name;
        $disk = $export->file_disk ?? 'public';

        // Check if file exists
        if (!Storage::disk($disk)->exists($filePath)) {
            abort(404, 'فایل خروجی یافت نشد.');
        }

        // Generate a user-friendly filename
        $timestamp = $export->created_at->format('Y-m-d_H-i');
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $downloadName = "companies_export_{$timestamp}.{$extension}";

        // Log download activity
        \Illuminate\Support\Facades\Log::info('Export file downloaded', [
            'export_id' => $export->id,
            'user_id' => auth()->id(),
            'file_path' => $filePath,
            'download_name' => $downloadName
        ]);

        // Stream the file download
        return Storage::disk($disk)->download($filePath, $downloadName);
    }
}
