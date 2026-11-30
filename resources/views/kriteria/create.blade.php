<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Tambah Kriteria
    </h1>

    <form action="{{ route('kriteria.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Kode Kriteria</label>
            <input type="text"
                   name="kode_kriteria"
                   class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Nama Kriteria</label>
            <input type="text"
                   name="nama_kriteria"
                   class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Bobot</label>
            <input type="number"
                   name="bobot"
                   class="border w-full p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Atribut</label>

            <select name="atribut"
                    class="border w-full p-2 rounded">

                <option value="benefit">
                    Benefit
                </option>

                <option value="cost">
                    Cost
                </option>

            </select>
        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</x-app-layout>