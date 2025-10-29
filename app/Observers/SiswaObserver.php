<?php

namespace App\Observers;

use App\Models\Siswa;
use App\Models\HafalanQuran;
use App\Models\Pelanggaran;

class SiswaObserver
{
    /**
     * Handle the Siswa "updated" event.
     *
     * If jenis_kelamin changed, propagate the new value to related tables.
     * Also optionally keep 'nama' in related tables in sync if the name changed.
     */
    public function updated(Siswa $siswa)
    {
        // Sync gender when changed
        if ($siswa->wasChanged('jenis_kelamin')) {
            $jk = $siswa->jenis_kelamin;

            // Prefer matching by NIS if present (more durable), then by name
            if (!empty($siswa->nis)) {
                HafalanQuran::where('nis', $siswa->nis)->update(['jenis_kelamin' => $jk]);
            }

            // Update by name for legacy rows and pelanggarans (no nis column)
            HafalanQuran::where('nama', $siswa->nama)->update(['jenis_kelamin' => $jk]);
            Pelanggaran::where('nama_santri', $siswa->nama)->update(['jenis_kelamin' => $jk]);
        }

        // Optional: if the student's name changed, update related tables' name fields
        // This keeps the joined/denormalized name values consistent.
        if ($siswa->wasChanged('nama')) {
            $oldName = $siswa->getOriginal('nama');
            // Update rows that referenced the old name
            HafalanQuran::where('nama', $oldName)->update(['nama' => $siswa->nama]);
            Pelanggaran::where('nama_santri', $oldName)->update(['nama_santri' => $siswa->nama]);
        }
    }
}
