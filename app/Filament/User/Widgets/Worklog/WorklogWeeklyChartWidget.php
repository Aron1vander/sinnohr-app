<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets\Worklog;

use Filament\Widgets\ChartWidget;

class WorklogWeeklyChartWidget extends ChartWidget
{
    protected ?string $heading = 'Aktivitas Mingguan (Jam)';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Jam Kerja',
                    'data' => [8, 7.5, 9, 8, 6, 0, 0],
                    'backgroundColor' => '#3b82f6', // Tailwind blue-500
                    'borderRadius' => 8,
                ],
            ],
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}