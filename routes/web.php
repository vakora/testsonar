<?php

use App\Http\Controllers\Auth\MyGovSSOController;
use App\Http\Controllers\CompanyEvaluationController;
use App\Jobs\CustomCompanyExportJob;
use App\Livewire\Front\Page\ContactPage;
use App\Livewire\Front\Page\Home;
use App\Livewire\Front\Page\ListPosts;
use App\Livewire\Front\Page\SearchPosts;
use App\Livewire\Front\Page\ShowCompanies;
use App\Livewire\Front\Page\ShowCompany;
use App\Livewire\Front\Page\ShowPage;
use App\Livewire\Front\Page\ShowPost;
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Route::get('/cmdt', function () {
    // Capture output
    Artisan::call('route:list');
    $output = Artisan::output();

    // Optional: make it HTML-friendly
    return "<pre>$output</pre>";
});

Route::get('/', Home::class)->name('home');
Route::get('/page/{slug}', ShowPage::class)->name('page.show');


// Fix for companies routes
Route::get('/companies', ShowCompanies::class)->name('companies.index');
Route::get('/companies/{slug}', ShowCompanies::class)->name('companies.by.category');
Route::get('/company/{slug}', ShowCompany::class)->name('company.show');



// Blog routes
Route::get('/blog', ListPosts::class)->name('blog.index');
Route::get('/blog/category/{categorySlug}', ListPosts::class)->name('blog.category');
Route::get('/p/{slug}', ShowPost::class)->name('blog.show');
Route::get('/search', SearchPosts::class)->name('blog.search');
Route::get('/contact', ContactPage::class)->name('contact');

//Route For SSO Loginn
Route::get('/auth/mygovsso/redirect', [MyGovSSOController::class, 'redirect'])
    ->name('auth.mygovsso.redirect');

Route::get('/auth/mygovsso/callback', [MyGovSSOController::class, 'callback'])
    ->name('auth.mygovsso.callback');

Route::get('/admin/user-role-check', function () {
    $user = auth()->user();
    return response()->json([
        'isBroker' => $user ? $user->isBrokerUser() : false,
        'isAdmin' => $user ? $user->isAdmin() : false,
        'isSuperAdmin' => $user ? $user->isSuperAdmin() : false,
    ]);
})->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::get('/company-evaluations/download/{response}', [CompanyEvaluationController::class, 'download'])
        ->name('company-evaluations.download');
});


use App\Http\Controllers\ExportDownloadController;
// Export download routes
Route::middleware(['auth'])->group(function () {
    // Download export file
    Route::get('/download/export/{export}', [ExportDownloadController::class, 'download'])
        ->name('download.export');
});
