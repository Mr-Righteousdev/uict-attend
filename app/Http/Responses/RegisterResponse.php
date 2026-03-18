<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = Auth::user();

        if ($user->hasRole('super_admin') || $user->hasRole('registrar')) {
            return redirect(route('admin.dashboard'));
        }

        if ($user->hasRole('coordinator')) {
            return redirect(route('coordinator.dashboard'));
        }

        return redirect('/');
    }
}
