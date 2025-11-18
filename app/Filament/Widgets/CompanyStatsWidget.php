<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use App\Models\Post;
use App\Models\PollResponse;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CompanyStatsWidget extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        // Company statistics
        $totalCompanies = Company::count();
        $pendingCompanies = Company::where('status', 'pending')->count();
        $approvedCompanies = Company::where('status', 'approved')->count();
        $todayCompanies = Company::whereDate('created_at', today())->count();

        // User statistics
        $totalBrokers = User::whereHas('roles', function ($query) {
            $query->where('name', 'broker_user');
        })->count();

        // Poll Response statistics
        $totalPollResponses = PollResponse::count();
        $completedPollResponses = PollResponse::whereNotNull('completed_at')->count();

        // Post statistics
        $totalPosts = class_exists(Post::class) ? Post::count() : 0;
        $publishedPosts = class_exists(Post::class) ? Post::all()->count() : 0;

        return [
            Stat::make('کل شرکت‌ها', $totalCompanies)
                ->description('تعداد کل شرکت‌های ثبت شده')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->extraAttributes([
                    'class' => 'cursor-pointer',
                ]),

            Stat::make('شرکت‌های تأیید شده', $approvedCompanies)
                ->description($pendingCompanies . ' شرکت در انتظار تایید')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([3, 2, 1, 4, 2, 1, 0]),

            Stat::make('ثبت‌نام امروز', $todayCompanies)
                ->description('شرکت‌های ثبت شده امروز')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info')
                ->chart([1, 3, 2, 1, 0, 2, 1]),

            Stat::make('کارگزاران فعال', $totalBrokers)
                ->description('تعداد کارگزاران ثبت شده')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->chart([2, 4, 3, 5, 6, 4, 7]),

            Stat::make('پاسخ‌های نظرسنجی', $totalPollResponses)
                ->description($completedPollResponses . ' پاسخ تکمیل شده')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('purple')
                ->chart([5, 8, 12, 15, 10, 18, 20]),

            Stat::make('مطالب منتشر شده', $publishedPosts)
                ->description('از ' . $totalPosts . ' مطلب کل')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('indigo')
                ->chart([2, 5, 3, 8, 6, 9, 4]),
        ];
    }

    protected function getColumns(): int
    {
        return 3; // Display 3 stats per row
    }
}
