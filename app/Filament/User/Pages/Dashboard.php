<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use App\Filament\Admin\Widgets\AttendanceWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|null|\BackedEnum $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = -10;

    protected static ?string $title = null;

    public static function getNavigationLabel(): string
    {
        return __('filament.dashboard.navigation');
    }

    public function getTitle(): string|Htmlable
    {
        return __('filament.dashboard.title');
    }

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
        ];
    }

    public function getWidgets(): array
    {
        return [
            AttendanceWidget::class,
        ];
    }
}
