<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SiswaDashboardController extends Controller
{
       public function index(Request $request)
    {
        $siswa = auth('siswa')->user();
        $bulanAktif = $request->input('month', now()->format('Y-m'));
        [$tahun, $bulan] = explode('-', $bulanAktif);

        $start = now()->setDate((int)$tahun, (int)$bulan, 1)->startOfMonth();
        $end   = (clone $start)->endOfMonth();

        // Rentang setahun untuk grafik (Jan..Des tahun yang dipilih)
        $tahunStart = now()->setDate((int)$tahun, 1, 1)->startOfYear();
        $tahunEnd   = (clone $tahunStart)->endOfYear();

        // === Agregasi Hafalan: SUM(halaman) per YYYY-MM untuk nis siswa ===
        $hafAgg = $siswa->hafalans()
            ->selectRaw('DATE_FORMAT(tanggal_rekap, "%Y-%m") as ym, COUNT(*) as total')
            ->whereBetween('tanggal_rekap', [$tahunStart, $tahunEnd])
            ->groupBy('ym')->orderBy('ym')
            ->pluck('total','ym'); // ['2025-01'=>10, ...]

        // === Agregasi Pelanggaran: COUNT(*) per YYYY-MM untuk nama_santri siswa ===
        $pelAgg = $siswa->pelanggarans()
            ->selectRaw('DATE_FORMAT(tanggal, "%Y-%m") as ym, COUNT(*) as total')
            ->whereBetween('tanggal', [$tahunStart, $tahunEnd])
            ->groupBy('ym')->orderBy('ym')
            ->pluck('total','ym');

        // Normalisasi 12 bulan
        $bulanLabels = [];
        $hafalanSeries = [];
        $pelanggaranSeries = [];
        for ($m=1; $m<=12; $m++) {
            $ym = sprintf('%04d-%02d', (int)$tahun, $m);
            $bulanLabels[] = \Carbon\Carbon::createFromDate((int)$tahun, $m, 1)->isoFormat('MMM');
            $hafalanSeries[] = (int)($hafAgg[$ym] ?? 0);
            $pelanggaranSeries[] = (int)($pelAgg[$ym] ?? 0);
        }

        // Listing bulan aktif (opsional, bila ingin tabel di dashboard)
        $hafalans = $siswa->hafalans()
            ->whereBetween('tanggal_rekap', [$start, $end])
            ->latest('tanggal_rekap')
            ->paginate(10)->appends(['month'=>$bulanAktif]);

        $pelanggarans = $siswa->pelanggarans()
            ->whereBetween('tanggal', [$start, $end])
            ->latest('tanggal')
            ->paginate(10)->appends(['month'=>$bulanAktif]);

        return view('Siswa.dashboard', compact(
            'siswa','bulanAktif','bulanLabels',
            'hafalanSeries','pelanggaranSeries',
            'hafalans','pelanggarans'
        ));
    }

    public function hafalan(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();
        $week  = $request->get('week'); // "1".."5" atau null

        // Gunakan relasi hafalans() yang canonical
        $hafalanQuran = $siswa->hafalans()
            // kalau relasi ke model HafalanQuran, kita bisa pakai scopeWeek yang sudah ada:
            ->when($week, fn($q) => $q->week($week))
            ->latest()
            ->paginate(10)
            ->appends(['week' => $week]);

        return view('siswa.hafalan', compact('hafalanQuran', 'week'));
    }

       // (Opsional) Sesuaikan index tabel pelanggaran agar pakai ?month=
   public function pelanggaran(Request $request)
{
    $siswa = Auth::guard('siswa')->user();
    $bulanAktif = $request->input('month', now()->format('Y-m'));
    [$tahun, $bulan] = explode('-', $bulanAktif);

    $start = now()->setDate((int)$tahun, (int)$bulan, 1)->startOfMonth();
    $end   = (clone $start)->endOfMonth();

    $pelanggaran = $siswa->pelanggarans()
        ->whereBetween('tanggal', [$start, $end])
        ->latest('tanggal')
        ->paginate(10)
        ->appends(['month' => $bulanAktif]);

    return view('siswa.pelanggaran', compact('pelanggaran', 'bulanAktif'));
}

}
