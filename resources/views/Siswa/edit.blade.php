<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
                        @csrf
                        @method('PUT')

                        @php
    // Ambil nilai terpilih: prioritas old() (jika submit gagal), jika tidak ada pakai dari $siswa
    $jk = old('jenis_kelamin', $siswa->jenis_kelamin ?? '');
@endphp

                        <p class="text-sm text-gray-500 mb-4">
    Akun dibuat: {{ optional($siswa->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}
</p>

                        <div class="mb-4">
                            <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                            <input type="text" name="nama" id="nama" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ $siswa->nama }}" required>
                        </div>

                        <div class="mb-4">
    <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
    <select name="jenis_kelamin" id="jenis_kelamin"
            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
            required>
        <option value="" disabled {{ $jk === '' ? 'selected' : '' }}>Pilih Gender</option>
        <option value="Laki-laki" {{ $jk === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
        <option value="Perempuan" {{ $jk === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>
</div>

                        <div class="mb-4">
                            <label for="kelas" class="block text-gray-700 text-sm font-bold mb-2">Kelas</label>
                            <input type="text" name="kelas" id="kelas" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ $siswa->kelas }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="nis" class="block text-gray-700 text-sm font-bold mb-2">NIS</label>
                            <input type="text" name="nis" id="nis" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ $siswa->nis }}" required>
                        </div>

                        <div class="mb-4">
    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password baru (opsional)</label>
    <input type="password" name="password" id="password"
           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
           placeholder="Kosongkan jika tidak ingin mengubah password">
    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika password tidak diubah.</p>
</div>


                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update
                            </button>
                            <a href="{{ route('siswa.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
