@php
    $terbaik = $hasil[0] ?? null;
    $tanggal = \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y');
    $labelPeriode = \Carbon\Carbon::createFromFormat('Y-m', $periode)->locale('id')->translatedFormat('F Y');
    $warna = [1 => '#fef3c7', 2 => '#e5e7eb', 3 => '#fde4cf'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Ranking Karyawan Terbaik</title>

    <style>
        @page {
            margin: 40px 45px 60px 45px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
        }

        .header {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 10px;
        }

        .header td {
            border: none;
            padding: 0 0 10px 0;
            text-align: left;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .brand-sub {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .tanggal {
            text-align: right !important;
            font-size: 11px;
            color: #6b7280;
        }

        .judul {
            text-align: center;
            margin: 26px 0 4px 0;
            font-size: 17px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .subjudul {
            text-align: center;
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 22px;
        }

        .terbaik {
            width: 100%;
            border-collapse: collapse;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            margin-bottom: 22px;
        }

        .terbaik td {
            border: none;
            padding: 12px 16px;
        }

        .terbaik .label {
            font-size: 10px;
            color: #1d4ed8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .terbaik .nama {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 3px;
        }

        .terbaik .skor {
            text-align: right;
        }

        .terbaik .skor .angka {
            font-size: 22px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .terbaik .skor .ket {
            font-size: 10px;
            color: #6b7280;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #1e3a8a;
            color: #ffffff;
            padding: 10px 8px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #1e3a8a;
        }

        table.data td {
            padding: 9px 8px;
            border: 1px solid #d1d5db;
            text-align: center;
        }

        table.data td.kiri {
            text-align: left;
            padding-left: 14px;
        }

        .zebra {
            background: #f9fafb;
        }

        .bold {
            font-weight: bold;
        }

        .catatan {
            margin-top: 18px;
            font-size: 10px;
            color: #6b7280;
            line-height: 1.5;
        }

        .ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
        }

        .ttd td {
            border: none;
            padding: 0;
        }

        .ttd .kolom {
            width: 40%;
            text-align: center;
            font-size: 12px;
        }

        .ttd .garis {
            margin-top: 60px;
            border-top: 1px solid #111827;
            padding-top: 4px;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -35px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    <table class="header">
        <tr>
            <td>
                <div class="brand">Doel Laundry</div>
                <div class="brand-sub">Sistem Pendukung Keputusan Karyawan Terbaik</div>
            </td>
            <td class="tanggal">
                Dicetak pada<br>
                <strong>{{ $tanggal }}</strong>
            </td>
        </tr>
    </table>

    <div class="judul">Laporan Ranking Karyawan Terbaik</div>
    <div class="subjudul">Perhitungan menggunakan metode Simple Additive Weighting (SAW) &middot; Periode {{ $labelPeriode }}</div>

    @if($terbaik)
        <table class="terbaik">
            <tr>
                <td>
                    <div class="label">Karyawan Terbaik</div>
                    <div class="nama">{{ $terbaik['nama'] }}</div>
                </td>
                <td class="skor">
                    <div class="angka">{{ number_format($terbaik['nilai'], 4, ',', '.') }}</div>
                    <div class="ket">Nilai Preferensi</div>
                </td>
            </tr>
        </table>
    @endif

    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%;">Ranking</th>
                <th>Nama Karyawan</th>
                <th style="width: 22%;">Nilai Preferensi</th>
                <th style="width: 24%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasil as $item)
                @php
                    $rank = $loop->iteration;
                    $bg = $warna[$rank] ?? ($rank % 2 == 0 ? '#f9fafb' : '#ffffff');
                @endphp
                <tr style="background: {{ $bg }};">
                    <td class="bold">{{ $rank }}</td>
                    <td class="kiri {{ $rank <= 3 ? 'bold' : '' }}">{{ $item['nama'] }}</td>
                    <td>{{ number_format($item['nilai'], 4, ',', '.') }}</td>
                    <td>
                        @if($rank == 1)
                            <span class="bold" style="color: #92400e;">Karyawan Terbaik</span>
                        @elseif($rank <= 3)
                            Peringkat {{ $rank }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="catatan">
        Catatan: nilai preferensi diperoleh dari penjumlahan hasil normalisasi
        nilai setiap kriteria yang dikalikan dengan bobot kriteria. Semakin besar
        nilai preferensi, semakin tinggi peringkat karyawan.
    </div>

    <table class="ttd">
        <tr>
            <td></td>
            <td class="kolom">
                Mengetahui,<br>
                Pemilik Doel Laundry
                <div class="garis">( ............................. )</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Laporan ini dihasilkan otomatis oleh Sistem SPK Doel Laundry &middot; {{ $tanggal }}
    </div>

</body>
</html>