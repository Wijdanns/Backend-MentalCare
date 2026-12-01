<?php

namespace App\Http\Controllers;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SsoController extends Controller
{
    public function login(Request $request)
    {
        $token = (string) $request->query('token');
        abort_if($token === '', 403);

        $userId = Cache::pull('sso:' . hash('sha256', $token));
        abort_unless($userId, 403, 'Token SSO tidak valid atau sudah kedaluwarsa.');

        $user = User::findOrFail($userId);

        $panelId = match ($user->role) {
            'admin'    => 'yes',
            'psikolog' => 'psikolog',
            default    => null,
        };
        abort_unless($panelId, 403);

        $panel = Filament::getPanel($panelId);
        abort_unless($user->canAccessPanel($panel), 403);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->to($panel->getUrl());
    }
}