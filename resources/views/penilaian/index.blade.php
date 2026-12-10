<x-app-layout>

<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Penilaian</h1>
            <p class="text-sm text-slate-500 mt-1">Input dan kelola nilai kinerja karyawan per kriteria</p>
        </div>
        <div class="flex items-center gap-3">
            @include('partials.periode')
            <a href="{{ route('penilaian.create', ['periode' => $periode]) }}"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Penilaian
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @if($jumlahNilai == 0)
    <div class="bg-amber-50 border border-amber-200 text-amber-700 px-5 py-4 rounded-xl text-sm">
        Belum ada penilaian untuk periode ini. Klik <span class="font-semibold">Tambah Penilaian</span> untuk mengisi.
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <p class="text-sm text-slate-500 font-medium">
                <span class="font-bold text-slate-700">{{ count($karyawan) }}</span> karyawan
                &middot; <span class="font-bold text-slate-700">{{ $jumlahNilai }}</span> nilai terisi
                &middot; Periode <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y') }}</span>
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                        @foreach($kriteria as $kr)
                        <th class="text-center px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $kr->nama_kriteria }}</th>
                        @endforeach
                        <th class="text-center px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($karyawan as $k)
                    <tr>
                        <td class="px-6 py-4 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-7 h-7 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($k->nama_karyawan, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-slate-800">{{ $k->nama_karyawan }}</span>
                            </div>
                        </td>
                        @foreach($kriteria as $kr)
                        @php $n = $nilai[$k->id][$kr->id] ?? null; @endphp
                        <td class="px-6 py-4 text-center">
                            @if($n === null)
                                <span class="text-slate-300">&mdash;</span>
                            @else
                                <span class="text-lg font-bold text-slate-800">{{ $n }}</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center">
                                <a href="{{ route('penilaian.create', ['periode' => $periode, 'karyawan_id' => $k->id]) }}"
                                    class="inline-flex items-center gap-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-amber-200 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Isi / Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ 3 + count($kriteria) }}" class="px-6 py-16 text-center text-slate-400">Belum ada data karyawan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</x-app-layout>
