<x-app-layout>

<div class="space-y-8">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-stone-800">Dashboard Admin</h1>
            <p class="text-sm text-stone-500 mt-1">Ringkasan sistem pendukung keputusan kinerja karyawan</p>
        </div>
        <div class="flex items-center gap-3">
            @include('partials.periode')
            <span class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 text-xs font-semibold px-4 py-2 rounded-full border border-orange-100">
                <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                Metode SAW Aktif
            </span>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-orange-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <h2 class="text-3xl font-extrabold text-stone-800">{{ $jumlahKaryawan }}</h2>
            <p class="text-sm text-stone-500 mt-1">Karyawan</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <h2 class="text-3xl font-extrabold text-stone-800">{{ $jumlahKriteria }}</h2>
            <p class="text-sm text-stone-500 mt-1">Kriteria</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <span class="text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">Total</span>
            </div>
            <h2 class="text-3xl font-extrabold text-stone-800">{{ $jumlahPenilaian }}</h2>
            <p class="text-sm text-stone-500 mt-1">Penilaian</p>
        </div>

        <div class="relative overflow-hidden bg-orange-500 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <span class="text-xs font-semibold bg-white/20 px-2.5 py-1 rounded-full">#1 Ranking</span>
            </div>
            <h2 class="text-xl font-extrabold truncate pr-24">{{ $hasil[0]['nama'] ?? '-' }}</h2>
            <p class="text-sm text-orange-200 mt-1 pr-24">Karyawan Terbaik</p>

            {{-- Piala 3D (kalau WebGL mati, area ini kosong saja) --}}
            <div class="absolute right-4 bottom-4 w-24 h-24 rounded-full bg-white/15 pointer-events-none" aria-hidden="true"></div>
            <div id="piala-3d" class="absolute right-3 bottom-3 w-28 h-28 pointer-events-none" aria-hidden="true"></div>
        </div>

    </div>

    <!-- Chart & Table -->
    <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

        <div class="xl:col-span-3 bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-base font-bold text-stone-800">Grafik Nilai SAW</h2>
                    <p class="text-xs text-stone-400 mt-0.5">Perbandingan nilai akhir karyawan</p>
                </div>
            </div>
            <div id="grafik-3d"
                 data-hasil="{{ json_encode(collect($hasil)->map(fn ($h) => ['nama' => $h['nama'], 'nilai' => $h['nilai']])->values()) }}"
                 style="height: 460px; position: relative;">
                <canvas id="rankingChart"></canvas>
            </div>
            <p id="grafik-3d-info" class="text-[11px] text-stone-400 mt-2"></p>
        </div>

        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-stone-100 p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold text-stone-800">Top Ranking</h2>
                    <p class="text-xs text-stone-400 mt-0.5">Hasil perhitungan SAW</p>
                </div>
                <a href="{{ route('ranking.index') }}" class="text-xs text-orange-600 hover:text-orange-800 font-medium">Lihat Semua →</a>
            </div>
            <div class="space-y-3">
                @foreach($hasil as $index => $item)
                <div class="flex items-center gap-4 p-3 rounded-xl {{ $index == 0 ? 'bg-orange-50 border border-orange-100' : 'hover:bg-stone-50' }} transition">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold shrink-0
                        {{ $index == 0 ? 'bg-yellow-400 text-yellow-900' : ($index == 1 ? 'bg-stone-300 text-stone-700' : ($index == 2 ? 'bg-amber-600 text-white' : 'bg-stone-100 text-stone-600')) }}">
                        {{ $index < 3 ? ['🥇','🥈','🥉'][$index] : $index + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-stone-800 truncate">{{ $item['nama'] }}</p>
                    </div>
                    <span class="text-sm font-bold text-orange-600 shrink-0">{{ $item['nilai'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

{{-- Cadangan: kalau grafik 3D tidak bisa jalan (WebGL mati), pakai Chart.js 2D --}}
<script>
window.addEventListener('grafik3d-gagal', function () {
    var s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/chart.js';
    s.onload = function () {
        new Chart(document.getElementById('rankingChart'), {
            type: 'bar',
            data: {
                labels: @json(collect($hasil)->pluck('nama')),
                datasets: [{
                    label: 'Nilai SAW',
                    data: @json(collect($hasil)->pluck('nilai')),
                    backgroundColor: 'rgba(242, 107, 29, 0.15)',
                    borderColor: 'rgba(242, 107, 29, 0.9)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { min: 0.8, max: 1, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 11 }, color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#94a3b8' } }
                }
            }
        });
    };
    document.head.appendChild(s);
});
</script>

</x-app-layout>