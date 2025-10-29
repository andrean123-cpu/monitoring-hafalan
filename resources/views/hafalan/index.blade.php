<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hafalan Qur\'an') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between mb-4">
                        <div class="flex space-x-4">
                            <a href="{{ route('hafalan.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Tambah Data</a>
                            <select id="weekFilter" onchange="filterWeek(this.value)" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Semua Minggu</option>
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ request('week') == $i ? 'selected' : '' }}>Minggu {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="space-x-2">
                            <div class="dropdown inline-block relative">
                                <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Export PDF Ikhwan</button>
                                <ul class="dropdown-menu hidden absolute text-gray-700 pt-1 w-32">
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Laki-laki', 'week' => 1]) }}" class="rounded-t bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 1</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Laki-laki', 'week' => 2]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 2</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Laki-laki', 'week' => 3]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 3</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Laki-laki', 'week' => 4]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 4</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Laki-laki', 'week' => 5]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 5</a></li>
                                </ul>
                            </div>
                            <div class="dropdown inline-block relative">
                                <button class="px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700">Export PDF Akhwat</button>
                                <ul class="dropdown-menu hidden absolute text-gray-700 pt-1 w-32">
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Perempuan', 'week' => 1]) }}" class="rounded-t bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 1</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Perempuan', 'week' => 2]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 2</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Perempuan', 'week' => 3]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 3</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Perempuan', 'week' => 4]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 4</a></li>
                                    <li><a href="{{ route('hafalan.pdf', ['gender' => 'Perempuan', 'week' => 5]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 5</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-6 py-3 text-left">No</th>
                                    <th class="px-6 py-3 text-left">Nama</th>
                                    <th class="px-6 py-3 text-left">Jenis Kelamin</th>
                                    <th class="px-6 py-3 text-left">Kelas</th>
                                    <th class="px-6 py-3 text-left">Juz</th>
                                    <th class="px-6 py-3 text-left">Nama Surah</th>
                                    <th class="px-6 py-3 text-left">Ayat</th>
                                    <th class="px-6 py-3 text-left">Jenis Setoran</th>
                                    <th class="px-6 py-3 text-left">Catatan</th>
                                    <th class="px-6 py-3 text-left">Tanggal, Waktu Rekap</th>
                                    <th class="px-6 py-3 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hafalans as $index => $hafalan)
                                <tr>
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->nama }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->jenis_kelamin }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->kelas }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->juz }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->nama_surah }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->ayat_dari }} - {{ $hafalan->ayat_ke }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->jenis_setoran }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->catatan }}</td>
                                    <td class="px-6 py-4">{{ $hafalan->tanggal_rekap->format('Y-m-d, H:i ') }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('hafalan.edit', $hafalan->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">Edit</a>
                                        <form action="{{ route('hafalan.destroy', $hafalan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $hafalans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function filterWeek(week) {
        const url = new URL(window.location.href);
        if (week) {
            url.searchParams.set('week', week);
        } else {
            url.searchParams.delete('week');
        }
        window.location.href = url.toString();
    }
    </script>

    <style>
        .dropdown:hover .dropdown-menu {
            display: block;
        }
        .dropdown-menu {
            right: 0;
            z-index: 10;
        }
    </style>
</x-app-layout>
