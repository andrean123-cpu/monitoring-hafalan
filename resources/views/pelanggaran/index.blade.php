<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Point Pelanggaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between mb-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('pelanggaran.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Tambah Data</a>
                            <select id="week_filter" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">Semua Minggu</option>
                                <option value="1" {{ request('week') == '1' ? 'selected' : '' }}>Minggu 1</option>
                                <option value="2" {{ request('week') == '2' ? 'selected' : '' }}>Minggu 2</option>
                                <option value="3" {{ request('week') == '3' ? 'selected' : '' }}>Minggu 3</option>
                                <option value="4" {{ request('week') == '4' ? 'selected' : '' }}>Minggu 4</option>
                                <option value="5" {{ request('week') == '5' ? 'selected' : '' }}>Minggu 5</option>
                            </select>
                        </div>
                        <div class="space-x-2">
                            <div class="dropdown inline-block relative">
                                <button class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Export PDF Ikhwan</button>
                                <ul class="dropdown-menu hidden absolute text-gray-700 pt-1 w-32">
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Laki-laki', 'week' => 1]) }}" class="rounded-t bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 1</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Laki-laki', 'week' => 2]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 2</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Laki-laki', 'week' => 3]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 3</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Laki-laki', 'week' => 4]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 4</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Laki-laki', 'week' => 5]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 5</a></li>
                                </ul>
                            </div>
                            <div class="dropdown inline-block relative">
                                <button class="px-4 py-2 bg-pink-600 text-white rounded-md hover:bg-pink-700">Export PDF Akhwat</button>
                                <ul class="dropdown-menu hidden absolute text-gray-700 pt-1 w-32">
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Perempuan', 'week' => 1]) }}" class="rounded-t bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 1</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Perempuan', 'week' => 2]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 2</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Perempuan', 'week' => 3]) }}" class="bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 3</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Perempuan', 'week' => 4]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 4</a></li>
                                    <li><a href="{{ route('pelanggaran.pdf', ['gender' => 'Perempuan', 'week' => 5]) }}" class="rounded-b bg-gray-200 hover:bg-gray-400 py-2 px-4 block whitespace-no-wrap">Minggu 5</a></li>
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
                                    <th class="px-6 py-3 text-left">Nama Santri</th>
                                    <th class="px-6 py-3 text-left">Jenis Kelamin</th>
                                    <th class="px-6 py-3 text-left">Jenis Pelanggaran</th>
                                    <th class="px-6 py-3 text-left">Tanggal & Waktu</th>
                                    <th class="px-6 py-3 text-left">Jenis Hukuman</th>
                                    <th class="px-6 py-3 text-left">Point</th>
                                    <th class="px-6 py-3 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pelanggarans as $index => $pelanggaran)
                                <tr>
                                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $pelanggaran->nama_santri }}</td>
                                    <td class="px-6 py-4">{{ $pelanggaran->jenis_kelamin == 'Laki-laki' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="px-6 py-4">{{ $pelanggaran->jenis_pelanggaran }}</td>
                                    <td class="px-6 py-4">
                                        {{ $pelanggaran->tanggal ? $pelanggaran->tanggal->format('Y-m-d, H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">{{ $pelanggaran->jenis_hukuman }}</td>
                                    <td class="px-6 py-4">{{ $pelanggaran->point }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('pelanggaran.edit', $pelanggaran->id) }}" class="text-blue-600 hover:text-blue-900 mr-2">Edit</a>
                                        <form action="{{ route('pelanggaran.destroy', $pelanggaran->id) }}" method="POST" class="inline">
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
                        {{ $pelanggarans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add this CSS in the header or in your stylesheet -->
    <style>
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>

    <!-- Add this JavaScript at the bottom of the file -->
    <script>
        document.getElementById('week_filter').addEventListener('change', function() {
            const week = this.value;
            let url = new URL(window.location.href);
            
            if (week) {
                url.searchParams.set('week', week);
            } else {
                url.searchParams.delete('week');
            }
            
            window.location.href = url.toString();
        });

        // Menambahkan class active pada minggu yang dipilih
        document.addEventListener('DOMContentLoaded', function() {
            const weekFilter = document.getElementById('week_filter');
            const currentWeek = new URLSearchParams(window.location.search).get('week');
            
            if (currentWeek) {
                weekFilter.value = currentWeek;
            }
        });
    </script>
</x-app-layout>
