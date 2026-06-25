<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets\Worklog;

use Filament\Widgets\ChartWidget;

class WorklogTypeDistributionWidget extends ChartWidget
{
    protected ?string $heading = 'Distribusi Aktivitas';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Distribusi',
                    'data' => [45, 15, 10, 5, 20, 5],
                    'backgroundColor' => [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#64748b'
                    ],
                ],
            ],
            'labels' => ['Project', 'Support', 'Learning', 'Assessment', 'Enhancement', 'Internal/Admin'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}