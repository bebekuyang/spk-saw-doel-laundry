<x-app-layout>

@php
    $totalBobot = $kriteria->sum('bobot');
    $bobotPas = abs($totalBobot - 100) < 0.0001;
@endphp

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-stone-800">Data Kriteria</h1>
            <p class="text-sm text-stone-500 mt-1">Kelola bobot dan atribut kriteria penilaian SAW</p>
        </div>
        <a href="{{ route('kriteria.create') }}"
            class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kriteria
        </a>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @if(count($kriteria) > 0)
        @if($bobotPas)
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3 rounded-xl text-sm">
            <span class="font-bold">Total bobot {{ $totalBobot + 0 }}%</span>
            <span>Bobot sudah pas 100%.</span>
        </div>
        @else
        <div class="flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-5 py-3 rounded-xl text-sm">
            <span class="font-bold">Total bobot {{ round($totalBobot, 2) + 0 }}%</span>
            <span>Belum 100%. Perhitungan tetap berjalan karena bobot dinormalisasi, tetapi sebaiknya total dibuat 100%.</span>
        </div>
        @endif
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100">
            <p class="text-sm text-stone-500 font-medium">Total <span class="font-bold text-stone-700">{{ count($kriteria) }}</span> kriteria terdaftar</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Kode</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Nama Kriteria</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Bobot</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Atribut</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @forelse($kriteria as $item)
                    <tr class="hover:bg-stone-50/70 transition-colors duration-150">
                        <td class="px-6 py-4 text-stone-400 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-stone-100 text-stone-700 text-xs font-mono font-semibold px-2.5 py-1 rounded-lg">{{ $item->kode_kriteria }}</span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-stone-800">{{ $item->nama_kriteria }}</td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center justify-center min-w-[52px] bg-orange-50 text-orange-700 text-sm font-bold px-3 py-1.5 rounded-lg border border-orange-100">
                                {{ $item->bobot }}%
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if(strtolower($item->atribut) == 'benefit')
                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-emerald-200">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Benefit
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-red-200">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Cost
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('kriteria.edit', $item->id) }}"
                                    class="inline-flex items-center gap-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-amber-200 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus kriteria ini?')"
                                        class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-red-200 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-stone-400">Belum ada data kriteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</x-app-layout>