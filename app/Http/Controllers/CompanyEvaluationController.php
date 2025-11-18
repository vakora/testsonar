<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyEvaluationResponse;
use App\Models\ProductGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompanyEvaluationController extends Controller
{

    public function download(CompanyEvaluationResponse $response)
    {
        // Check if user has permission to download
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->isAdmin()) {
            abort(403, 'شما مجاز به دانلود این فایل نیستید.');
        }

        if (!$response->file_path || !Storage::disk('public')->exists($response->file_path)) {
            abort(404, 'فایل یافت نشد.');
        }

        return Storage::disk('public')->download($response->file_path, $response->file_name);
    }
}
