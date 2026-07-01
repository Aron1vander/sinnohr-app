<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

<<<<<<< HEAD
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends Page
{
    protected static ?string $slug = 'dashboard';

    protected static ?string $navigationLabel = null;
=======
use App\Filament\Admin\Widgets\AttendanceWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static string|null|\BackedEnum $navigationIcon = Heroicon::OutlinedHome;
>>>>>>> main

    protected static ?int $navigationSort = -10;

    protected static ?string $title = null;

<<<<<<< HEAD
    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.user.pages.dashboard';

    public function getTitle(): string | Htmlable
    {
        return __('filament.dashboard.title');
    }

    public function getBreadcrumb(): string | Htmlable
=======
    public static function getNavigationLabel(): string
>>>>>>> main
    {
        return __('filament.dashboard.navigation');
    }

<<<<<<< HEAD
    public function getSidebarItems(): array
    {
        return [
            [
                'label' => __('filament.dashboard.navigation'),
                'url' => route('filament.portal.pages.dashboard'),
                'icon' => Heroicon::OutlinedHome,
                'active' => true,
            ],
            [
                'label' => __('filament.attendance.navigation'),
                'url' => route('filament.portal.pages.dashboard'),
                'icon' => Heroicon::OutlinedClock,
                'active' => false,
            ],
            [
                'label' => __('filament.navigation.leave'),
                'url' => route('filament.portal.pages.dashboard'),
                'icon' => Heroicon::OutlinedCalendarDays,
                'active' => false,
            ],
            [
                'label' => __('filament.navigation.employee'),
                'url' => route('filament.portal.pages.dashboard'),
                'icon' => Heroicon::OutlinedUser,
                'active' => false,
            ],
        ];
    }

    public function getStats(): array
    {
        return [
            [
                'title' => __('filament.attendance.check_in_today'),
                'value' => '5',
                'description' => __('filament.attendance.check_in'),
            ],
            [
                'title' => __('filament.attendance.on_leaves_today') ?? 'On leave today',
                'value' => '2',
                'description' => __('filament.dashboard.widgets.trends.departments'),
            ],
            [
                'title' => __('filament.attendance.pending_leaves') ?? 'Pending requests',
                'value' => '1',
                'description' => __('filament.attendance.check_out'),
            ],
            [
                'title' => __('filament.dashboard.widgets.projects.label'),
                'value' => '3',
                'description' => __('filament.dashboard.widgets.pending_projects'),
            ],
        ];
    }

    public function getViewData(): array
    {
        return [
            'sidebarItems' => $this->getSidebarItems(),
            'stats' => $this->getStats(),
=======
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
>>>>>>> main
        ];
    }
}
