<x-app-layout>

<div class="p-6">

    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">
            Input Penilaian
        </h1>

        @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            {{ $errors->first() }}
        </div>
        @endif

        {{-- Pilih periode & karyawan --}}
        <form method="GET" action="{{ route('penilaian.create') }}"
            class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 pb-8 border-b border-slate-100">

            <div>

                <label class="block mb-2 font-semibold">Periode</label>

                <input type="month"
                    name="periode"
                    value="{{ $periode }}"
                    onchange="this.form.submit()"
                    class="w-full border border-slate-200 rounded-lg px-4 py-3">

            </div>

            <div>

                <label class="block mb-2 font-semibold">Karyawan</label>

                <select name="karyawan_id"
                    onchange="this.form.submit()"
                    class="w-full border border-slate-200 rounded-lg px-4 py-3">

                    @foreach($karyawan as $item)

                    <option value="{{ $item->id }}" @selected($item->id == $karyawanTerpilih)>
                        {{ $item->nama_karyawan }}
                    </option>

                    @endforeach

                </select>

            </div>

        </form>

        @if($karyawan->isEmpty() || $kriteria->isEmpty())

            <div class="bg-amber-50 text-amber-700 border border-amber-200 rounded-lg p-4 text-sm">
                Data karyawan atau kriteria belum ada, jadi penilaian belum bisa diinput.
            </div>

        @else

        {{-- Semua kriteria sekaligus untuk 1 karyawan --}}
        <form action="{{ route('penilaian.store') }}" method="POST">

            @csrf

            <input type="hidden" name="karyawan_id" value="{{ $karyawanTerpilih }}">
            <input type="hidden" name="periode" value="{{ $periode }}">

            <div class="space-y-5">

                @foreach($kriteria as $kr)

                <div class="flex items-center justify-between gap-6 rounded-xl border border-slate-100 bg-slate-50/60 px-5 py-4">

                    <div class="min-w-0">

                        <p class="font-semibold text-slate-800">{{ $kr->nama_kriteria }}</p>

                        <p class="text-xs text-slate-400 mt-1">
                            {{ $kr->kode_kriteria }} &middot; bobot {{ $kr->bobot }} &middot; {{ ucfirst($kr->atribut) }}
                        </p>

                    </div>

                    <input type="number"
                        step="any"
                        name="nilai[{{ $kr->id }}]"
                        value="{{ old('nilai.' . $kr->id, $nilai[$kr->id] ?? '') }}"
                        placeholder="0"
                        class="w-32 sm:w-40 shrink-0 text-center text-lg font-semibold border border-slate-200 rounded-lg px-4 py-3 bg-white focus:border-blue-400 focus:outline-none">

                </div>

                @endforeach

            </div>

            <div class="flex gap-3 mt-8">

                <button type="submit"
                    class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg">

                    Simpan Semua

                </button>

                <a href="{{ route('penilaian.index', ['periode' => $periode]) }}"
                    class="bg-gray-500 text-white font-semibold px-6 py-3 rounded-lg">

                    Kembali

                </a>

            </div>

        </form>

        <p class="text-xs text-slate-400 mt-4">
            Nilai yang sudah pernah diisi otomatis tampil di sini dan akan diperbarui jika disimpan ulang.
            Kosongkan kolom jika tidak ingin mengubah nilai kriteria tersebut.
        </p>

        @endif

    </div>

</div>

</x-app-layout>
