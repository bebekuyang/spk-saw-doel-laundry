<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Karyawan
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto">

            <div class="bg-white shadow rounded p-6">

                <form action="{{ route('karyawan.update', $karyawan->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Kode Karyawan</label>
                        <input type="text"
                            name="kode_karyawan"
                            value="{{ $karyawan->kode_karyawan }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Nama Karyawan</label>
                        <input type="text"
                            name="nama_karyawan"
                            value="{{ $karyawan->nama_karyawan }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Jabatan</label>
                        <input type="text"
                            name="jabatan"
                            value="{{ $karyawan->jabatan }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Alamat</label>
                        <textarea name="alamat"
                            class="w-full border rounded p-2">{{ $karyawan->alamat }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label>No HP</label>
                        <input type="text"
                            name="no_hp"
                            value="{{ $karyawan->no_hp }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Foto</label>
                        <input type="file"
                            name="foto"
                            class="w-full border rounded p-2">
                    </div>

                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded">
                        Simpan Perubahan
                    </button>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>