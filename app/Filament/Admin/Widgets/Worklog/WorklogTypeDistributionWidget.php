<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets\Worklog;

use App\Models\WorklogEntry;
use App\Filament\Admin\Concerns\OnlyAdminCanViewWidget;
use Filament\Widgets\ChartWidget;

class WorklogTypeDistributionWidget extends ChartWidget
{
    use OnlyAdminCanViewWidget;

    protected ?string $heading = 'Worklog Type Distribution';

    protected function getData(): array
    {
        $grouped = WorklogEntry::query()
            ->selectRaw('activity_type, COUNT(*) as total')
            ->groupBy('activity_type')
            ->get()
            ->mapWithKeys(fn ($row) => [str($row->activity_type)->headline() => $row->total])
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Entries',
                    'data' => array_values($grouped),
                    'backgroundColor' => ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#0ea5e9'],
                    'borderRadius' => 16,
                ],
            ],
            'labels' => array_keys($grouped),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
