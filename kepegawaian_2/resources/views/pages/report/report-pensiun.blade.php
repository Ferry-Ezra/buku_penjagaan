<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan Pensiun</title>
    <style>
        .line-title {
            border: 0;
            border-top: 3px solid #000;
            margin: 10px 0 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }

        .table-bordered th {
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }

        .table-bordered td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .table-bordered tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .table-bordered tr:hover {
            background-color: #e2e6ea;
            transition: background-color 0.3s ease-in-out;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .header-dinas {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            line-height: 1.6;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<img src="{{ public_path('assets/compiled/jpg/kominfo.jpg') }}" style="position: absolute; width: 60px; height: auto;">

<table>
  <tr>
    <td class="header-dinas">
      DINAS KOMUNIKASI DAN INFORMATIKA<br>
      PEMERINTAH DAERAH KABUPATEN MALANG
    </td>
  </tr>
</table>

    <hr class="line-title">

    <p class="title">
        LAPORAN DATA PENSIUN
    </p>

    <table class="table-bordered">
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Golongan Ruang</th>
            <th>TMT Pensiun</th>
        </tr>
        @foreach ($pensiun as $item)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td style="text-align: center;">{{ $item->eselon->nip }}</td>
                <td style="text-align: center;">{{ $item->eselon->nama }}</td>
                <td style="text-align: center;">{{ $item->golongan }}</td>
                <td style="text-align: center;">{{ $item->eselon->tanggal_pensiun }}</td>
            </tr>
        @endforeach
    </table>


</body>

</html>