<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets\Worklog;

use App\Models\WorklogEntry;
use App\Filament\Admin\Concerns\OnlyAdminCanViewWidget;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WorklogStatsWidget extends BaseWidget
{
    use OnlyAdminCanViewWidget;

    protected function getStats(): array
    {
        $total = WorklogEntry::count();
        $pending = WorklogEntry::where('status', 'draft')->count();
        $inProgress = WorklogEntry::where('status', 'in_progress')->count();
        $approved = WorklogEntry::where('status', 'approved')->count();

        return [
            Stat::make('Total Worklog', "{$total} Entries")
                ->description('All employees')
                ->color('primary'),

            Stat::make('In Progress', "{$inProgress}")
                ->description('Currently active timers')
                ->color('warning'),

            Stat::make('Pending Approval', "{$pending}")
                ->description('Need review')
                ->color('danger'),

            Stat::make('Approved', "{$approved}")
                ->description('Confirmed worklogs')
                ->color('success'),
        ];
    }
}
