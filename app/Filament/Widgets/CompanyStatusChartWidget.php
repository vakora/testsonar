<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use Filament\Widgets\ChartWidget;

class CompanyStatusChartWidget extends ChartWidget
{
    protected static ?string $heading = 'وضعیت شرکت‌ها';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $statusLabels = [
            'pending' => 'در انتظار تایید',
            'approved' => 'تأیید شده',
            'review' => 'در انتظار بررسی',
            'rejected' => 'رد شده',
        ];

        $statusCounts = [];
        $colors = [
            '#f59e0b', // amber for pending
            '#10b981', // emerald for approved
            '#3b82f6', // blue for review
            '#ef4444', // red for rejected
        ];

        $labels = [];
        $data = [];
        $backgroundColors = [];

        foreach ($statusLabels as $status => $label) {
            $count = Company::where('status', $status)->count();
            if ($count > 0) {
                $labels[] = "$label ($count)";
                $data[] = $count;
                $statusCounts[$status] = $count;
            }
        }

        // Add background colors based on the number of statuses we have
        $backgroundColors = array_slice($colors, 0, count($data));

        return [
            'datasets' => [
                [
                    'label' => 'تعداد شرکت‌ها',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $backgroundColors,
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                    ],
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) {
                            return context.label + ": " + context.parsed + " شرکت";
                        }'
                    ]
                ]
            ],
            'cutout' => '60%',
        ];
    }

    public function getDescription(): ?string
    {
        $total = Company::count();
        return "مجموع $total شرکت ثبت شده در سیستم";
    }
}
