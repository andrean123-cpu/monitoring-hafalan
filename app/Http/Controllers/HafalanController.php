<?php

namespace App\Http\Controllers;

use App\Models\HafalanQuran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class HafalanController extends Controller
{
    public function index(Request $request)
    {
        $week = $request->get('week');
        $hafalans = HafalanQuran::week($week)->latest()->paginate(10);
        return view('hafalan.index', compact('hafalans', 'week'));
    }

public function create()
{
    $siswa = Siswa::all();
    $quran = config('quran'); // pastikan config/quran.php return array ['surah'=>..., 'juz'=>...]
    $ayatCount = array_map(fn($s) => $s['ayat'], $quran['surah'] ?? []);
    return view('hafalan.create', compact('siswa', 'quran', 'ayatCount'));
}


public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'nis'            => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas'          => 'required|string|max:50',
            'juz'            => 'required|string|max:50',
            'nama_surah'     => 'required|string|max:255',
            'ayat_dari'      => 'required|integer|min:1',
            'ayat_ke'        => 'required|integer|min:1|gte:ayat_dari',
            'jenis_setoran'  => 'required|in:Murajaah,Ziyadah', // Sesuaikan dengan format di migrasi
            'catatan'        => 'nullable|string|max:1000',
            'tanggal_rekap'  => 'required|date_format:Y-m-d\TH:i',
        ]);

        // Jika perlu konversi format datetime-local → datetime
        $validated['tanggal_rekap'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $validated['tanggal_rekap'])
            ->format('Y-m-d H:i');

        HafalanQuran::create($validated);

        return redirect()->route('hafalan.index')
            ->with('success', 'Data hafalan berhasil ditambahkan.');
    } catch (\Exception $e) {
        return back()->withInput()
            ->withErrors(['error' => 'Terjadi kesalahan: '.$e->getMessage()]);
    }
}


    public function edit(HafalanQuran $hafalan)
    {
        $siswa = Siswa::all();
        $quran   = config('quran'); // harus mengandung ['surah'=>..., 'juz'=>...]
        return view('hafalan.edit', compact('hafalan', 'siswa', 'quran'));
    }

    public function update(Request $request, HafalanQuran $hafalan)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'required',
            'juz' => 'required',
            'nama_surah' => 'required',
            'ayat_dari' => 'required|numeric',
            'ayat_ke' => 'required|numeric',
            'jenis_setoran' => 'required|in:Murajaah,Ziyadah', // Sesuaikan dengan format di migrasi
            'catatan' => 'nullable|string|max:1000',
            'tanggal_rekap' => 'required|date'
        ]);

        $hafalan->update($request->all());
        return redirect()->route('hafalan.index')
            ->with('success', 'Data hafalan berhasil diperbarui.');
    }

    public function destroy(HafalanQuran $hafalan)
    {
        $hafalan->delete();
        return redirect()->route('hafalan.index')
            ->with('success', 'Data hafalan berhasil dihapus.');
    }

    public function generatePDF($gender, Request $request)
    {
        $week = $request->get('week');

        // If a siswa is logged in, only export that siswa's records (by nis)
        if (auth()->guard('siswa')->check()) {
            $siswa = auth()->guard('siswa')->user();
            $hafalans = HafalanQuran::where('nis', $siswa->nis)
                ->week($week)
                ->get();

            $pdf = PDF::loadView('hafalan.pdf', [
                'hafalans' => $hafalans,
                'gender' => $siswa->jenis_kelamin ?? $gender,
                'week' => $week,
                'siswa' => $siswa,
            ]);

            // filename per siswa
            $filename = 'laporan-hafalan-' . str_replace(' ', '_', strtolower($siswa->nama ?? $siswa->nis));
            if ($week) {
                $filename .= '-minggu-' . $week;
            }
            $filename .= '.pdf';

            return $pdf->download($filename);
        }

        // Default behavior: filter by gender when no siswa guard is active
        $hafalans = HafalanQuran::where('jenis_kelamin', $gender)
            ->week($week)
            ->get();

        $pdf = PDF::loadView('hafalan.pdf', [
            'hafalans' => $hafalans,
            'gender' => $gender,
            'week' => $week
        ]);

        $filename = 'laporan-hafalan-' . ($gender == 'Laki-laki' ? 'ikhwan' : 'akhwat');
        if ($week) {
            $filename .= '-minggu-' . $week;
        }
        $filename .= '.pdf';

        return $pdf->download($filename);
    }
}
