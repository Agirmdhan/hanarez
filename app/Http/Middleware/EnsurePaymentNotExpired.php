<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePaymentNotExpired
{
    public const MESSAGE = 'Batas waktu pembayaran 1x24 jam telah berakhir, akun Anda dinonaktifkan. Silakan hubungi admin.';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isPaymentExpired()) {
            $user->expireRegistration();

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => self::MESSAGE]);
        }

        return $next($request);
    }
}
