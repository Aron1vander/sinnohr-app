<?php

declare(strict_types=1);

namespace App\Filament\User\Navigation;

use Filament\Support\Icons\Heroicon;

final class UserAppLauncher
{
    private const DASHBOARD_ROUTE = 'filament.portal.pages.dashboard';

    /**
     * @return list<array{label: string, url: string, icon: string|Heroicon, color: string, accent: string}>
     */
    public static function items(): array
    {
        return once(fn (): array => [
            self::moduleItem('dashboard', self::DASHBOARD_ROUTE, Heroicon::OutlinedHome, '#2563eb', '#bfdbfe'),
            self::moduleItem('attendance', self::DASHBOARD_ROUTE, Heroicon::OutlinedClock, '#059669', '#d9f99d'),
            self::moduleItem('leave', self::DASHBOARD_ROUTE, Heroicon::OutlinedCalendarDays, '#f59e0b', '#fde68a'),
            self::moduleItem('worklog', 'filament.portal.pages.worklog', Heroicon::OutlinedClipboardDocumentList, '#8b5cf6', '#ddd6fe'),
            self::moduleItem('profile', self::DASHBOARD_ROUTE, Heroicon::OutlinedUser, '#7c3aed', '#ddd6fe'),
        ]);
    }

    /**
     * @return list<array{label: string, url: string}>
     */
    public static function contextualTabs(): array
    {
        return once(fn (): array => [
            self::tabItem('dashboard', self::DASHBOARD_ROUTE),
        ]);
    }

    public static function isActive(string $url): bool
    {
        return self::urlMatches(self::currentPath(), self::urlPath($url));
    }

    public static function isTabActive(string $url): bool
    {
        return self::urlMatches(self::currentPath(), self::urlPath($url));
    }

    public static function activeModuleLabel(): ?string
    {
        $worklogPath = self::urlPath(self::routeUrl('filament.portal.pages.worklog'));

        if (self::urlMatches(self::currentPath(), $worklogPath)) {
            return 'Timetracker project';
        }

        return null;
    }

    /**
     * @param string|Heroicon $icon
     * @return array{label: string, url: string, icon: string|Heroicon, color: string, accent: string}
     */
    private static function moduleItem(string $labelKey, string $routeName, string|Heroicon $icon, string $color, string $accent): array
    {
        return [
            'label' => __("filament.navigation.{$labelKey}"),
            'url' => self::routeUrl($routeName),
            'icon' => $icon,
            'color' => $color,
            'accent' => $accent,
        ];
    }

    /**
     * @return array{label: string, url: string}
     */
    private static function tabItem(string $labelKey, string $routeName): array
    {
        return [
            'label' => __("filament.navigation.{$labelKey}"),
            'url' => self::routeUrl($routeName),
        ];
    }

    private static function routeUrl(string $routeName): string
    {
        static $urls = [];

        return $urls[$routeName] ??= route($routeName);
    }

    private static function urlPath(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);

        return is_string($path) && $path !== '' ? $path : '/';
    }

    private static function currentPath(): string
    {
        return once(fn (): string => self::urlPath(self::currentUrl()));
    }

    private static function currentUrl(): string
    {
        return once(fn (): string => url()->current());
    }

    private static function urlMatches(string $currentPath, string $targetPath): bool
    {
        if ($currentPath === $targetPath) {
            return true;
        }

        return str_starts_with($currentPath, rtrim($targetPath, '/').'/');
    }
}
