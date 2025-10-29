<?php

namespace App\Http\Controllers;

use App\Models\Siswa;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::latest()->paginate(10);
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
                'kelas' => 'required|string|max:50',
                'nis' => 'required|string|unique:siswa,nis',
                'password' => 'nullable|string|min:6',
            ]);

            // Generate email from NIS
            $validated['email'] = $validated['nis'] . '@gmail.com';

            // jika user tidak isi password, pakai NIS sebagai default
            if(!filled($validated['password'] ?? null)) {
                $validated['password'] = $validated['nis'];
            }

            Siswa::create($validated);

            return redirect()->route('siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'kelas' => 'required',
            'nis' => 'required|string|',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only(['nama', 'jenis_kelamin', 'kelas', 'nis', 'password']);
        
        // Jika field password terisi, masukkan ke $data (mutator yang akan hash)
        if (filled($request->password)) {
            $data['password'] = $request->password; // auto-hash via mutator
        }

        $siswa->update($data);
        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
