<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Pelanggaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('pelanggaran.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="nama_santri" class="block text-gray-700 text-sm font-bold mb-2">Nama Santri</label>
                            <select name="nama_santri" id="nama_santri" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="">Pilih Siswa</option>
                                @foreach($siswa as $s)
                                    <option value="{{ $s->nama }}" data-jenis-kelamin="{{ $s->jenis_kelamin }}">{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_pelanggaran" class="block text-gray-700 text-sm font-bold mb-2">Jenis Pelanggaran</label>
                            <input type="text" name="jenis_pelanggaran" id="jenis_pelanggaran" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_kelamin" class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                            <input type="text" name="jenis_kelamin" id="jenis_kelamin" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-100" readonly required>
                        </div>

                        <script>
document.getElementById('nama_santri').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    document.getElementById('jenis_kelamin').value = opt.dataset.jenisKelamin || '';
    document.getElementById('nis').value = opt.dataset.nis || '';
});
</script>

                        <div class="mb-4">
                            <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal</label>
                            <input type="datetime-local" name="tanggal" id="tanggal" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_hukuman" class="block text-gray-700 text-sm font-bold mb-2">Jenis Hukuman</label>
                            <input type="text" name="jenis_hukuman" id="jenis_hukuman" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="mb-4">
                            <label for="point" class="block text-gray-700 text-sm font-bold mb-2">Point</label>
                            <input type="number" name="point" id="point" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Simpan
                            </button>
                            <a href="{{ route('pelanggaran.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
