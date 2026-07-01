<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\CustomLogin;
<<<<<<< HEAD
=======
use App\Filament\User\Pages\Dashboard as UserDashboard;
>>>>>>> main
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
<<<<<<< HEAD
use Filament\Pages\Dashboard;
=======
>>>>>>> main
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
<<<<<<< HEAD
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
=======
>>>>>>> main
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
<<<<<<< HEAD
=======
use Illuminate\Support\HtmlString;
use Illuminate\Contracts\View\View;
>>>>>>> main
use Illuminate\View\Middleware\ShareErrorsFromSession;

class CustomerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('portal')
            ->path('portal')
            ->authGuard('web')
            ->homeUrl(fn (): string => route('filament.portal.pages.dashboard'))
            ->login(CustomLogin::class)
            ->brandLogo(asset('images/logo-landscape.webp'))
            ->brandLogoHeight('2rem')
<<<<<<< HEAD
=======
            ->viteTheme('resources/css/filament/admin/theme.css')
>>>>>>> main
            ->colors([
                'primary' => Color::Blue,
            ])
            ->topNavigation()
            ->maxContentWidth(Width::Full)
<<<<<<< HEAD
            ->unsavedChangesAlerts()
            ->darkMode(false)
            ->renderHook(
=======
            ->databaseNotifications()
            ->unsavedChangesAlerts()
            ->darkMode(false)
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString(
                    <<<'HTML'
<style>
.fi-no-notification-read-ctn .fi-no-notification-title {
    text-decoration: line-through !important;
    color: #9ca3af !important;
}
</style>
HTML
                ),
            )
            ->renderHook(
>>>>>>> main
                PanelsRenderHook::TOPBAR_BEFORE,
                fn (): View => view('filament.admin.components.brand-bar'),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_BEFORE,
<<<<<<< HEAD
                fn (): View => view('filament.user.components.app-launcher'),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn (): View => view('filament.user.components.module-tabs'),
=======
                fn (): View => view('filament.admin.components.app-launcher'),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn (): View => view('filament.admin.components.module-tabs'),
>>>>>>> main
            )
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString(
                    '<link rel="stylesheet" href="'.asset('css/filament/admin-layout.css').'" />'
                ),
            )
<<<<<<< HEAD
            ->discoverResources(in: app_path('Filament/User/Resources'), for: 'App\\Filament\\User\\Resources')
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\\Filament\\User\\Pages')
            ->pages([
                Dashboard::class,
            ])
=======
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(
                    <<<'HTML'
<script>
document.addEventListener('click', function(e) {
    const title = e.target.closest('.fi-no-notification-title');
    if (!title) return;
    const ctn = title.closest('.fi-no-notification-read-ctn');
    if (ctn) return;
    const el = title.closest('[x-data]');
    if (el && window.Alpine) {
        window.Alpine.$data(el)?.markAsRead?.();
    }
});
</script>
HTML
                ),
            )
            ->discoverResources(in: app_path('Filament/User/Resources'), for: 'App\\Filament\\User\\Resources')
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\\Filament\\User\\Pages')
            ->pages([
                UserDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
>>>>>>> main
            ->discoverWidgets(in: app_path('Filament/User/Widgets'), for: 'App\\Filament\\User\\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
