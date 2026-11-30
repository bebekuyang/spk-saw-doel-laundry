# SPK Karyawan Terbaik Doel Laundry (Metode SAW)

Sistem Pendukung Keputusan (SPK) untuk menentukan peringkat karyawan di Doel Laundry menggunakan metode **Simple Additive Weighting (SAW)**. Dibangun dengan Laravel.

## Fitur

- Login dengan pembagian peran (admin dan karyawan)
- Manajemen data karyawan
- Manajemen kriteria dan bobot penilaian
- Input penilaian karyawan per kriteria
- Perhitungan SAW otomatis (normalisasi matriks dan nilai preferensi)
- Halaman perhitungan dan ranking karyawan
- Dashboard karyawan untuk melihat profil dan peringkat sendiri
- Cetak laporan hasil ranking ke PDF

## Teknologi

- PHP dan Laravel
- MySQL
- Tailwind CSS dan Vite
- Blade

## Cara Install

1. Clone repository

    ```bash
    git clone https://github.com/bebekuyang/spk-saw-doel-laundry.git
    cd spk-saw-doel-laundry
    ```

2. Install dependency

    ```bash
    composer install
    npm install
    ```

3. Salin file environment dan generate key

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Atur koneksi database di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu buat database kosong dengan nama yang sama.

5. Jalankan migrasi dan seeder

    ```bash
    php artisan migrate --seed
    ```

6. Jalankan aplikasi

    ```bash
    npm run dev
    php artisan serve
    ```

    Buka `http://127.0.0.1:8000` di browser.

## Akun Demo

Akun bawaan dibuat lewat seeder (`database/seeders/DoelLaundryUserSeeder.php`).

## Metode SAW

1. Tentukan kriteria beserta bobot dan jenisnya (benefit atau cost)
2. Isi nilai tiap alternatif (karyawan) pada setiap kriteria
3. Normalisasi matriks keputusan
4. Kalikan hasil normalisasi dengan bobot kriteria
5. Jumlahkan hasilnya untuk mendapatkan nilai preferensi, lalu urutkan dari yang tertinggi

## Author

Muhammad Faqih Sulaeman: [github.com/bebekuyang](https://github.com/bebekuyang)
