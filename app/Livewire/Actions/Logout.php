<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout
{
    /**
     * Log the current user out of the application.
     */
    public function __invoke(): void
    {
                // Pastikan keluar dari semua guard yang digunakan aplikasi
    Auth::guard('web')->logout();
        if (auth('siswa')->check()) {   // siswa (jika ada sesi paralel di browser yang sama)
            Auth::guard('siswa')->logout();
        }
 
         Session::invalidate();
         Session::regenerateToken();
    }
}
