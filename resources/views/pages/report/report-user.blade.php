<!DOCTYPE html>
<html>

<head>
    <title>Laporan Kenaikan Pangkat Pegawai</title>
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

    <h2>LAPORAN PANGKAT</h2>

    <table>
        <tr>
            <th>NIP</th>
            <td>{{ $pangkat->eselon->nip }}</td>
        </tr>
        <tr>
            <th>Nama Pegawai</th>
            <td>{{ $pangkat->eselon->nama }}</td>
        </tr>
        <tr>
            <th>Golongan</th>
            <td>{{ $pangkat->golongan_lama }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai Terhitung</th>
            <td>{{ $pangkat->tmt_lama }}</td>
        </tr>
        <tr>
            <th>Jabatan Lama</th>
            <td>{{ $pangkat->jabatan_lama }}</td>
        </tr>
        <tr>
            <th>No Surat Diusulkan</th>
            <td>{{ $pangkat->no_surat_usulan }}</td>
        </tr>
        <tr>
            <th>Tanggal No. Diusulkan</th>
            <td>{{ $pangkat->tanggal_surat_usulan }}</td>
        </tr>
        <tr>
            <th>Tanggal Realisasi</th>
            <td>{{ $pangkat->tanggal_surat_realisasi }}</td>
        </tr>
        <tr>
            <th> No Surat Realisasi</th>
            <td>{{ $pangkat->no_surat_realisasi }}</td>
        </tr>
        <tr>
            <th>TMT Realisasi</th>
            <td>{{ $pangkat->tmt_realisasi}}</td>
        </tr>
        <tr>
            <th>Golongan Realisasi</th>
            <td>{{ $pangkat->golongan_realisasi }}</td>
        </tr>
        <tr>
            <th>Gaji Pokok Realisasi</th>
            <td>{{ $pangkat->gaji_pokok_realisasi }}</td>
        </tr>
        <tr>
            <th>Masa Kerja</th>
            <td>{{ $pangkat->masa_kerja_thn_lama }} tahun {{ $pangkat->masa_kerja_bln_lama }} bulan </td>
        </tr>
        <tr>
            <th>Jabatan Realisasi</th>
            <td>{{ $pangkat->jabatan_realisasi }}</td>
        </tr>
        <tr>
            <th>Unit Kerja Realisasi</th>
            <td>{{ $pangkat->unit_kerja_realisasi }}</td>
        </tr>
        <tr>
            <th>Pejabat Berwenang</th>
            <td>{{ $pangkat->pejabat }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $pangkat->keterangan }}</td>
        </tr>
    </table>
    <div class="signature">
        <p>Malang, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
        <br><br>
        <p>........................................... </p>
    </div>




</body>

</html>