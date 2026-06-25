<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets\Worklog;

use App\Models\WorklogEntry;
use App\Filament\Admin\Concerns\OnlyAdminCanViewWidget;
use Filament\Widgets\ChartWidget;

class WorklogWeeklyChartWidget extends ChartWidget
{
    use OnlyAdminCanViewWidget;

    protected ?string $heading = 'Weekly Worklog Trend';

    protected function getData(): array
    {
        $last7 = WorklogEntry::query()
            ->where('work_date', '>=', now()->subDays(6)->toDateString())
            ->orderBy('work_date')
            ->get()
            ->groupBy(fn ($entry) => $entry->work_date->format('D'))
            ->map(fn ($entries) => $entries->sum('duration_minutes'))
            ->toArray();

        $labels = collect(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']);
        $data = $labels->map(fn ($label) => $last7[$label] ?? 0)->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Minutes',
                    'data' => $data,
                    'backgroundColor' => '#3b82f6',
                    'borderRadius' => 12,
                ],
            ],
            'labels' => $labels->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
