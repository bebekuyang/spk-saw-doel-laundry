<x-app-layout>

<div class="p-6">

    <div class="bg-white shadow-lg rounded-2xl p-6 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">
            Edit Penilaian
        </h1>

        <form action="{{ route('penilaian.update', $penilaian->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            @if($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
                {{ $errors->first() }}
            </div>
            @endif

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Karyawan
                </label>

                <select name="karyawan_id"
                    class="w-full border rounded-lg p-3">

                    @foreach($karyawan as $item)

                        <option value="{{ $item->id }}"
                            {{ $penilaian->karyawan_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_karyawan }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Kriteria
                </label>

                <select name="kriteria_id"
                    class="w-full border rounded-lg p-3">

                    @foreach($kriteria as $item)

                        <option value="{{ $item->id }}"
                            {{ $penilaian->kriteria_id == $item->id ? 'selected' : '' }}>

                            {{ $item->nama_kriteria }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Periode
                </label>

                <input type="month"
                    name="periode"
                    value="{{ old('periode', $penilaian->periode) }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Nilai
                </label>

                <input type="number"
                    name="nilai"
                    value="{{ $penilaian->nilai }}"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="flex gap-3">

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                    Update

                </button>

                <a href="{{ route('penilaian.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</x-app-layout>
