<x-app-layout>

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-stone-800">Ranking Karyawan SAW</h1>
            <p class="text-sm text-stone-500 mt-1">Hasil perhitungan Simple Additive Weighting</p>
        </div>
        <span class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 text-xs font-semibold px-4 py-2 rounded-full border border-orange-200">
            Metode SAW
        </span>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Podium Top 3 --}}
    @if(count($hasil) >= 3)
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 text-center flex flex-col items-center mt-8">
            <div class="text-3xl mb-3">🥈</div>
            <p class="font-bold text-stone-800 text-sm">{{ $hasil[1]->nama }}</p>
            <p class="text-xs text-stone-500 mt-1">Ranking #2</p>
            <p class="text-xl font-extrabold text-stone-700 mt-2">{{ number_format($hasil[1]->hasil_akhir, 4) }}</p>
        </div>
        <div class="bg-gradient-to-b from-yellow-400 to-amber-500 rounded-2xl shadow-lg p-6 text-center flex flex-col items-center -mt-2">
            <div class="text-4xl mb-3">🥇</div>
            <p class="font-bold text-white text-sm">{{ $hasil[0]->nama }}</p>
            <p class="text-xs text-yellow-100 mt-1">Karyawan Terbaik</p>
            <p class="text-2xl font-extrabold text-white mt-2">{{ number_format($hasil[0]->hasil_akhir, 4) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-stone-100 shadow-sm p-6 text-center flex flex-col items-center mt-8">
            <div class="text-3xl mb-3">🥉</div>
            <p class="font-bold text-stone-800 text-sm">{{ $hasil[2]->nama }}</p>
            <p class="text-xs text-stone-500 mt-1">Ranking #3</p>
            <p class="text-xl font-extrabold text-stone-700 mt-2">{{ number_format($hasil[2]->hasil_akhir, 4) }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100">
            <p class="text-sm text-stone-500 font-medium">Semua hasil perhitungan SAW</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100">
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Ranking</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Nama Karyawan</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Nilai Akhir SAW</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($hasil as $item)
                    <tr class="hover:bg-stone-50/70 transition-colors duration-150 {{ $loop->iteration == 1 ? 'bg-yellow-50/50' : '' }}">
                        <td class="px-6 py-4">
                            @if($loop->iteration == 1) <span class="text-xl">🥇</span>
                            @elseif($loop->iteration == 2) <span class="text-xl">🥈</span>
                            @elseif($loop->iteration == 3) <span class="text-xl">🥉</span>
                            @else <span class="w-7 h-7 rounded-full bg-stone-100 text-stone-600 inline-flex items-center justify-center text-xs font-bold">{{ $loop->iteration }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $loop->iteration == 1 ? 'bg-yellow-100 text-yellow-700' : 'bg-orange-100 text-orange-700' }}">
                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-stone-800">{{ $item->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-lg font-extrabold {{ $loop->iteration == 1 ? 'text-yellow-600' : 'text-orange-600' }}">
                                {{ number_format($item->hasil_akhir, 4) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($loop->iteration == 1)
                                <span class="bg-yellow-50 text-yellow-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-yellow-200">⭐ Karyawan Terbaik</span>
                            @else
                                <span class="bg-stone-50 text-stone-600 text-xs font-semibold px-3 py-1.5 rounded-full border border-stone-200">Kandidat</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('ranking.edit', $item->id) }}"
                                    class="inline-flex items-center gap-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold px-3.5 py-2 rounded-lg border border-amber-200 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('ranking.destroy', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus ranking ini?')"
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

</x-app-layout>