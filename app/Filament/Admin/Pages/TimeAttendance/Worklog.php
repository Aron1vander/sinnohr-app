<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages\TimeAttendance;

use App\Filament\Admin\Navigation\AdminNavigation;
use App\Filament\Admin\Pages\BaseAdminPage;
use App\Filament\Admin\Widgets\Worklog\RecentWorklogTableWidget;
use App\Filament\Admin\Widgets\Worklog\WorklogStatsWidget;
use App\Filament\Admin\Widgets\Worklog\WorklogTypeDistributionWidget;
use App\Filament\Admin\Widgets\Worklog\WorklogWeeklyChartWidget;
use Filament\Support\Icons\Heroicon;

class Worklog extends BaseAdminPage
{
    protected static ?string $slug = 'worklog';

    protected static ?string $title = 'Worklog';

    protected static ?string $navigationLabel = 'Worklog';

    protected static string|null|\BackedEnum $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = AdminNavigation::GROUP_TIME_ATTENDANCE;

    protected static ?int $navigationSort = 30;

    public function getTitle(): string
    {
        return 'Worklog';
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return [
            'md' => 2,
            'xl' => 3,
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            WorklogStatsWidget::class,
            WorklogWeeklyChartWidget::class,
            WorklogTypeDistributionWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            RecentWorklogTableWidget::class,
        ];
    }
}
