<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use Filament\Pages\Page;
use App\Filament\User\Widgets\Worklog\WorklogHeaderWidget;
use App\Filament\User\Widgets\Worklog\RecentWorklogTableWidget;

class MyWorklog extends Page
{
    /**
     * PERBAIKAN UTAMA: Hapus kata 'static' di sini agar serasi dengan 
     * Blueprint Filament\Pages\Page bawaan vendor.
     */
    protected string $view = 'filament.user.pages.my-worklog';

    // State kontrol perpindahan tab internal halaman (non-static)
    public string $activeTab = 'time';

    /**
     * Method Navigasi bawaan Filament wajib 'static'
     */
    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-clock';
    }

    /**
     * Method Navigasi bawaan Filament wajib 'static'
     */
    public static function getNavigationLabel(): string
    {
        return 'Worklog';
    }

    public function mount(): void
    {
        $this->activeTab = request()->query('tab', 'time');
    }

    public function selectTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function getHeaderWidgets(): array
    {
        // Hanya tampilkan bar tracker inline jika berada di tab 'time'
        return $this->activeTab === 'time' ? [WorklogHeaderWidget::class] : [];
    }

    public function getFooterWidgets(): array
    {
        // Hanya tampilkan tabel log riwayat jika berada di tab 'time'
        return $this->activeTab === 'time' ? [RecentWorklogTableWidget::class] : [];
    }
}   