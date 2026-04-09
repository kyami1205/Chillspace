<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Actions\Action;
use Filament\Facades\Filament as FilamentFacade;
use App\Filament\Widgets\StatsOverview;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    public function getActions(): array
    {
        return [
            // Logout moved to sidebar
        ];
    }

    public function logout()
    {
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        $loginUrl = FilamentFacade::getCurrentOrDefaultPanel()->getLoginUrl();

        return redirect($loginUrl ?? '/');
    }

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
        ];
    }
}
