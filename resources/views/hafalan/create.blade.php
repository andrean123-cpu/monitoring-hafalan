<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Hafalan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <form method="POST" action="{{ route('hafalan.store') }}">
                        @csrf

                        {{-- DATA SISWA (SAMA DENGAN EDIT) --}}
                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama Siswa</label>
                            <select name="nama" id="nama"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswa as $s)
                                    <option
                                        value="{{ $s->nama }}"
                                        data-nis="{{ $s->nis }}"
                                        data-jenis-kelamin="{{ $s->jenis_kelamin }}"
                                        data-kelas="{{ $s->kelas }}"
                                        {{ old('nama') === $s->nama ? 'selected' : '' }}
                                    >
                                        {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('nama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <input type="hidden" name="nis" id="nis" value="{{ old('nis') }}">

                        <div class="mb-4">
                            <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                            <input type="text"
                                   name="jenis_kelamin" id="jenis_kelamin"
                                   value="{{ old('jenis_kelamin') }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100"
                                   readonly>
                            @error('jenis_kelamin') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="kelas" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                            <input type="text"
                                   name="kelas" id="kelas"
                                   value="{{ old('kelas') }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100"
                                   readonly>
                            @error('kelas') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <hr class="my-6">

                        {{-- INPUT HAFALAN (MIRROR EDIT) --}}
                        <div class="mb-4">
                            <label for="juz" class="block text-gray-700 text-sm font-bold mb-2">Juz</label>
                            <select name="juz" id="juz"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="">Pilih Juz Terlebih Dahulu</option>
                                @foreach(($quran['juz'] ?? []) as $juzNumber => $juzData)
                                    <option value="{{ $juzNumber }}" {{ old('juz') == $juzNumber ? 'selected' : '' }}>
                                        Juz {{ $juzNumber }}
                                    </option>
                                @endforeach
                            </select>
                            @error('juz') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama_surah" class="block text-gray-700 text-sm font-bold mb-2">Nama Surah</label>
                            <select name="nama_surah" id="nama_surah"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required disabled>
                                <option value="">(Pilih Juz terlebih dahulu)</option>
                            </select>
                            @error('nama_surah') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="ayat_dari" class="block text-gray-700 text-sm font-bold mb-2">Ayat Dari</label>
                                <select name="ayat_dari" id="ayat_dari"
                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                        required disabled>
                                    <option value="">(Pilih Surah)</option>
                                </select>
                                @error('ayat_dari') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="mb-4">
                                <label for="ayat_ke" class="block text-gray-700 text-sm font-bold mb-2">Ayat Ke</label>
                                <select name="ayat_ke" id="ayat_ke"
                                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                        required disabled>
                                    <option value="">(Pilih Surah)</option>
                                </select>
                                @error('ayat_ke') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_setoran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Setoran</label>
                            <select name="jenis_setoran" id="jenis_setoran"
                                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                    required>
                                <option value="">Pilih Jenis Setoran</option>
                                <option value="Murajaah" {{ old('jenis_setoran') == 'Murajaah' ? 'selected' : '' }}>Muraja'ah</option>
                                <option value="Ziyadah" {{ old('jenis_setoran') == 'Ziyadah' ? 'selected' : '' }}>Ziyadah</option>
                            </select>
                            @error('jenis_setoran') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="block text-gray-700 text-sm font-bold mb-2">Catatan</label>
                            <textarea name="catatan" id="catatan"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                      rows="3">{{ old('catatan') }}</textarea>
                            @error('catatan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_rekap" class="block text-gray-700 text-sm font-bold mb-2">Tanggal & Waktu Rekap</label>
                            <input type="datetime-local"
                                   name="tanggal_rekap" id="tanggal_rekap"
                                   value="{{ old('tanggal_rekap') }}"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"
                                   required>
                            @error('tanggal_rekap') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan
                            </button>
                            <a href="{{ route('hafalan.index') }}"
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Kembali
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- LOGIKA JAVASCRIPT --}}
    <script>
        // Data dari config
        const quranData = @json($quran ?? []);

        // Elemen
        const formEl        = document.querySelector('form');
        const namaSelect    = document.getElementById('nama');
        const nisInput      = document.getElementById('nis');
        const jkInput       = document.getElementById('jenis_kelamin');
        const kelasInput    = document.getElementById('kelas');

        const juzSelect     = document.getElementById('juz');
        const surahSelect   = document.getElementById('nama_surah');
        const ayatDariSelect= document.getElementById('ayat_dari');
        const ayatKeSelect  = document.getElementById('ayat_ke');

        // Helper reset
        function resetSurahAndAyat() {
            surahSelect.innerHTML = '<option value="">(Pilih Juz terlebih dahulu)</option>';
            surahSelect.disabled = true;

            ayatDariSelect.innerHTML = '<option value="">(Pilih Surah)</option>';
            ayatDariSelect.disabled = true;

            ayatKeSelect.innerHTML = '<option value="">(Pilih Surah)</option>';
            ayatKeSelect.disabled = true;
        }

        function populateSurahForJuz(juzNumber) {
            resetSurahAndAyat();
            if (!juzNumber || !quranData.juz || !quranData.juz[juzNumber]) return;

            surahSelect.disabled = true; // enable setelah terisi
            surahSelect.innerHTML = '<option value="">Pilih Surah</option>';

            const surahsInJuz = quranData.juz[juzNumber] || [];
            surahsInJuz.forEach(surahData => {
                const surahNo = parseInt(surahData.surah, 10);
                const surahDetail = (quranData.surah || [])[surahNo];
                if (!surahDetail) return;

                const option = document.createElement('option');
                option.value = surahDetail.nama; // kirim NAMA surah (sesuai edit)
                option.textContent = `${surahNo}. ${surahDetail.nama}`;

                // range ayat dalam juz ini
                option.dataset.dari = surahData.dari;
                option.dataset.ke   = surahData.ke;

                surahSelect.appendChild(option);
            });

            surahSelect.disabled = false;
        }

        function populateAyatFromSelectedSurah() {
            const opt = surahSelect.options[surahSelect.selectedIndex];
            ayatDariSelect.innerHTML = '<option value="">(Pilih Surah)</option>';
            ayatKeSelect.innerHTML   = '<option value="">(Pilih Surah)</option>';
            ayatDariSelect.disabled = true;
            ayatKeSelect.disabled = true;

            if (!opt || !opt.value) return;

            const ayatDari = parseInt(opt.dataset.dari || '0', 10);
            const ayatKe   = parseInt(opt.dataset.ke   || '0', 10);
            if (!ayatDari || !ayatKe || ayatKe < ayatDari) return;

            ayatDariSelect.innerHTML = '<option value="">Pilih Ayat</option>';
            ayatKeSelect.innerHTML   = '<option value="">Pilih Ayat</option>';
            for (let i = ayatDari; i <= ayatKe; i++) {
                const o1 = document.createElement('option');
                o1.value = String(i);
                o1.textContent = String(i);
                ayatDariSelect.appendChild(o1);

                const o2 = document.createElement('option');
                o2.value = String(i);
                o2.textContent = String(i);
                ayatKeSelect.appendChild(o2);
            }
            ayatDariSelect.disabled = false;
            ayatKeSelect.disabled = false;
        }

        // Event siswa -> isi JK & kelas
        namaSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            nisInput.value   = opt?.dataset?.nis || '';
            jkInput.value    = opt?.dataset?.jenisKelamin || '';
            kelasInput.value = opt?.dataset?.kelas || '';
        });

        // Event Juz -> isi Surah
        juzSelect.addEventListener('change', function () {
            populateSurahForJuz(this.value);
        });

        // Event Surah -> isi Ayat
        surahSelect.addEventListener('change', function () {
            populateAyatFromSelectedSurah();
        });

        // Pastikan select yang awalnya disabled ikut terkirim ketika submit
        formEl.addEventListener('submit', function () {
            surahSelect.disabled = false;
            ayatDariSelect.disabled = false;
            ayatKeSelect.disabled = false;
        });

        // Restore nilai lama (old()) jika validasi gagal
        document.addEventListener('DOMContentLoaded', () => {
            const oldNama       = @json(old('nama'));
            const oldJK         = @json(old('jenis_kelamin'));
            const oldKelas      = @json(old('kelas'));
            const oldNis        = @json(old('nis'));
            const oldJuz        = @json(old('juz'));
            const oldNamaSurah  = @json(old('nama_surah'));
            const oldAyatDari   = @json(old('ayat_dari'));
            const oldAyatKe     = @json(old('ayat_ke'));
            //jenis & // catatan

            // set Nama siswa
            if (oldNama) {
                for (const opt of namaSelect.options) {
                    if (opt.value === oldNama) {
                        namaSelect.value = oldNama;
                        // isi JK & kelas dari data-attribute; fallback ke old() jika kosong
                        nisInput.value   = opt.dataset.nis || oldNis || '';
                        jkInput.value    = opt.dataset.jenisKelamin || oldJK || '';
                        kelasInput.value = opt.dataset.kelas || oldKelas || '';
                        break;
                    }
                }
            }

            // set Juz -> Surah -> Ayat
            if (oldJuz) {
                juzSelect.value = String(oldJuz);
                populateSurahForJuz(String(oldJuz));

                if (oldNamaSurah) {
                    for (const opt of surahSelect.options) {
                        if (opt.value === oldNamaSurah) {
                            surahSelect.value = oldNamaSurah;
                            break;
                        }
                    }
                    populateAyatFromSelectedSurah();

                    if (oldAyatDari) ayatDariSelect.value = String(oldAyatDari);
                    if (oldAyatKe)   ayatKeSelect.value   = String(oldAyatKe);
                }
            }
        });
    </script>
</x-app-layout>
