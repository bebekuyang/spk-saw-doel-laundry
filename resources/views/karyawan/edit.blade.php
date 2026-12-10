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
                        @if($karyawan->foto)
                            <img id="foto-preview" src="{{ Storage::url($karyawan->foto) }}"
                                class="block w-24 h-24 object-cover rounded mb-2" alt="Foto karyawan">
                        @else
                            <img id="foto-preview"
                                class="hidden w-24 h-24 object-cover rounded mb-2" alt="Pratinjau foto">
                        @endif
                        <input type="file"
                            name="foto"
                            id="foto-input"
                            accept="image/png,image/jpeg"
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

    <script>
    document.getElementById('foto-input').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('foto-preview');

        if (!file) { preview.classList.add('hidden'); return; }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
    </script>

</x-app-layout>