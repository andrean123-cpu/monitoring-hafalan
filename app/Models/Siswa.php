<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Siswa extends Authenticatable
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'kelas',
        'nis',
        'password',
        'email',
    ];

    // Canonical relationship names used across the app:
    // - hafalans(): hasMany HafalanQuran (keyed by 'nama' currently)
    // - pelanggarans(): hasMany Pelanggaran (keyed by 'nama_santri' currently)

    // Auto-hash saat set password:
    public function setPasswordAttribute($value)
    {
        if (filled($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    // Hafalan Quran siswa: kunci ke 'nama' sementara. Jika DB memiliki 'nis' di hafalan_quran,
    // ganti relasi ke hasMany(HafalanQuran::class, 'nis', 'nis') untuk konsistensi.
    public function hafalans()
    {
        return $this->hasMany(\App\Models\HafalanQuran::class, 'nama', 'nama');
    }

    // Pelanggaran siswa: relasi ke kolom 'nama_santri' di tabel pelanggarans.
    // Jika migrasi menambahkan 'siswa_id' atau 'nis', ubah relasi menjadi lebih pakem.
    public function pelanggarans()
    {
        return $this->hasMany(\App\Models\Pelanggaran::class, 'nama_santri', 'nama');
    }
    
}
