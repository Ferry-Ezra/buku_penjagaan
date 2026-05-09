@extends('layouts.admin')

@section('title', 'Kepegawaian Dashboard')

@section('heading', 'Pangkat')

@section('content')
<section>
    <div class="d-flex align-items-center justify-content-between">
        {{-- Button Trigger Modal --}}
        <button class="btn btn-primary mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modal">
            Tambah Data
        </button>

        {{-- Button Report --}}
        <button class="btn btn-success mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
            onclick="location.href='{{ route('pangkat.report') }}'"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 16 16">
                <path
                    d="M5.523 12.424q.21-.124.459-.238a8 8 0 0 1-.45.606c-.28.337-.498.516-.635.572l-.035.012a.3.3 0 0 1-.026-.044c-.056-.11-.054-.216.04-.36.106-.165.319-.354.647-.548m2.455-1.647q-.178.037-.356.078a21 21 0 0 0 .5-1.05 12 12 0 0 0 .51.858q-.326.048-.654.114m2.525.939a4 4 0 0 1-.435-.41q.344.007.612.054c.317.057.466.147.518.209a.1.1 0 0 1 .026.064.44.44 0 0 1-.06.2.3.3 0 0 1-.094.124.1.1 0 0 1-.069.015c-.09-.003-.258-.066-.498-.256M8.278 6.97c-.04.244-.108.524-.2.829a5 5 0 0 1-.089-.346c-.076-.353-.087-.63-.046-.822.038-.177.11-.248.196-.283a.5.5 0 0 1 .145-.04c.013.03.028.092.032.198q.008.183-.038.465z" />
                <path fill-rule="evenodd"
                    d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2zM4.165 13.668c.09.18.23.343.438.419.207.075.412.04.58-.03.318-.13.635-.436.926-.786.333-.401.683-.927 1.021-1.51a11.7 11.7 0 0 1 1.997-.406c.3.383.61.713.91.95.28.22.603.403.934.417a.86.86 0 0 0 .51-.138c.155-.101.27-.247.354-.416.09-.181.145-.37.138-.563a.84.84 0 0 0-.2-.518c-.226-.27-.596-.4-.96-.465a5.8 5.8 0 0 0-1.335-.05 11 11 0 0 1-.98-1.686c.25-.66.437-1.284.52-1.794.036-.218.055-.426.048-.614a1.24 1.24 0 0 0-.127-.538.7.7 0 0 0-.477-.365c-.202-.043-.41 0-.601.077-.377.15-.576.47-.651.823-.073.34-.04.736.046 1.136.088.406.238.848.43 1.295a20 20 0 0 1-1.062 2.227 7.7 7.7 0 0 0-1.482.645c-.37.22-.699.48-.897.787-.21.326-.275.714-.08 1.103" />
            </svg>
            Report Data
        </button>
    </div>

    <form class="d-flex">
    <input type="text" name="search" class="form-control" placeholder="Cari NIP atau Nama..." id="search-input">
    </form>

    {{-- Table --}}
    <div class="col-12 mt-3">
        <div class="card-body p-0">
            <div class="table-responsive ">
                <table class="table table-md table-striped">
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Golongan</th>
                        <th>Jabatan</th>
                        <th>Action</th>
                    </tr>
                    @forelse ($pangkat as $item)
                    <tr>
                        <td>{{ $item->eselon->nip }}</td>
                        <td>{{ $item->eselon->nama }}</td>
                        <td>{{ $item->golongan_lama }}</td>
                        <td>{{ $item->jabatan_lama }}</td>
                        <td class="d-flex  align-items-center gap-2">
                        <a href="{{ route('pangkat.reportUser', $item->id) }}" class="btn btn-danger">
                                     <i class="bi bi-file-earmark-pdf text-white"></i></a>
                        <a href="" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detail{{ $item->id }}"><i
                                    class="bi bi-eye text-white"></i></a>
                        <a href="" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#edit{{ $item->id }}"><i
                                    class="bi bi-pencil-square text-white"></i></a>
                        <form action="{{ route('pangkat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash-fill text-white"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                        <td colspan="5" align="center">Tidak Ada Data</td>
                    @endforelse
                </table>
            </div>
        </div>
    </div>

    {{-- Showing Modal --}}
    <div class="modal fade modal-borderless modal-lg" id="modal" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content p-3 ober" style="max-height: 90vh; overflow-y: auto;">
                <form action="{{ route('pangkat.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-title">Tambah Data</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                    <select class="form-select select2" id="eselonId" name="eselonId" required>
                                        <option value="">-- Pilih NIP Pegawai --</option>
                                        @foreach ($eselon as $item)
                                        <option value="{{ $item->id }}">{{ $item->nip }} - {{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="golongan_lama" class="fw-medium mb-2">Golongan</label>
                                    <input type="text" class="form-control" name="golongan_lama" id="golongan_lama" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                    <input type="date" class="form-control" id="tmt_lama" name="tmt_lama" required>
                                </div>
                                <div class="form-group">
                                    <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                    <input type="number" class="form-control" id="gaji_pokok_lama"
                                        name="gaji_pokok_lama" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" class="form-control" id="masa_kerja_thn_lama"
                                            name="masa_kerja_thn_lama" required min="1" placeholder="Tahun">
                                        <input type="number" class="form-control" id="masa_kerja_bln_lama"
                                            name="masa_kerja_bln_lama" required min="1" placeholder="Bulan">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan_lama" class="fw-medium mb-2">Jabatan Lama</label>
                                    <input type="text" class="form-control" id="jabatan_lama" name="jabatan_lama"
                                        required placeholder="Masukkan Jabatan">
                                </div>
                                <div class="form-group">
                                    <label for="unit_kerja_lama" class="fw-medium mb-2">Unit Kerja Lama</label>
                                    <input type="text" class="form-control" id="unit_kerja_lama" name="unit_kerja_lama"
                                        required placeholder="Masukkan Unit Kerja">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_surat_usulan" class="fw-medium mb-2">No Surat Diusulkan</label>
                                    <input type="text" class="form-control" id="no_surat_usulan" name="no_surat_usulan"
                                        required placeholder="Masukkan No Surat Usulan">
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_surat_usulan" class="fw-medium mb-2">Tanggal No.
                                        Diusulkan</label>
                                    <input type="date" class="form-control" id="tanggal_surat_usulan"
                                        name="tanggal_surat_usulan" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tanggal_surat_realisasi" class="fw-medium mb-2">Tanggal
                                        Realisasi</label>
                                    <input type="date" class="form-control" id="tanggal_surat_realisasi"
                                        name="tanggal_surat_realisasi" required>
                                </div>
                                <div class="form-group">
                                    <label for="no_surat_realisasi" class="fw-medium mb-2">No Surat Realisasi</label>
                                    <input type="text" class="form-control" id="no_surat_realisasi"
                                        name="no_surat_realisasi" required placeholder="Masukkan Unit Kerja">
                                </div>
                                <div class="form-group">
                                    <label for="tmt_realisasi" class="fw-medium mb-2">TMT Realisasi</label>
                                    <input type="date" class="form-control" id="tmt_realisasi" name="tmt_realisasi"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="golongan_realisasi" class="fw-medium mb-2">Golongan Realisasi</label>
                                    <fieldset class="form-group">
                                        <select class="form-select" id="golongan_realisasi" name="golongan_realisasi">
                                            <option value="">--Pilih Tingkatan Golongan --</option>
                                            <option value="Golongan 1A">1A - Juru Muda</option>
                                            <option value="Golongan 1B">1B - Juru Muda Tingka I</option>
                                            <option value="Golongan 1C">1C - Juru</option>
                                            <option value="Golongan 1D">1D - Juru Tingkat I</option>
                                            <option value="Golongan 2A">2A - Pengatur Muda</option>
                                            <option value="Golongan 2B">2B - Pengatur Muda Tingka I</option>
                                            <option value="Golongan 2C">2C - Pengatur</option>
                                            <option value="Golongan 2D">2D - Pengatur Tingkat I</option>
                                            <option value="Golongan 3A">3A - Penata Muda</option>
                                            <option value="Golongan 3B">3B - Penata Muda Tingka I</option>
                                            <option value="Golongan 3C">3C - Penata</option>
                                            <option value="Golongan 3D">3D - Penata Tingkat I</option>
                                            <option value="Golongan 4A">4A - Pembina Muda</option>
                                            <option value="Golongan 4B">4B - Pembina Muda Tingka I</option>
                                            <option value="Golongan 4C">4C - Pembina</option>
                                            <option value="Golongan 4D">4D - Pembina Tingkat I</option>
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="form-group">
                                    <label for="gaji_pokok_realisasi" class="fw-medium mb-2">Gaji Pokok
                                        Realisasi</label>
                                    <input type="number" class="form-control" id="gaji_pokok_realisasi"
                                        name="gaji_pokok_realisasi" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Realisasi</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" class="form-control" id="masa_kerja_thn_realisasi"
                                            name="masa_kerja_thn_realisasi" required min="1" placeholder="Tahun">
                                        <input type="number" class="form-control" id="masa_kerja_bln_realisasi"
                                            name="masa_kerja_bln_realisasi" required min="1" placeholder="Bulan">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan_realisasi" class="fw-medium mb-2">Jabatan Realisasi</label>
                                    <input type="text" class="form-control" id="jabatan_realisasi"
                                        name="jabatan_realisasi" required placeholder="Masukkan Jabatan">
                                </div>
                                <div class="form-group">
                                    <label for="unit_kerja_realisasi" class="fw-medium mb-2">Unit Kerja
                                        Realisasi</label>
                                    <input type="text" class="form-control" id="unit_kerja_realisasi"
                                        name="unit_kerja_realisasi" required placeholder="Masukkan Unit Kerja">
                                </div>
                                <div class="form-group">
                                    <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                    <input type="text" class="form-control" id="pejabat" name="pejabat" required
                                        placeholder="Masukkan Pejabat Berwenang">
                                </div>
                                <div class="form-group">
                                    <label for="sk_pangkat" class="fw-medium mb-2">SK Pangkat</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control " name="sk_pangkat" id="sk_pangkat" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="keterangan" class="fw-medium mb-2">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3"
                                        placeholder="Masukkan Keterangan" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block ">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Showing Edit Modal --}}
    @foreach ($pangkat as $item)
    <div class="modal fade modal-borderless modal-lg" id="edit{{ $item->id }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content p-3 ober" style="max-height: 90vh; overflow-y: auto;">
                <form action="{{ route('pangkat.update', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-title">Edit Data</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                    <select class="form-select select2" id="eselonId" name="eselonId" required>
                                        <option value="">-- Pilih NIP Pegawai --</option>
                                        @foreach ($eselon as $pegawai)
                                        <option value="{{ $pegawai->id }}" @selected($pegawai->id ==
                                            $item->eselonId)>
                                            {{ $pegawai->nip }} - {{ $pegawai->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="golongan_lama" class="fw-medium mb-2">Golongan</label>
                                    <input type="text" class="form-control" name="golongan_lama" id="golongan_lama" readonly value="{{ $item->golongan_lama }}">
                                </div>
                                <div class="form-group">
                                    <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                    <input type="date" class="form-control" id="tmt_lama" name="tmt_lama" value="{{ $item->tmt_lama }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                    <input type="number" class="form-control" id="gaji_pokok_lama" value="{{ $item->gaji_pokok_lama }}"
                                        name="gaji_pokok_lama" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" class="form-control" id="masa_kerja_thn_lama"
                                            name="masa_kerja_thn_lama" required min="1" placeholder="Tahun"
                                            value="{{ $item->masa_kerja_thn_lama }}">
                                        <input type="number" class="form-control" id="masa_kerja_bln_lama"
                                            name="masa_kerja_bln_lama" required min="1" placeholder="Bulan"
                                            value="{{ $item->masa_kerja_bln_lama }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan_lama" class="fw-medium mb-2">Jabatan Lama</label>
                                    <input type="text" class="form-control" id="jabatan_lama" name="jabatan_lama"
                                        required placeholder="Masukkan Jabatan" value="{{ $item->jabatan_lama }}">
                                </div>
                                <div class="form-group">
                                    <label for="unit_kerja_lama" class="fw-medium mb-2">Unit Kerja Lama</label>
                                    <input type="text" class="form-control" id="unit_kerja_lama" name="unit_kerja_lama"
                                        required placeholder="Masukkan Unit Kerja" value="{{ $item->unit_kerja_lama }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="no_surat_usulan" class="fw-medium mb-2">No Surat Diusulkan</label>
                                    <input type="text" class="form-control" id="no_surat_usulan" name="no_surat_usulan"
                                        required placeholder="Masukkan No Surat Usulan" value="{{ $item->no_surat_usulan }}">
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_surat_usulan" class="fw-medium mb-2">Tanggal No.
                                        Diusulkan</label>
                                    <input type="date" class="form-control" id="tanggal_surat_usulan"
                                        name="tanggal_surat_usulan" required value="{{ $item->tanggal_surat_usulan }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tanggal_surat_realisasi" class="fw-medium mb-2">Tanggal
                                        Realisasi</label>
                                    <input type="date" class="form-control" id="tanggal_surat_realisasi"
                                        name="tanggal_surat_realisasi" required value="{{ $item->tanggal_surat_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="no_surat_realisasi" class="fw-medium mb-2">No Surat Realisasi</label>
                                    <input type="text" class="form-control" id="no_surat_realisasi"
                                        name="no_surat_realisasi" required placeholder="Masukkan Unit Kerja" value="{{ $item->no_surat_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="tmt_realisasi" class="fw-medium mb-2">TMT Realisasi</label>
                                    <input type="date" class="form-control" id="tmt_realisasi" name="tmt_realisasi"
                                        required value="{{ $item->tmt_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="golongan_realisasi" class="fw-medium mb-2">Golongan Realisasi</label>
                                    <fieldset class="form-group">
                                        <select class="form-select" id="golongan_realisasi" name="golongan_realisasi">
                                            <option value="">--Pilih Tingkatan Golongan --</option>
                                            <option value="Golongan 1A" @selected($item->golongan_realisasi == 'Golongan 1A')>1A - Juru Muda</option>
                                            <option value="Golongan 1B" @selected($item->golongan_realisasi == 'Golongan 1B')>1B - Juru Muda Tingka I</option>
                                            <option value="Golongan 1C" @selected($item->golongan_realisasi == 'Golongan 1C')>1C - Juru</option>
                                            <option value="Golongan 1D" @selected($item->golongan_realisasi == 'Golongan 1D')>1D - Juru Tingkat I</option>
                                            <option value="Golongan 2A" @selected($item->golongan_realisasi == 'Golongan 2A')>2A - Pengatur Muda</option>
                                            <option value="Golongan 2B" @selected($item->golongan_realisasi == 'Golongan 2B')>2B - Pengatur Muda Tingka I</option>
                                            <option value="Golongan 2C" @selected($item->golongan_realisasi == 'Golongan 2C')>2C - Pengatur</option>
                                            <option value="Golongan 2D" @selected($item->golongan_realisasi == 'Golongan 2D')>2D - Pengatur Tingkat I</option>
                                            <option value="Golongan 3A" @selected($item->golongan_realisasi == 'Golongan 3A')>3A - Penata Muda</option>
                                            <option value="Golongan 3B" @selected($item->golongan_realisasi == 'Golongan 3B')>3B - Penata Muda Tingka I</option>
                                            <option value="Golongan 3C" @selected($item->golongan_realisasi == 'Golongan 3C')>3C - Penata</option>
                                            <option value="Golongan 3D" @selected($item->golongan_realisasi == 'Golongan 3D')>3D - Penata Tingkat I</option>
                                            <option value="Golongan 4A" @selected($item->golongan_realisasi == 'Golongan 4A')>4A - Pembina Muda</option>
                                            <option value="Golongan 4B" @selected($item->golongan_realisasi == 'Golongan 4B')>4B - Pembina Muda Tingka I</option>
                                            <option value="Golongan 4C" @selected($item->golongan_realisasi == 'Golongan 4C')>4C - Pembina</option>
                                            <option value="Golongan 4D" @selected($item->golongan_realisasi == 'Golongan 4D')>4D - Pembina Tingkat I</option>
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="form-group">
                                    <label for="gaji_pokok_realisasi" class="fw-medium mb-2">Gaji Pokok
                                        Realisasi</label>
                                    <input type="number" class="form-control" id="gaji_pokok_realisasi"
                                        name="gaji_pokok_realisasi" required value="{{ $item->gaji_pokok_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Realisasi</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" class="form-control" id="masa_kerja_thn_realisasi"
                                            name="masa_kerja_thn_realisasi" required min="1" placeholder="Tahun" value="{{ $item->masa_kerja_thn_realisasi }}">
                                        <input type="number" class="form-control" id="masa_kerja_bln_realisasi"
                                            name="masa_kerja_bln_realisasi" required min="1" placeholder="Bulan" value="{{ $item->masa_kerja_bln_realisasi }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="jabatan_realisasi" class="fw-medium mb-2">Jabatan Realisasi</label>
                                    <input type="text" class="form-control" id="jabatan_realisasi"
                                        name="jabatan_realisasi" required placeholder="Masukkan Jabatan" value="{{ $item->jabatan_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="unit_kerja_realisasi" class="fw-medium mb-2">Unit Kerja
                                        Realisasi</label>
                                    <input type="text" class="form-control" id="unit_kerja_realisasi"
                                        name="unit_kerja_realisasi" required placeholder="Masukkan Unit Kerja" value="{{ $item->unit_kerja_realisasi }}">
                                </div>
                                <div class="form-group">
                                    <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                    <input type="text" class="form-control" id="pejabat" name="pejabat" required
                                        placeholder="Masukkan Pejabat Berwenang" value="{{ $item->pejabat }}">
                                </div>
                                <div class="form-group">
                                    <label for="sk_pangkat" class="fw-medium mb-2">SK Pangkat</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control " name="sk_pangkat" id="sk_pangkat" required>
                                    </div>
                                    @if ($item->sk_pangkat)
                                    <small class="text-muted">File sebelumnya:
                                        <a href="{{ asset($item->sk_pangkat) }}" target="_blank">
                                            {{ basename($item->sk_pangkat) }}
                                        </a>
                                    </small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="keterangan" class="fw-medium mb-2">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3"
                                        placeholder="Masukkan Keterangan" required>{{ $item->keterangan }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block ">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Update</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    {{-- Showing Detail Modal --}}
    @foreach ($pangkat as $item)
    <div class="modal fade modal-borderless modal-lg" id="detail{{ $item->id }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content p-3 ober" style="max-height: 90vh; overflow-y: auto;">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Detail Data</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                <select class="form-select" id="eselonId" name="eselonId" readonly>
                                    <option value="">{{ $item->eselon->nip }} - {{ $item->eselon->nama }}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="golongan_lama" class="fw-medium mb-2">Golongan</label>
                                <input type="text" class="form-control" id="golongan_lama" name="golongan_lama" value="{{ $item->golongan_lama }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                <input type="date" class="form-control" id="tmt_lama" name="tmt_lama" value="{{ $item->tmt_lama }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                <input type="number" class="form-control" id="gaji_pokok_lama" name="gaji_pokok_lama" value="{{ $item->gaji_pokok_lama }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="masa_kerja" class="fw-medium mb-2">Masa Kerja</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" class="form-control" id="masa_kerja_thn_lama" name="masa_kerja_thn_lama" value="{{ $item->masa_kerja_thn_lama }}" readonly>
                                    <input type="number" class="form-control" id="masa_kerja_bln_lama" name="masa_kerja_bln_lama" value="{{ $item->masa_kerja_bln_lama }}" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jabatan_lama" class="fw-medium mb-2">Jabatan Lama</label>
                                <input type="text" class="form-control" id="jabatan_lama" name="jabatan_lama" value="{{ $item->jabatan_lama }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="unit_kerja_lama" class="fw-medium mb-2">Unit Kerja Lama</label>
                                <input type="text" class="form-control" id="unit_kerja_lama" name="unit_kerja_lama" value="{{ $item->unit_kerja_lama }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="no_surat_usulan" class="fw-medium mb-2">No Surat Diusulkan</label>
                                <input type="text" class="form-control" id="no_surat_usulan" name="no_surat_usulan" value="{{ $item->no_surat_usulan }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_surat_usulan" class="fw-medium mb-2">Tanggal No. Diusulkan</label>
                                <input type="date" class="form-control" id="tanggal_surat_usulan" name="tanggal_surat_usulan" value="{{ $item->tanggal_surat_usulan }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_surat_realisasi" class="fw-medium mb-2">Tanggal Realisasi</label>
                                <input type="date" class="form-control" id="tanggal_surat_realisasi" name="tanggal_surat_realisasi" value="{{ $item->tanggal_surat_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="no_surat_realisasi" class="fw-medium mb-2">No Surat Realisasi</label>
                                <input type="text" class="form-control" id="no_surat_realisasi" name="no_surat_realisasi" value="{{ $item->no_surat_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="tmt_realisasi" class="fw-medium mb-2">TMT Realisasi</label>
                                <input type="date" class="form-control" id="tmt_realisasi" name="tmt_realisasi" value="{{ $item->tmt_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="golongan_realisasi" class="fw-medium mb-2">Golongan Realisasi</label>
                                <input type="text" class="form-control" id="golongan_realisasi" name="golongan_realisasi" value="{{ $item->golongan_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="gaji_pokok_realisasi" class="fw-medium mb-2">Gaji Pokok Realisasi</label>
                                <input type="number" class="form-control" id="gaji_pokok_realisasi" name="gaji_pokok_realisasi" value="{{ $item->gaji_pokok_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="masa_kerja_realisasi" class="fw-medium mb-2">Masa Kerja Realisasi</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="number" class="form-control" id="masa_kerja_thn_realisasi" name="masa_kerja_thn_realisasi" value="{{ $item->masa_kerja_thn_realisasi }}" readonly>
                                    <input type="number" class="form-control" id="masa_kerja_bln_realisasi" name="masa_kerja_bln_realisasi" value="{{ $item->masa_kerja_bln_realisasi }}" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jabatan_realisasi" class="fw-medium mb-2">Jabatan Realisasi</label>
                                <input type="text" class="form-control" id="jabatan_realisasi" name="jabatan_realisasi" value="{{ $item->jabatan_realisasi }}" readonly>
                            </div>
                            
                            <div class="form-group">
                                <label for="unit_kerja_realisasi" class="fw-medium mb-2">Unit Kerja Realisasi</label>
                                <input type="text" class="form-control" id="unit_kerja_realisasi" name="unit_kerja_realisasi" value="{{ $item->unit_kerja_realisasi }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                <input type="text" class="form-control" id="pejabat" name="pejabat" value="{{ $item->pejabat }}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="sk_pangkat" class="fw-medium mb-2">SK Pangkat</label>
                                <input type="text" class="form-control" name="sk_pangkat" id="sk_pangkat" readonly
                                    value="{{ basename($item->sk_pangkat) }}"
                                    onclick="window.open('{{ asset($item->sk_pangkat) }}', '_blank')">
                            </div>
                            <div class="form-group">
                                <label for="keterangan" class="fw-medium mb-2">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" readonly>{{ $item->keterangan }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block ">Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</section>


@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('#search-input').on('keyup', function () {
            let searchValue = $(this).val();
            $.ajax({
                url: "{{ route('pangkat.search') }}",
                type: "GET",
                data: { search: searchValue },
                success: function (data) {
                    $('.table-responsive').html($(data).find('.table-responsive').html());
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function () {
        $('#eselonId').change(function () {
            var eselonId = $(this).val();
            if (eselonId) {
                $.ajax({
                    url: "{{ route('getGolongan') }}", // Route untuk mengambil data
                    type: "GET",
                    data: {
                        eselonId: eselonId
                    },
                    success: function (response) {
                        $('#golongan_lama').val(response.golongan);
                    }
                });
            } else {
                $('#golongan_lama').val('');
            }
        });
    });

</script>
<script>
    $(document).ready(function() {
       
        $('.select2').select2({
            placeholder: "Pilih NIP Pegawai",
            allowClear: true
        });

        $('#modal').on('shown.bs.modal', function () {
            $(this).find('.select2').select2({
                dropdownParent: $(this), 
                placeholder: "Pilih NIP Pegawai",
                allowClear: true
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#search-input').on('keyup', function() {
            let query = $(this).val();

            $.ajax({
                url: "{{ route('pangkat.search') }}",
                type: "GET",
                data: { search: query },
                success: function(data) {
                    let tableBody = '';
                    if (data.length > 0) {
                        $.each(data, function(index, value) {
                            tableBody += `
                                <tr>
                                    <td>${value.eselon.nip}</td>
                                    <td>${value.eselon.nama}</td>
                                    <td>${value.golongan_lama}</td>
                                    <td>${value.jabatan_lama}</td>
                                    <td class="d-flex align-items-center gap-2">
                                        <a href="/pangkat/reportUser/${value.id}" class="btn btn-danger">
                                            <i class="bi bi-file-earmark-pdf text-white"></i>
                                        </a>
                                        <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                            data-bs-target="#detail${value.id}">
                                            <i class="bi bi-eye text-white"></i>
                                        </a>
                                        <a href="#" class="btn btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#edit${value.id}">
                                            <i class="bi bi-pencil-square text-white"></i>
                                        </a>
                                        <form action="/pangkat/${value.id}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="bi bi-trash-fill text-white"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        tableBody = `<tr><td colspan="5" align="center">Tidak Ada Data</td></tr>`;
                    }
                    $('table tbody').html(tableBody);
                },
                error: function(xhr) {
                    console.error("Error: ", xhr.responseText);
                }
            });
        });
    });
</script>
@endsection
