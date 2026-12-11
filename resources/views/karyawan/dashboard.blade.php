<x-app-layout>

<div class="space-y-8">

    <div class="bg-orange-500 rounded-2xl p-7 text-white shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-2xl font-extrabold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-orange-200 text-sm font-medium">Selamat datang,</p>
                <h1 class="text-2xl font-bold">{{ Auth::user()->name }}</h1>
                <p class="text-orange-200 text-sm mt-0.5">Pantau kinerja dan hasil evaluasi SAW Anda</p>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm font-medium text-stone-500">Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y') }}</p>
        @include('partials.periode')
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-center gap-5">
            <div id="medali-3d" data-ranking="{{ $ranking }}"
                 class="{{ is_numeric($ranking) ? 'w-24 h-28' : 'w-14 h-14' }} bg-orange-50 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-stone-500 font-medium">Ranking Anda</p>
                <p class="text-4xl font-extrabold text-orange-600 mt-1">#{{ $ranking }}</p>
                <p class="text-xs text-stone-400 mt-1">Dari semua karyawan aktif</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 flex items-center gap-5">
            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-stone-500 font-medium">Total Nilai SAW</p>
                <p class="text-4xl font-extrabold text-emerald-600 mt-1">{{ round($total, 4) }}</p>
                <p class="text-xs text-stone-400 mt-1">Skor akhir metode SAW</p>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-stone-100">
            <h2 class="text-base font-bold text-stone-800">Detail Nilai Per Kriteria</h2>
            <p class="text-xs text-stone-400 mt-0.5">Rincian penilaian kinerja Anda</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kriteria</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Nilai</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Performa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @forelse($penilaian as $index => $p)
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="px-6 py-4 text-stone-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-semibold text-stone-700">{{ $p['kriteria'] }}</td>
                        <td class="px-6 py-4">
                            <span class="text-lg font-bold text-orange-600">{{ $p['nilai'] }}</span>
                        </td>
                        <td class="px-6 py-4 w-48">
                            @php $pct = min($p['nilai'], 100); @endphp
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-stone-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $pct >= 75 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-amber-400' : 'bg-red-400') }}"
                                        style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-stone-400 font-medium w-8">{{ $pct }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-stone-400">Belum ada data penilaian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</x-app-layout>