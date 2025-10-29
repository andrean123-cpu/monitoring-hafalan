<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Cards -->
            <div class="grid grid-cols-4 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Jumlah Total Hafalan Qur'an</h3>
                    <p class="text-3xl font-bold">{{ $totalHafalan }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Jumlah Santri Ikhwan & Akhwat</h3>
                    <p class="text-3xl font-bold">{{ $totalSantri }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Jumlah Pelanggaran Minggu Ini</h3>
                    <p class="text-3xl font-bold">{{ $pelanggaranMingguIni }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-2">Santri dengan Hafalan Terbanyak</h3>
                    <p class="text-3xl font-bold">{{ $santriTerbanyakHafalan ? $santriTerbanyakHafalan->total : 0 }}</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <canvas id="hafalanChart"></canvas>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <canvas id="pelanggaranChart"></canvas>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Activities</h3>
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="text-left">Type</th>
                                <th class="text-left">Title</th>
                                <th class="text-left">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivities as $activity)
                            <tr>
                                <td class="py-2">{{ $activity['type'] }}</td>
                                <td class="py-2">{{ $activity['title'] }}</td>
                                <td class="py-2">{{ $activity['date']->format('Y-m-d H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Highlight</h3>
                    <ul class="space-y-4">
                        <li>
                            <span class="font-semibold">Santri dengan Hafalan Terbanyak:</span>
                            <p>{{ $santriTerbanyakHafalan ? $santriTerbanyakHafalan->nama . ' (' . $santriTerbanyakHafalan->total . ' hafalan)' : '-' }}</p>
                        </li>
                        <li>
                            <span class="font-semibold">Santri dengan Pelanggaran Terbanyak:</span>
                            <p>{{ $santriTerbanyakPelanggaran ? $santriTerbanyakPelanggaran->nama_santri . ' (' . $santriTerbanyakPelanggaran->total . ' pelanggaran)' : '-' }}</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Safe JSON parsing of PHP variables
        const hafalanData = @json($hafalanPerWeek);
        const pelanggaranData = @json($pelanggaranByJenis);

        // Bar Chart
        const hafalanCtx = document.getElementById('hafalanChart').getContext('2d');
        new Chart(hafalanCtx, {
            type: 'bar',
            data: {
                labels: hafalanData.map(item => `Week ${item.week}`),
                datasets: [{
                    label: 'Hafalan per Week',
                    data: hafalanData.map(item => item.total),
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Pie Chart
        const pelanggaranCtx = document.getElementById('pelanggaranChart').getContext('2d');
        new Chart(pelanggaranCtx, {
            type: 'pie',
            data: {
                labels: pelanggaranData.map(item => item.jenis_pelanggaran),
                datasets: [{
                    data: pelanggaranData.map(item => item.total),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(54, 162, 235, 0.5)',
                        'rgba(255, 206, 86, 0.5)',
                        'rgba(75, 192, 192, 0.5)',
                        'rgba(153, 102, 255, 0.5)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    },
                    title: {
                        display: true,
                        text: 'Pelanggaran by Jenis'
                    }
                }
            }
        });
    </script>
</x-app-layout>
