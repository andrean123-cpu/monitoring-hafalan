<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pelanggaran extends Model
{
    protected $fillable = [
        'nama_santri',
        'nis',
        'jenis_kelamin',
        'jenis_pelanggaran',
        'tanggal',
        'jenis_hukuman',
        'point'
    ];

    protected $casts = [
        'tanggal' => 'datetime'
    ];

    // Accessor untuk mendapatkan minggu dari tanggal
    public function getWeekAttribute()
    {
        return $this->tanggal->weekOfMonth;
    }

    // Scope untuk filter berdasarkan minggu
    public function scopeWeek($q, $week)
{
    if (!$week) return $q;
    $start = Carbon::now()->startOfMonth()->addWeeks(((int)$week) - 1);
    $end   = (clone $start)->addWeek();
    return $q->whereBetween('tanggal', [$start, $end]);
}

    // Accessor untuk mendapatkan minggu
    public function getWeekNumberAttribute()
    {
        return (int)ceil($this->tanggal->day / 7);
    }

    // Scope untuk filter berdasarkan gender
    public function scopeGender($query, $gender)
    {
        return $query->where('jenis_kelamin', $gender);
    }

    // Scope untuk filter berdasarkan bulan
    public function scopeMonth($query, $month = null)
    {
        $month = $month ?: Carbon::now()->month;
        return $query->whereMonth('tanggal', $month);
    }
}
