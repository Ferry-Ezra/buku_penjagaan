<!DOCTYPE html>
<html>

<head>
    <title>Laporan Gaji Pegawai</title>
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

    <h2>LAPORAN GAJI</h2>

    <table>
   
        <tr>
            <th>NIP</th>
            <td>{{ $gaji->eselon->nip }}</td>
        </tr>
        <tr>
            <th>Nama Pegawai</th>
            <td>{{ $gaji->eselon->nama }}</td>
        </tr>
        <tr>
            <th>Golongan Lama</th>
            <td>{{ $gaji->golongan_lama }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai Terhitung</th>
            <td>{{ $gaji->tmt_lama }}</td>
        </tr>
        <tr>
            <th>Gaji Pokok Lama</th>
            <td>{{ $gaji->gaji_pokok_lama }}</td>
        </tr>
        <tr>
            <th>Masa Kerja Lama</th>
            <td>{{ $gaji->masa_kerja_thn_lama }} Tahun {{ $gaji->masa_kerja_bln_lama }} bulan </td>
        </tr>
        <tr>
            <th>Jabatan Lama</th>
            <td>{{ $gaji->jabatan_lama }}</td>
        </tr>
        <tr>
            <th>Unit Kerja Lama</th>
            <td>{{ $gaji->unit_kerja_lama }}</td>
        </tr>
        <tr>
            <th>Tanggal Diusulkan</th>
            <td>{{ $gaji->tanggal_diusulkan }}</td>
        </tr>
        <tr>
            <th>No Pengusulan</th>
            <td>{{ $gaji->no_surat_diusulkan }}</td>
        </tr>
        <tr>
            <th>Tanggal Surat KGB</th>
            <td>{{ $gaji->tanggal_surat_kgb }}</td>
        </tr>
        <tr>
            <th>No Surat KGB</th>
            <td>{{ $gaji->no_surat_kgb}}</td>
        </tr>
        <tr>
            <th>TMT KGB</th>
            <td>{{ $gaji->tmt_kgb }}</td>
        </tr>
        <tr>
            <th>Golongan</th>
            <td>{{ $gaji->golongan_baru }}</td>
        </tr>
        <tr>
            <th>Gaji Pokok Baru</th>
            <td>{{ $gaji->gaji_pokok_baru }}</td>
        </tr>
        <tr>
            <th>Masa Kerja Baru</th>
            <td>{{ $gaji->masa_kerja_thn_baru }} Tahun {{ $gaji->masa_kerja_bln_baru }} bulan</td>
        </tr>
        <tr>
            <th>Jabatan Baru</th>
            <td>{{ $gaji->jabatan_baru }}</td>
        </tr>
        <tr>
            <th>Unit Kerja Baru</th>
            <td>{{ $gaji->unit_kerja_baru }}</td>
        </tr>
    </table>
    <div class="signature">
        <p>Malang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
        <br><br>
        <p>........................................... </p>
    </div>




</body>

</html>