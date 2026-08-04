<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\PlatformOverview;
use App\Http\Middleware\EnsureUserNotDisabled;
use App\Http\Middleware\SetAppearance;
use App\Http\Middleware\SetLocale;
use App\Services\AppearanceService;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(fn () => redirect()->route('login'))
            ->brandName(fn (): string => (string) app(AppearanceService::class)->get('site_name', 'IT360AI'))
            ->brandLogo(function (): ?string {
                $path = app(AppearanceService::class)->get('logo_light');
                return $path ? Storage::disk('public')->url($path) : null;
            })
            ->darkModeBrandLogo(function (): ?string {
                $path = app(AppearanceService::class)->get('logo_dark');
                return $path ? Storage::disk('public')->url($path) : null;
            })
            ->favicon(function (): ?string {
                $path = app(AppearanceService::class)->get('favicon');
                return $path ? Storage::disk('public')->url($path) : null;
            })
            ->colors(fn (): array => ['primary' => (string) app(AppearanceService::class)->get('primary_color', '#4f46e5')])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([Dashboard::class])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([AccountWidget::class, PlatformOverview::class])
            ->renderHook(PanelsRenderHook::TOPBAR_END, fn () => view('filament.hooks.topbar-actions'))
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.hooks.login-language'))
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                SetLocale::class,
                SetAppearance::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ], isPersistent: true)
            ->authMiddleware([
                Authenticate::class,
                EnsureUserNotDisabled::class,
            ], isPersistent: true);
    }
}
