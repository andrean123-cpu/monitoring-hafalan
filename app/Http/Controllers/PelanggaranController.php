<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PelanggaranController extends Controller
{
    public function index(Request $request)
{
    $query = Pelanggaran::latest();
    
    if ($request->has('week') && $request->week !== '') {
        $query->week($request->week);
    }

    $pelanggarans = $query->paginate(10);
    return view('pelanggaran.index', compact('pelanggarans'));
}

    public function create()
    {
        $siswa = Siswa::all();
        return view('pelanggaran.create', compact('siswa'));
    }

public function store(Request $request)
{
    $request->validate([
        'nama_santri'      => 'required',
        'jenis_pelanggaran'=> 'required',
        'jenis_kelamin'    => 'required',
        'tanggal'          => 'required|date_format:Y-m-d\TH:i',
        'jenis_hukuman'    => 'required',
        'point'            => 'required|numeric'
    ]);

    try {
        $data = $request->all();
        $data['tanggal'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $request->tanggal)
                           ->format('Y-m-d H:i');

        Pelanggaran::create($data);

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Data pelanggaran berhasil ditambahkan.');
    } catch (\Exception $e) {
        return back()->withInput()->withErrors(['error' => $e->getMessage()]);
    }
}


    public function edit(Pelanggaran $pelanggaran)
    {
        $siswa = Siswa::all();
        return view('pelanggaran.edit', compact('pelanggaran', 'siswa'));
    }

    public function update(Request $request, Pelanggaran $pelanggaran)
    {
        $request->validate([
            'nama_santri' => 'required',
            'jenis_pelanggaran' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal' => 'required|date_format:Y-m-d\TH:i',
            'jenis_hukuman' => 'required',
            'point' => 'required|numeric'
        ]);

        $data = $request->all();
        $data['tanggal'] = \Carbon\Carbon::createFromFormat('Y-m-d\TH:i', $data['tanggal']);

        $pelanggaran->update($data);
        return redirect()->route('pelanggaran.index')
            ->with('success', 'Data pelanggaran berhasil diperbarui.');
    }

    public function destroy(Pelanggaran $pelanggaran)
    {
        $pelanggaran->delete();
        return redirect()->route('pelanggaran.index')
            ->with('success', 'Data pelanggaran berhasil dihapus.');
    }

    public function generatePDF($gender, Request $request)
{
    $week = $request->get('week');

    // If a siswa is logged in, only export that siswa's pelanggaran by nis
    if (auth()->guard('siswa')->check()) {
        $siswa = auth()->guard('siswa')->user();
        $query = Pelanggaran::where('nama_santri', $siswa->nama);

        if ($week) {
            $query->week($week);
        }

        $pelanggarans = $query->orderBy('tanggal', 'asc')->get();

        $pdf = PDF::loadView('pelanggaran.pdf', [
            'pelanggarans' => $pelanggarans,
            'gender' => $siswa->jenis_kelamin ?? $gender,
            'week' => $week,
            'siswa' => $siswa,
        ]);

        $filename = 'laporan-pelanggaran-' . str_replace(' ', '_', strtolower($siswa->nama ?? 'siswa'));
        if ($week) {
            $filename .= '-minggu-' . $week;
        }
        $filename .= '.pdf';

        return $pdf->download($filename);
    }

    // Default behavior: filter by gender when no siswa guard is active
    $query = Pelanggaran::where('jenis_kelamin', $gender);

    if ($week) {
        $query->week($week);
    }

    $pelanggarans = $query->orderBy('tanggal', 'asc')->get();

    $pdf = PDF::loadView('pelanggaran.pdf', [
        'pelanggarans' => $pelanggarans,
        'gender' => $gender,
        'week' => $week
    ]);

    $filename = 'laporan-pelanggaran-' . 
                ($gender == 'Laki-laki' ? 'ikhwan' : 'akhwat') . 
                ($week ? '-minggu-' . $week : '') . 
                '.pdf';

    return $pdf->download($filename);
}
}