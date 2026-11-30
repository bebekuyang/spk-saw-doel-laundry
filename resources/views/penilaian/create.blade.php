<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Tambah Penilaian
    </h1>

    <form action="{{ route('penilaian.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label>Karyawan</label>

            <select name="karyawan_id"
                    class="border w-full p-2 rounded">

                @foreach($karyawan as $item)

                <option value="{{ $item->id }}">
                    {{ $item->nama_karyawan }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label>Kriteria</label>

            <select name="kriteria_id"
                    class="border w-full p-2 rounded">

                @foreach($kriteria as $item)

                <option value="{{ $item->id }}">
                    {{ $item->nama_kriteria }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label>Nilai</label>

            <input type="number"
                   name="nilai"
                   class="border w-full p-2 rounded">

        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</x-app-layout>