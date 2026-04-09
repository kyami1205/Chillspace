<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\FilamentAdminAuthenticate;
use App\Filament\Pages\Dashboard;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('ChillSpace Admin')
            ->darkMode(true)
            ->colors([
                'primary' => '#6f42c1',
            ])
            ->collapsibleNavigationGroups(true)
            ->databaseNotifications()
            ->navigationItems([
                \Filament\Navigation\NavigationItem::make('Logout')
                    ->url(fn () => route('admin.logout.link'))
                    ->icon('heroicon-o-arrow-left-on-rectangle')
                    ->group('Pengaturan')
                    ->sort(100)
                    ->isActiveWhen(fn () => false),
            ])
            ->resources([
                // \App\Filament\Resources\Admins\AdminResource::class,
                \App\Filament\Resources\Propertis\PropertiResource::class,
                \App\Filament\Resources\Reservasis\ReservasiResource::class,
                \App\Filament\Resources\Pembayarans\PembayaranResource::class,
                \App\Filament\Resources\UserResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->renderHook(
                'panels::content.start',
                fn () => view('components.dark-mode-toggle'),
            )
            ->authMiddleware([
                FilamentAdminAuthenticate::class,
            ]);
    }
}
