<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;

class TwoFactorController extends Controller
{
    // Enable 2FA
    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $enable($request->user());
        return back()->with('status', '2FA berhasil diaktifkan!');
    }

    // Disable 2FA
    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $disable($request->user());
        return back()->with('status', '2FA berhasil dinonaktifkan!');
    }

    // Generate Recovery Codes
    public function regenerate(Request $request, GenerateNewRecoveryCodes $generate)
    {
        $generate($request->user());
        return back()->with('status', 'Recovery codes berhasil diperbarui!');
    }
}