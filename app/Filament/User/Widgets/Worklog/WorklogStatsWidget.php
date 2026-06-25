<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets\Worklog;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WorklogStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Worklog', '124 Jam')
                ->description('Durasi bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 4, 6, 8, 5, 8, 10]),

            Stat::make('In Progress Timer', '1 Aktif')
                ->description('Project ERP Internal')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Submitted Timesheet', '3')
                ->description('Menunggu Approval')
                ->color('info'),

            Stat::make('Pending Approval', '5 Entries')
                ->description('Memerlukan review Anda')
                ->color('danger'),
        ];
    }
}