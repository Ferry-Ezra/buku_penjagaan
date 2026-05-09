@extends('layouts.admin')

@section('title', 'Kepegawaian Dashboard')

@section('heading', 'Gaji')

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
                onclick="location.href='{{ route('gaji.report') }}'"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                    height="16" fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 16 16">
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
                            <th>Jabatan</th>
                            <th>Gaji Pokok Lama</th>
                            <th>Gaji Pokok Baru</th>
                            <th>Action</th>
                        </tr>
                        @forelse ($gaji as $item)
                            <tr>
                                <td>{{ $item->eselon->nip }}</td>
                                <td>{{ $item->eselon->nama }}</td>
                                <td>{{ $item->jabatan_lama }}</td>
                                <td>Rp {{ number_format($item->gaji_pokok_lama, 2) }}</td>
                                <td>Rp {{ number_format($item->gaji_pokok_baru, 2) }}</td>

                                <td class="d-flex  align-items-center gap-2">
                                    <a href="{{ route('gaji.reportUser', $item->id) }}" class="btn btn-danger">
                                        <i class="bi bi-file-earmark-pdf text-white"></i>
                                    </a>

                                    <a href="" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#detail{{ $item->id }}"><i class="bi bi-eye text-white"></i></a>
                                    <a href="" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#edit{{ $item->id }}"><i class="bi bi-pencil-square text-white"></i></a>
                                    <form action="{{ route('gaji.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash-fill text-white"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <td colspan="6" align="center">Tidak Ada Data</td>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>

        {{-- Showing Modal --}}
        <div class="modal fade modal-borderless modal-lg" id="modal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                    <form action="{{ route('gaji.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-title">Tambah Data</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                        <fieldset class="form-group">
                                            <select class="form-select select2" id="eselonId" name="eselonId">
                                                <option value="">--Pilih NIP Pegawai--</option>
                                                @foreach ($eselon as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nip }} - {{ $item->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div class="form-group">
                                        <label for="golongan_lama" class="fw-medium mb-2">Golongan Lama</label>
                                        <input type="text" class="form-control" name="golongan_lama" id="golongan_lama"
                                            readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control " name="tmt_lama" id="tmt_lama" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control " name="gaji_pokok_lama"
                                                id="gaji_pokok_lama" required min="1" placeholder="Masukkan Gaji Pokok">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Lama</label>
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
                                        <label for="tanggal_diusulkan" class="fw-medium mb-2">Tanggal Diusulkan</label>
                                        <input type="date" class="form-control" id="tanggal_diusulkan"
                                            name="tanggal_diusulkan" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="no_surat_diusulkan" class="fw-medium mb-2">No Pengusulan</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " name="no_surat_diusulkan"
                                                id="no_surat_diusulkan" required min="1"
                                                placeholder="Masukkan No Pengusulan">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal_surat_kgb" class="fw-medium mb-2">Tanggal Surat KGB</label>
                                        <input type="date" class="form-control" id="tanggal_surat_kgb"
                                            name="tanggal_surat_kgb" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="no_surat_kgb" class="fw-medium mb-2">No Surat KGB</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " name="no_surat_kgb" id="no_surat_kgb"
                                                required min="1" placeholder="Masukkan No Surat KGB">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tmt_kgb" class="fw-medium mb-2">TMT KGB</label>
                                        <input type="date" class="form-control" id="tmt_kgb" name="tmt_kgb" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="golongan_baru" class="fw-medium mb-2">Golongan</label>
                                        <fieldset class="form-group">
                                            <select class="form-select" id="golongan_baru" name="golongan_baru">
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
                                        <label for="gaji_pokok_baru" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control " name="gaji_pokok_baru"
                                                id="gaji_pokok_baru" required min="1"
                                                placeholder="Masukkan Gaji Pokok Baru">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Baru</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="number" class="form-control" id="masa_kerja_thn_baru"
                                                name="masa_kerja_thn_baru" required min="1" placeholder="Tahun">
                                            <input type="number" class="form-control" id="masa_kerja_bln_baru"
                                                name="masa_kerja_bln_baru" required min="1" placeholder="Bulan">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan_baru" class="fw-medium mb-2">Jabatan Baru</label>
                                        <input type="text" class="form-control" id="jabatan_baru" name="jabatan_baru"
                                            required placeholder="Masukkan Jabatan">
                                    </div>
                                    <div class="form-group">
                                        <label for="sk_gaji" class="fw-medium mb-2">SK Gaji</label>
                                        <div class="input-group">
                                            <input type="file" class="form-control " name="sk_gaji" id="sk_gaji" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="unit_kerja_baru" class="fw-medium mb-2">Unit Kerja Baru</label>
                                        <input type="text" class="form-control" id="unit_kerja_baru" name="unit_kerja_baru"
                                            required placeholder="Masukkan Unit Kerja">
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
        @foreach ($gaji as $item)
            <div class="modal fade modal-borderless modal-lg" id="edit{{ $item->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
                    <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                        <form action="{{ route('gaji.update', $item->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal-title">Edit Data</h5>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                            <fieldset class="form-group">
                                                <select class="form-select select2" id="eselonId" name="eselonId">
                                                    <option value="">--Pilih NIP Pegawai--</option>
                                                    @foreach ($eselon as $pegawai)
                                                                                            <option value="{{ $pegawai->id }}" @selected(
                                                                                                $pegawai->id ==
                                                                                                $item->eselonId
                                                                                            )>
                                                                                                {{ $pegawai->nip }} - {{ $pegawai->nama }}
                                                                                            </option>
                                                    @endforeach
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="form-group">
                                            <label for="golongan_lama" class="fw-medium mb-2">Golongan Lama</label>
                                            <input type="text" class="form-control" name="golongan_lama" id="golongan_lama"
                                                readonly value="{{ $item->golongan_lama }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                            <div class="input-group">
                                                <input type="date" class="form-control " name="tmt_lama" id="tmt_lama" required
                                                    value="{{ $item->tmt_lama }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control " name="gaji_pokok_lama"
                                                    id="gaji_pokok_lama" required min="1" placeholder="Masukkan Gaji Pokok"
                                                    value="{{ $item->gaji_pokok_lama }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Lama</label>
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
                                            <label for="tanggal_diusulkan" class="fw-medium mb-2">Tanngal Diusulkan</label>
                                            <input type="date" class="form-control" id="tanggal_diusulkan"
                                                name="tanggal_diusulkan" required value="{{ $item->tanggal_diusulkan }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="no_surat_diusulkan" class="fw-medium mb-2">No Pengusulan</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="no_surat_diusulkan"
                                                    id="no_surat_diusulkan" required min="1"
                                                    placeholder="Masukkan No Pengusulan"
                                                    value="{{ $item->no_surat_diusulkan }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tanggal_surat_kgb" class="fw-medium mb-2">Tanggal Surat KGB</label>
                                            <input type="date" class="form-control" id="tanggal_surat_kgb"
                                                name="tanggal_surat_kgb" required value="{{ $item->tanggal_surat_kgb }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="no_surat_kgb" class="fw-medium mb-2">No Surat KGB</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="no_surat_kgb" id="no_surat_kgb"
                                                    required min="1" placeholder="Masukkan No Surat KGB"
                                                    value="{{ $item->no_surat_kgb }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tmt_kgb" class="fw-medium mb-2">TMT KGB</label>
                                            <input type="date" class="form-control" id="tmt_kgb" name="tmt_kgb" required
                                                value="{{ $item->tmt_kgb }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="golongan_baru" class="fw-medium mb-2">Golongan</label>
                                            <fieldset class="form-group">
                                                <select class="form-select" id="golongan_baru" name="golongan_baru">
                                                    <option value="">--Pilih Tingkatan Golongan --</option>
                                                    <option value="Golongan 1A" @selected($item->golongan_baru == 'Golongan 1A')>
                                                        1A - Juru Muda</option>
                                                    <option value="Golongan 1B" @selected($item->golongan_baru == 'Golongan 1B')>
                                                        1B - Juru Muda Tingka I</option>
                                                    <option value="Golongan 1C" @selected($item->golongan_baru == 'Golongan 1C')>
                                                        1C - Juru</option>
                                                    <option value="Golongan 1D" @selected($item->golongan_baru == 'Golongan 1D')>
                                                        1D - Juru Tingkat I</option>
                                                    <option value="Golongan 2A" @selected($item->golongan_baru == 'Golongan 2A')>
                                                        2A - Pengatur Muda</option>
                                                    <option value="Golongan 2B" @selected($item->golongan_baru == 'Golongan 2B')>
                                                        2B - Pengatur Muda Tingka I</option>
                                                    <option value="Golongan 2C" @selected($item->golongan_baru == 'Golongan 2C')>
                                                        2C - Pengatur</option>
                                                    <option value="Golongan 2D" @selected($item->golongan_baru == 'Golongan 2D')>
                                                        2D - Pengatur Tingkat I</option>
                                                    <option value="Golongan 3A" @selected($item->golongan_baru == 'Golongan 3A')>
                                                        3A - Penata Muda</option>
                                                    <option value="Golongan 3B" @selected($item->golongan_baru == 'Golongan 3B')>
                                                        3B - Penata Muda Tingka I</option>
                                                    <option value="Golongan 3C" @selected($item->golongan_baru == 'Golongan 3C')>
                                                        3C - Penata</option>
                                                    <option value="Golongan 3D" @selected($item->golongan_baru == 'Golongan 3D')>
                                                        3D - Penata Tingkat I</option>
                                                    <option value="Golongan 4A" @selected($item->golongan_baru == 'Golongan 4A')>
                                                        4A - Pembina Muda</option>
                                                    <option value="Golongan 4B" @selected($item->golongan_baru == 'Golongan 4B')>
                                                        4B - Pembina Muda Tingka I</option>
                                                    <option value="Golongan 4C" @selected($item->golongan_baru == 'Golongan 4C')>
                                                        4C - Pembina</option>
                                                    <option value="Golongan 4D" @selected($item->golongan_baru == 'Golongan 4D')>
                                                        4D - Pembina Tingkat I</option>
                                                </select>
                                            </fieldset>
                                        </div>
                                        <div class="form-group">
                                            <label for="gaji_pokok_baru" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control " name="gaji_pokok_baru"
                                                    id="gaji_pokok_baru" required min="1" placeholder="Masukkan Gaji Pokok Baru"
                                                    value="{{ $item->gaji_pokok_baru }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Baru</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="number" class="form-control" id="masa_kerja_thn_baru"
                                                    name="masa_kerja_thn_baru" required min="1" placeholder="Tahun"
                                                    value="{{ $item->masa_kerja_thn_baru }}">
                                                <input type="number" class="form-control" id="masa_kerja_bln_baru"
                                                    name="masa_kerja_bln_baru" required min="1" placeholder="Bulan"
                                                    value="{{ $item->masa_kerja_bln_baru }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="jabatan_baru" class="fw-medium mb-2">Jabatan Baru</label>
                                            <input type="text" class="form-control" id="jabatan_baru" name="jabatan_baru"
                                                required placeholder="Masukkan Jabatan" value="{{ $item->jabatan_baru }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="sk_gaji" class="fw-medium mb-2">SK Gaji</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control " name="sk_gaji" id="sk_gaji" required>
                                            </div>
                                            @if ($item->sk_gaji)
                                                <small class="text-muted">File sebelumnya:
                                                    <a href="{{ asset($item->sk_gaji) }}" target="_blank">
                                                        {{ basename($item->sk_gaji) }}
                                                    </a>
                                                </small>
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            <label for="unit_kerja_baru" class="fw-medium mb-2">Unit Kerja Baru</label>
                                            <input type="text" class="form-control" id="unit_kerja_baru" name="unit_kerja_baru"
                                                required placeholder="Masukkan Unit Kerja" value="{{ $item->unit_kerja_baru }}">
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
        @foreach ($gaji as $item)
            <div class="modal fade modal-borderless modal-lg" id="detail{{ $item->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
                    <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-title">Detail Data</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                        <fieldset class="form-group">
                                            <select class="form-select" id="eselonId" name="eselonId" readonly>
                                                <option value="{{ $item->eselon->id }}">{{ $item->eselon->nip }} -
                                                    {{ $item->eselon->nama }}
                                                </option>
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div class="form-group">
                                        <label for="golongan_lama" class="fw-medium mb-2">Golongan Lama</label>
                                        <fieldset class="form-group">
                                            <select class="form-select" id="golongan_lama" name="golongan_lama" readonly>
                                                <option value="{{ $item->golongan_lama }}">{{ $item->golongan_lama }}</option>
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div class="form-group">
                                        <label for="tmt_lama" class="fw-medium mb-2">TMT</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control " name="tmt_lama" id="tmt_lama"
                                                value="{{ $item->tmt_lama }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="gaji_pokok_lama" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control " name="gaji_pokok_lama"
                                                id="gaji_pokok_lama" value="{{ $item->gaji_pokok_lama }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Lama</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="number" class="form-control" id="masa_kerja_thn_lama"
                                                name="masa_kerja_thn_lama" value="{{ $item->masa_kerja_thn_lama }}" readonly>
                                            <input type="number" class="form-control" id="masa_kerja_bln_lama"
                                                name="masa_kerja_bln_lama" value="{{ $item->masa_kerja_bln_lama }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan_lama" class="fw-medium mb-2">Jabatan Lama</label>
                                        <input type="text" class="form-control" id="jabatan_lama" name="jabatan_lama"
                                            value="{{ $item->jabatan_lama }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="unit_kerja_lama" class="fw-medium mb-2">Unit Kerja Lama</label>
                                        <input type="text" class="form-control" id="unit_kerja_lama" name="unit_kerja_lama"
                                            value="{{ $item->unit_kerja_lama }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal_diusulkan" class="fw-medium mb-2">Tanggal Diusulkan</label>
                                        <input type="date" class="form-control" id="tanggal_diusulkan" name="tanggal_diusulkan"
                                            value="{{ $item->tanggal_diusulkan }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="no_surat_diusulkan" class="fw-medium mb-2">No Pengusulan</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " name="no_surat_diusulkan"
                                                id="no_surat_diusulkan" value="{{ $item->no_surat_diusulkan }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal_surat_kgb" class="fw-medium mb-2">Tanggal Surat KGB</label>
                                        <input type="date" class="form-control" id="tanggal_surat_kgb" name="tanggal_surat_kgb"
                                            value="{{ $item->tanggal_surat_kgb }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="no_surat_kgb" class="fw-medium mb-2">No Surat KGB</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control " name="no_surat_kgb" id="no_surat_kgb"
                                                value="{{ $item->no_surat_kgb }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tmt_kgb" class="fw-medium mb-2">TMT KGB</label>
                                        <input type="date" class="form-control" id="tmt_kgb" name="tmt_kgb"
                                            value="{{ $item->tmt_kgb }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="golongan_baru" class="fw-medium mb-2">Golongan Baru</label>
                                        <fieldset class="form-group">
                                            <select class="form-select" id="golongan_baru" name="golongan_baru" readonly>
                                                <option value="{{ $item->golongan_baru }}">{{ $item->golongan_baru }}</option>
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div class="form-group">
                                        <label for="gaji_pokok_baru" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control " name="gaji_pokok_baru"
                                                id="gaji_pokok_baru" value="{{ $item->gaji_pokok_baru }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_nomor_sk_baru" class="fw-medium mb-2">Masa Kerja Baru</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="number" class="form-control" id="masa_kerja_thn_baru"
                                                name="masa_kerja_thn_baru" value="{{ $item->masa_kerja_thn_baru }}" readonly>
                                            <input type="number" class="form-control" id="masa_kerja_bln_baru"
                                                name="masa_kerja_bln_baru" value="{{ $item->masa_kerja_bln_baru }}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan_baru" class="fw-medium mb-2">Jabatan Baru</label>
                                        <input type="text" class="form-control" id="jabatan_baru" name="jabatan_baru"
                                            value="{{ $item->jabatan_baru }}" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="sk_gaji" class="fw-medium mb-2">SK Gaji</label>
                                        <input type="text" class="form-control" name="sk_gaji" id="sk_gaji" readonly
                                            value="{{ basename($item->sk_gaji) }}"
                                            onclick="window.open('{{ asset($item->sk_gaji) }}', '_blank')">
                                    </div>
                                    <div class="form-group">
                                        <label for="unit_kerja_baru" class="fw-medium mb-2">Unit Kerja Baru</label>
                                        <input type="text" class="form-control" id="unit_kerja_baru" name="unit_kerja_baru"
                                            value="{{ $item->unit_kerja_baru }}" readonly>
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
                    url: "{{ route('gaji.search') }}",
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
        $(document).ready(function () {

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
        $(document).ready(function () {
            $('#search-input').on('keyup', function () {
                let query = $(this).val();

                $.ajax({
                    url: "{{ route('gaji.search') }}",
                    type: "GET",
                    data: { search: query },
                    success: function (data) {
                        let tableBody = '';
                        if (data.length > 0) {
                            $.each(data, function (index, value) {
                                tableBody += `
                                            <tr>
                                            <td>${value.eselon.nip}</td>
                                            <td>${value.eselon.nama}</td>
                                            <td>${value.jabatan_lama}</td>      
                                            <td>${value.gaji_pokok_lama}</td> 
                                            <td>${value.gaji_pokok_baru}</td>

                                            <td class="d-flex  align-items-center gap-2">
                                            <a href="/gaji/report/${value.id}" class="btn btn-danger">
                                                    <i class="bi bi-file-earmark-pdf text-white"></i>
                                             </a>
                                            
                                                <a href="/gaji/report/${value.id}" class="btn btn-danger">
                                                    <i class="bi bi-file-earmark-pdf text-white"></i>
                                                </a>

                                                <a href="" class="btn btn-info" data-bs-toggle="modal"
                                                    data-bs-target=#edit${value.id}"><i class="bi bi-eye text-white"></i></a>
                                                <a href="" class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#edit${value.id}"><i class="bi bi-pencil-square text-white"></i></a>
                                                <form action="/gaji/${value.id}" method="POST"
                                                    onsubmit="return confirm('Are you sure?')">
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
                    error: function (xhr) {
                        console.error("Error: ", xhr.responseText);
                    }
                });
            });
        });
    </script>


@endsection