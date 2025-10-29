<?php

namespace App\Http\Controllers;

use App\Models\HafalanQuran;
use App\Models\Pelanggaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total hafalan
        $totalHafalan = HafalanQuran::count();

        // Menghitung total santri (distinct/unik)
        $totalSantri = HafalanQuran::select('nama')
            ->distinct()
            ->count();

        // Menghitung pelanggaran minggu ini
        $startWeek = Carbon::now()->startOfWeek();
        $endWeek = Carbon::now()->endOfWeek();
        $pelanggaranMingguIni = Pelanggaran::whereBetween('tanggal', [$startWeek, $endWeek])
            ->count();

        // Mendapatkan santri dengan hafalan terbanyak
        $santriTerbanyakHafalan = HafalanQuran::select('nama', DB::raw('COUNT(*) as total'))
            ->groupBy('nama')
            ->orderByDesc('total')
            ->first();

        // Data untuk grafik batang - Hafalan per minggu
        $hafalanPerWeek = DB::table('hafalan_quran')
            ->select(DB::raw('WEEK(tanggal_rekap) as week'), DB::raw('COUNT(*) as total'))
            ->whereMonth('tanggal_rekap', Carbon::now()->month)
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        // Data untuk grafik pie - Jenis Pelanggaran
        $pelanggaranByJenis = DB::table('pelanggarans')
            ->select('jenis_pelanggaran', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_pelanggaran')
            ->get();

        // Recent Activities (gabungan hafalan dan pelanggaran)
        $recentHafalan = HafalanQuran::latest()
            ->take(5)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'Hafalan',
                    'title' => $item->nama . ' - Surah ' . $item->nama_surah . ' (Ayat ' . $item->ayat_dari . '-' . $item->ayat_ke . ')',
                    'date' => $item->tanggal_rekap
                ];
            });

        $recentPelanggaran = Pelanggaran::latest()
            ->take(5)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'Pelanggaran',
                    'title' => $item->nama_santri . ' - ' . $item->jenis_pelanggaran,
                    'date' => $item->tanggal
                ];
            });

        $recentActivities = $recentHafalan->concat($recentPelanggaran)
            ->sortByDesc('date')
            ->take(5)
            ->values();

        // Santri dengan pelanggaran terbanyak
        $santriTerbanyakPelanggaran = Pelanggaran::select('nama_santri', DB::raw('COUNT(*) as total'))
            ->groupBy('nama_santri')
            ->orderByDesc('total')
            ->first();

        return view('dashboard', compact(
            'totalHafalan',
            'totalSantri',
            'pelanggaranMingguIni',
            'santriTerbanyakHafalan',
            'hafalanPerWeek',
            'pelanggaranByJenis',
            'recentActivities',
            'santriTerbanyakPelanggaran'
        ));
    }
}