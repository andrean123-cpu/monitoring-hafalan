 @extends('layouts.siswa')
 @section('header')
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
             {{ __('Dashboard Siswa') }}
         </h2>
 @endsection
 
 @section('content')
     <div class="py-12">
         <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                 <div class="p-6 text-gray-900">
                     <h3 class="text-lg font-medium mb-4">{{ __("Selamat datang") }}, {{ $siswa->nama }}!</h3>
                     
                     
                        <form method="get" class="mb-4 md:col-span-2">
                            <label class="text-sm mr-2">Pilih Bulan:</label>
                            <input type="month" name="month" value="{{ $bulanAktif }}" class="border rounded px-2 py-1">
                            <button class="ml-2 px-3 py-1 border rounded">Terapkan</button>
                        </form>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                        <div class="bg-white border rounded-lg p-4">
                            <div class="h-56">
                                <canvas id="chartHafalan"
                                        data-title="Hafalan per Bulan ({{ $bulanAktif }})"
                                        data-labels='@json($bulanLabels)'
                                        data-series='@json($hafalanSeries)'></canvas>
                            </div>
                        </div>
                        <div class="bg-white border rounded-lg p-4">
                            <div class="h-56">
                                <canvas id="chartPelanggaran"
                                        data-title="Pelanggaran per Bulan ({{ $bulanAktif }})"
                                        data-labels='@json($bulanLabels)'
                                        data-series='@json($pelanggaranSeries)'></canvas>
                            </div>
                        </div>
                    </div>
                 </div>
             </div>
         </div>
     </div>
@push('scripts')
<script>
document.querySelectorAll('canvas[id^="chart"]').forEach(function(el){
    const labels = JSON.parse(el.dataset.labels || '[]');
    const series = JSON.parse(el.dataset.series || '[]');
    const title  = el.dataset.title || '';
    const ctx = el.getContext('2d');
    // inisialisasi Chart.js
    new Chart(ctx, {
        type: 'line',
        data: { labels: labels, datasets: [{ label: title, data: series, fill: false, tension: 0.3 }]},
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
});
</script>
@endpush
@endsection
