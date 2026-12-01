<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;

class RedirectToFrontendLogin extends Login
{
    public function mount(): void
    {
        $this->redirect(rtrim(config('services.frontend_url'), '/') . '/keluar-panel');
    }
}