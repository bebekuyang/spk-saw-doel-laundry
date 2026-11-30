```blade id="fyudrp"
<x-app-layout>

<div class="p-6">

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-6">
            Edit Data Kriteria
        </h1>

        @if ($errors->any())

            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('kriteria.update', $kriteria->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Kode Kriteria
                </label>

                <input type="text"
                    name="kode_kriteria"
                    value="{{ $kriteria->kode_kriteria }}"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Nama Kriteria
                </label>

                <input type="text"
                    name="nama_kriteria"
                    value="{{ $kriteria->nama_kriteria }}"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300">

            </div>

            <div class="mb-4">

                <label class="block mb-2 font-semibold">
                    Bobot
                </label>

                <input type="number"
                    step="0.01"
                    name="bobot"
                    value="{{ $kriteria->bobot }}"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300">

            </div>

            <div class="mb-6">

                <label class="block mb-2 font-semibold">
                    Atribut
                </label>

                <select name="atribut"
                    class="w-full border rounded-lg p-3 focus:ring focus:ring-blue-300">

                    <option value="Benefit"
                        {{ $kriteria->atribut == 'Benefit' ? 'selected' : '' }}>

                        Benefit

                    </option>

                    <option value="Cost"
                        {{ $kriteria->atribut == 'Cost' ? 'selected' : '' }}>

                        Cost

                    </option>

                </select>

            </div>

            <div class="flex gap-3">

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">

                    Update Data

                </button>

                <a href="{{ route('kriteria.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

</x-app-layout>
```
