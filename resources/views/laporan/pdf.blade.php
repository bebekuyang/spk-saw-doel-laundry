<!DOCTYPE html>
<html>
<head>

    <title>Laporan Ranking SAW</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:10px;
            text-align:center;
        }

    </style>

</head>
<body>

    <h2 align="center">
        Laporan Ranking Karyawan Terbaik
    </h2>

    <table>

        <tr>

            <th>Ranking</th>
            <th>Nama Karyawan</th>
            <th>Nilai Preferensi</th>

        </tr>

        @foreach($hasil as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item['nama'] }}</td>

            <td>{{ $item['nilai'] }}</td>

        </tr>

        @endforeach

    </table>

</body>
</html>