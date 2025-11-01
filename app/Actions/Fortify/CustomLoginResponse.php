<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect('/admin/dashboard');
        } elseif ($user->hasRole('penguji')) {
            return redirect('/penguji/input-nilai');
        } elseif ($user->hasRole('pengasuh')) {
            return redirect('/pengasuh/dashboard');
        }

        return redirect('/');
    }

}
    
