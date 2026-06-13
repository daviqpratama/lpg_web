<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Pangkalan; // Pastikan Model Pangkalan di-import di sini

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // 1. Cek jika user adalah Pangkalan
        if ($user->role === 'pangkalan') {
            
            // Ambil data pangkalan berdasarkan nama pemilik (users.name)
            $pangkalan = Pangkalan::where('pemilik', $user->name)->first();

            // Proteksi: Jika data pangkalan ditemukan DAN statusnya adalah 'Tidak Aktif'
            if ($pangkalan && $pangkalan->status === 'Tidak Aktif') {
                
                // Gagalkan proses login, paksa logout, dan bersihkan session
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Kembalikan ke halaman login dengan pesan error status blokir
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun pangkalan Anda telah dinonaktifkan oleh Agen.',
                ]);
            }

            // Jika status Aktif, lolos dan lanjut ke halaman transaksi
            return redirect()->route('transaksi');
        } 
        
        // 2. Cek jika user adalah Agen (Agen langsung lolos)
        if ($user->role === 'agen') {
            return redirect()->route('agen.mst_data_lpg');
        }

        // Jika bukan pangkalan ataupun agen: Logout dan tendang kembali
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'Akun Anda tidak memiliki akses ke sistem ini.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}