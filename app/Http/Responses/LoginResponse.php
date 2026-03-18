<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();

        // Block inactive users before they get anywhere
        if (!($user->is_active ?? true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been deactivated. Contact the administrator.']);
        }

        if ($user->hasRole('super_admin') || $user->hasRole('registrar')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->hasRole('coordinator')) {
            return redirect()->intended(route('coordinator.dashboard'));
        }

        // No role assigned yet — send to login with a message
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['email' => 'Your account has no role assigned. Contact the administrator.']);
    }
}
