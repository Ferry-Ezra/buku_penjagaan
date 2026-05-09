<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Mutasi</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            margin: 0;
            padding: 20px;
            background-color: #fff;
        }

        .kop-surat {
            text-align: center;
            margin-bottom: 20px;
        }

        .kop-surat img {
            width: 100px;
            height: auto;
        }

        .kop-surat h2,
        .kop-surat h3,
        .kop-surat p {
            margin: 5px 0;
        }

        .line {
            border-top: 2px solid black;
            margin-top: 10px;
        }

        h2 {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid black;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            width: 30%;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature p {
            margin-bottom: 60px;
        }

        .signature .name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <img src="{{ public_path('assets/compiled/jpg/kominfo.jpg') }}" alt="Logo Instansi">
        <h2>PEMERINTAH KABUPATEN MALANG</h2>
        <h3>DINAS KOMUNIKASI DAN INFORMATIKA KABUPATEN MALANG</h3>
        <p>Jl. Agus Salim, Kiduldalem, Kec. Klojen, Kota Malang, Jawa Timur 65143</p>
        <p>Email: kominfo.malangkab.go.id | Telp: (0341) 408788</p>
        <div class="line"></div>
    </div>

    <h2>LAPORAN MUTASI</h2>

    <table>
        <tr>
            <th>NIP</th>
            <td>{{ $mutasi->eselon->nip }}</td>
        </tr>
        <tr>
            <th>Nama Pegawai</th>
            <td>{{ $mutasi->eselon->nama }}</td>
        </tr>
        <tr>
            <th>Golongan Lama</th>
            <td>{{ $mutasi->golongan }}</td>
        </tr>
        <tr>
            <th>Jabatan Lama</th>
            <td>{{ $mutasi->jabatan }}</td>
        </tr>
        <tr>
            <th>Gaji Pokok Lama</th>
            <td>{{ $mutasi->gaji_pokok }}</td>
        </tr>
        <tr>
            <th>Tempat Tugas Lama</th>
            <td>{{ $mutasi->tempat_tugas }}</td>
        </tr>
        <!-- <tr>
            <th>Golongan Baru</th>
            <td>{{ $mutasi->golongan_baru }}</td>
        </tr> -->
        <tr>
            <th>Tanggal SK Baru</th>
            <td>{{ \Carbon\Carbon::parse($mutasi->tanggal_sk)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai Terhitung</th>
            <td>{{ $mutasi->tmt }}</td>
        </tr>
        <!-- <tr>
            <th>Jabatan Baru</th>
            <td>{{ $mutasi->jabatan_baru}}</td>
        </tr> -->
        <tr>
            <th>Tempat Tugas Baru</th>
            <td>{{ $mutasi->tempat_tugas }}</td>
        </tr>
        <tr>
            <th>Pejabat Berwenang</th>
            <td>{{ $mutasi->pejabat }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $mutasi->keterangan }}</td>
        </tr>
    </table>

    <div class="signature">
        <p>Malang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
        <br><br>
        <p>........................................... </p>
    </div>

</body>

</html>