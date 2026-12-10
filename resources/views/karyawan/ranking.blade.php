<x-app-layout>

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-stone-800">Ranking Saya</h1>
            <p class="text-sm text-stone-500 mt-1">Hasil evaluasi kinerja berdasarkan metode SAW</p>
        </div>
        @include('partials.periode')
    </div>

    @if($hasil)

        @php
            $nilai = $hasil->hasil_akhir;
            if($nilai >= 0.85) {
                $statusColor = 'from-emerald-500 to-green-600';
                $statusText = 'Kinerja Sangat Baik';
                $statusEmoji = '🎉';
            } elseif($nilai >= 0.70) {
                $statusColor = 'from-orange-500 to-orange-600';
                $statusText = 'Kinerja Baik';
                $statusEmoji = '👍';
            } elseif($nilai >= 0.50) {
                $statusColor = 'from-amber-400 to-yellow-500';
                $statusText = 'Kinerja Cukup';
                $statusEmoji = '🙂';
            } else {
                $statusColor = 'from-red-500 to-rose-600';
                $statusText = 'Perlu Ditingkatkan';
                $statusEmoji = '⚠️';
            }
        @endphp

        <div class="bg-gradient-to-r {{ $statusColor }} rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center gap-4">
                <div class="text-4xl">{{ $statusEmoji }}</div>
                <div>
                    <p class="text-white/80 text-sm">Status Kinerja</p>
                    <h2 class="text-2xl font-extrabold">{{ $statusText }}</h2>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 text-center">
                <p class="text-xs text-stone-500 font-medium uppercase tracking-wider mb-3">Nama Karyawan</p>
                <p class="text-lg font-bold text-stone-800">{{ $hasil->nama }}</p>
            </div>

            <div class="bg-orange-50 rounded-2xl border border-orange-100 shadow-sm p-6 text-center">
                <p class="text-xs text-stone-500 font-medium uppercase tracking-wider mb-3">Ranking</p>
                <p class="text-4xl font-extrabold text-orange-600">#{{ $hasil->ranking }}</p>
            </div>

            <div class="bg-emerald-50 rounded-2xl border border-emerald-100 shadow-sm p-6 text-center">
                <p class="text-xs text-stone-500 font-medium uppercase tracking-wider mb-3">Nilai Akhir SAW</p>
                <p class="text-4xl font-extrabold text-emerald-600">{{ $hasil->hasil_akhir }}</p>
            </div>

        </div>

    @else
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-12 text-center">
        <p class="text-stone-500 font-semibold">Data ranking belum tersedia</p>
        <p class="text-stone-400 text-sm mt-1">Hubungi admin untuk informasi lebih lanjut</p>
    </div>
    @endif

</div>

</x-app-layout>