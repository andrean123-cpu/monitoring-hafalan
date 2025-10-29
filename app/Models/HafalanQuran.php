<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class HafalanQuran extends Model
{
    protected $table = 'hafalan_quran';
    
    protected $fillable = [
        'nama',
        'nis',
        'jenis_kelamin',
        'kelas',
        'juz',
        'nama_surah',
        'ayat_dari',
        'ayat_ke',
        'tanggal_rekap',
        'jenis_setoran',
        'catatan',
    ];

    protected $casts = [
        'tanggal_rekap' => 'datetime'
    ];

    protected $dates = ['tanggal_rekap'];

    public function scopeWeek($query, $week)
    {
        if ($week) {
            $now = Carbon::now();
            $startOfMonth = $now->startOfMonth();
            $weekStart = $startOfMonth->copy()->addWeeks($week - 1);
            $weekEnd = $weekStart->copy()->addWeeks(1);

            return $query->whereBetween('tanggal_rekap', [$weekStart, $weekEnd]);
        }
        return $query;
    }
}
