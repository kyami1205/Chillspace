<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Login extends Page
{
    protected string $view = 'filament.pages.login';

    // Hide the login page from Filament navigation/menu
    protected static bool $shouldRegisterNavigation = false;
}
