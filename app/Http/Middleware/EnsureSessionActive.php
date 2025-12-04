<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan cart session always exists
        // Pastikan cart session selalu ada untuk halaman pelanggan saja
        // Jangan ganggu rute admin/kelas lain (admin, kasir)
        if (! $request->is('admin*') && ! $request->is('kasir*')) {
            if (Session::get('cart') === null) {
                Session::put('cart', []);
            }

            // Pastikan table_id exists (redirect ke meja 1 jika tidak)
            // Hanya lakukan redirect ketika pengguna mencoba mengakses checkout/cart tanpa table_id.
            // Jangan redirect ketika pengguna membuka halaman /meja/{no} karena controller akan
            // menginisialisasi session tersebut.
            if ($request->is('checkout') || $request->is('cart/*')) {
                if (! Session::has('table_id')) {
                    // log kejadian untuk debugging
                    Log::warning('Session missing table_id - redirecting to /meja/1', [
                        'path' => $request->path(),
                        'ip' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);

                    if ($request->expectsJson()) {
                        return response()->json([
                            'error' => 'Session expired. Silakan reload halaman.',
                            'redirect' => '/meja/1'
                        ], 419);
                    }
                    return redirect()->route('customer.menu', ['no' => 1]);
                }
            }
        }

        return $next($request);
    }
}
