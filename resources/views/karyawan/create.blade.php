<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <title>Tambah Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Tambah Karyawan</h2>

    <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Kode Karyawan</label>
            <input type="text" name="kode_karyawan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Nama Karyawan</label>
            <input type="text" name="nama_karyawan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control">
        </div>

        <div class="mb-3">
            <label>Foto Karyawan</label>
            <input type="file" name="foto" id="foto-input" accept="image/png,image/jpeg" class="form-control">
            <img id="foto-preview" class="mt-3 rounded d-none" style="width: 140px; height: 140px; object-fit: cover;" alt="Pratinjau foto">
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

    </form>

</div>

<script>
document.getElementById('foto-input').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const preview = document.getElementById('foto-preview');

    if (!file) { preview.classList.add('d-none'); return; }

    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
});
</script>

</body>
</html>