@extends('layouts.admin')

@section('title', 'Kepegawaian Dashboard')

@section('heading', 'Mutasi')

@section('content')
    <section>
        <div class="d-flex align-items-center justify-content-between">
            <button class="btn btn-primary mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
                data-bs-toggle="modal" data-bs-target="#modal">
                Tambah Data
            </button>

            {{-- Button Report --}}
            <button class="btn btn-success mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
                onclick="location.href='{{ route('mutasi.report') }}'"><svg xmlns="http://www.w3.org/2000/svg" width="16"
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
                <div class="table-responsive">
                    <table class="table table-md table-striped">
                        <tr>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Golongan</th>
                            <th>Unit Kerja</th>
                            <th>Action</th>
                        </tr>
                        @forelse ($mutasi as $item)
                            <tr>
                                <td>{{ $item->eselon->nip }}</td>
                                <td>{{ $item->eselon->nama }}</td>
                                <td>{{ $item->golongan }}</td>
                                <td>{{ $item->unit_kerja }}</td>
                                <td class="d-flex align-items-center gap-2">
                                    <a href="{{ route('mutasi.reportUser', $item->id) }}" class="btn btn-danger"
                                        title="Download Laporan Mutasi untuk {{ $item->eselon->nama }}">
                                        <i class="bi bi-file-earmark-pdf text-white"></i>
                                    </a>

                                    <a href="#" class="btn btn-info" data-bs-toggle="modal"
                                        data-bs-target="#detail{{ $item->id }}">
                                        <i class="bi bi-eye text-white"></i>
                                    </a>
                                    <a href="#" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#edit{{ $item->id }}">
                                        <i class="bi bi-pencil-square text-white"></i>
                                    </a>
                                    <form action="{{ route('mutasi.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin?')">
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

        {{-- Menampilkan Modal Tambah Data --}}
        <div class="modal fade modal-borderless modal-lg" id="modal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                    <form action="{{ route('mutasi.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-title">Tambah Data Mutasi</h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="unit_kerja" class="fw-medium mb-2">Unit Kerja</label>
                                <select class="form-select" id="unit_kerja" name="unit_kerja" required
                                    onchange="toggleUnitKerja()">
                                    <option value="">-- Pilih Unit Kerja --</option>
                                    <option value="Unit Kerja Lama">Unit Kerja Lama</option>
                                    <option value="Unit Kerja Baru">Unit Kerja Baru</option>
                                </select>
                            </div>

                            <!-- UNIT KERJA LAMA -->
                            <div id="unit-kerja-lama" class="unit-kerja">
                                <h5>Unit Kerja Lama</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                            <select class="form-select eselonId select2" name="eselonId" id="eselonId"
                                                required>
                                                <option value="">--Pilih NIP Pegawai--</option>
                                                @foreach ($eselon as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nip }} - {{ $item->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="golongan" class="fw-medium mb-2">Golongan Lama</label>
                                            <input type="text" class="form-control" name="golongan" id="golongan" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="jabatan" class="fw-medium mb-2">Jabatan</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="jabatan" id="jabatan"
                                                    required placeholder="Masukkan Jabatan">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control " name="gaji_pokok" id="gaji_pokok"
                                                    required min="1" placeholder="Masukkan Gaji Pokok">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Lama</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="tempat_tugas"
                                                    id="tempat_tugas" required min="1" placeholder="Masukkan Tempat Tugas">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- UNIT KERJA BARU -->
                            <div id="unit-kerja-baru" class="unit-kerja" style="display: none;">
                                <h5>Unit Kerja Baru</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                            <select class="form-select eselonId select2" name="eselonId">
                                                <option value="">--Pilih NIP Pegawai--</option>
                                                @foreach ($eselon as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nip }} - {{ $item->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="golongan" class="fw-medium mb-2">Golongan Baru</label>
                                            <select class="form-select" id="golongan" name="golongan">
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
                                        </div>
                                        <div class="form-group">
                                            <label for="tanggal_sk" class="fw-medium mb-2">Tanggal SK Baru</label>
                                            <input type="date" class="form-control" name="tanggal_sk" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="no_sk" class="fw-medium mb-2">No SK Baru</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="no_sk" id="no_sk" required
                                                    min="1" placeholder="Masukkan No Surat KGB">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="tmt" class="fw-medium mb-2">TMT</label>
                                            <input type="date" class="form-control" id="tmt" name="tmt" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="jabatan" class="fw-medium mb-2">Jabatan Baru</label>
                                            <input type="text" class="form-control jabatan" name="jabatan" required
                                                placeholder="Masukkan Jabatan">
                                        </div>
                                        <div class="form-group">
                                            <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                            <input type="number" class="form-control gaji_pokok" name="gaji_pokok" required
                                                min="1" placeholder="Masukkan Gaji Pokok">
                                        </div>
                                        <div class="form-group">
                                            <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Baru</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control " name="tempat_tugas"
                                                    id="tempat_tugas" required min="1" placeholder="Masukkan Tempat Tugas">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                            <input type="text" class="form-control" id="pejabat" name="pejabat" required
                                                placeholder="Masukkan Pejabat Berwenang">
                                        </div>
                                        <div class="form-group">
                                            <label for="sk_mutasi" class="fw-medium mb-2">SK Mutasi</label>
                                            <div class="input-group">
                                                <input type="file" class="form-control " name="sk_mutasi" id="sk_mutasi"
                                                    required>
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
                        </div>

                        <!-- TOMBOL MODAL -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                                <i class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Batal</span>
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

        {{-- Menampilkan Modal Edit Data --}}
        @foreach ($mutasi as $item)
            <div class="modal fade modal-borderless modal-lg" id="edit{{ $item->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                    <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                        <form action="{{ route('mutasi.update', $item->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal-title">Edit Data Mutasi</h5>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="unit_kerja" class="fw-medium mb-2">Unit Kerja</label>
                                    <select class="form-select" id="unit_kerja_edit{{ $item->id }}" name="unit_kerja" required
                                        onchange="toggleUnitKerjaModal('{{ $item->id }}')">
                                        <option value="">-- Pilih Unit Kerja --</option>
                                        <option value="Unit Kerja Lama" @if($item->unit_kerja == 'Unit Kerja Lama') selected
                                        @endif>Unit Kerja Lama</option>
                                        <option value="Unit Kerja Baru" @if($item->unit_kerja == 'Unit Kerja Baru') selected
                                        @endif>Unit Kerja Baru</option>
                                    </select>
                                </div>

                                <!-- UNIT KERJA LAMA -->
                                <div id="unit-kerja-lama_edit{{ $item->id }}" class="unit-kerja">
                                    <h5>Unit Kerja Lama</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                                <select class="form-select eselonId" name="eselonId" id="eselonId">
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
                                            </div>
                                            <div class="form-group">
                                                <label for="golongan" class="fw-medium mb-2">Golongan Lama</label>
                                                <input type="text" class="form-control" name="golongan" id="golongan" readonly
                                                    value="{{ $item->golongan }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="jabatan" class="fw-medium mb-2">Jabatan</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control " name="jabatan" id="jabatan"
                                                        required placeholder="Masukkan Jabatan" value="{{ $item->jabatan }}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control " name="gaji_pokok" id="gaji_pokok"
                                                        required min="1" placeholder="Masukkan Gaji Pokok"
                                                        value="{{ $item->gaji_pokok }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Lama</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control " name="tempat_tugas"
                                                        id="tempat_tugas" required min="1" placeholder="Masukkan Tempat Tugas"
                                                        value="{{ $item->tempat_tugas }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- UNIT KERJA BARU -->
                                <div id="unit-kerja-baru_edit{{ $item->id }}" class="unit-kerja" style="display: none;">
                                    <h5>Unit Kerja Baru</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                                <select class="form-select eselonId" name="eselonId">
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
                                            </div>    
                                            <div class="form-group">
                                                <label class="fw-medium mb-2">Golongan</label>
                                                <select class="form-select" name="golongan">
                                                    <option value="">-- Pilih Tingkatan Golongan --</option>
                                                    @foreach (['Golongan 1A' => '1A - Juru Muda', 'Golongan 1B' => '1B - Juru Muda Tingkat I', 'Golongan 1C' => '1C - Juru', 'Golongan 1D' => '1D - Juru Tingkat I', 'Golongan 2A' => '2A - Pengatur Muda', 'Golongan 2B' => '2B - Pengatur Muda Tingkat I', 'Golongan 2C' => '2C - Pengatur', 'Golongan 2D' => '2D - Pengatur Tingkat I', 'Golongan 3A' => '3A - Penata Muda', 'Golongan 3B' => '3B - Penata Muda Tingkat I', 'Golongan 3C' => '3C - Penata', 'Golongan 3D' => '3D - Penata Tingkat I', 'Golongan 4A' => '4A - Pembina Muda', 'Golongan 4B' => '4B - Pembina Muda Tingkat I', 'Golongan 4C' => '4C - Pembina', 'Golongan 4D' => '4D - Pembina Tingkat I',] as $key => $label)
                                                        <option value="{{ $key }}" @selected($item->golongan == $key)>{{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="tanggal_sk" class="fw-medium mb-2">Tanggal SK Baru</label>
                                                <input type="date" class="form-control" name="tanggal_sk" required
                                                    value="{{ $item->tanggal_sk }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="no_sk" class="fw-medium mb-2">No SK Baru</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control " name="no_sk" id="no_sk" required
                                                        min="1" placeholder="Masukkan No SK Baru" value="{{ $item->no_sk }}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="tmt" class="fw-medium mb-2">TMT</label>
                                                <input type="date" class="form-control" id="tmt" name="tmt" required
                                                    value="{{ $item->tmt }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jabatan" class="fw-medium mb-2">Jabatan Baru</label>
                                                <input type="text" class="form-control jabatan" name="jabatan" required
                                                    placeholder="Masukkan Jabatan" value="{{ $item->jabatan }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                                <input type="number" class="form-control gaji_pokok" name="gaji_pokok" required
                                                    min="1" placeholder="Masukkan Gaji Pokok" value="{{ $item->gaji_pokok }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Baru</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control " name="tempat_tugas"
                                                        id="tempat_tugas" required min="1" placeholder="Masukkan Tempat Tugas"
                                                        value="{{ $item->tempat_tugas }}">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                                <input type="text" class="form-control" id="pejabat" name="pejabat" required
                                                    placeholder="Masukkan Pejabat Berwenang" value="{{ $item->pejabat }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="sk_mutasi" class="fw-medium mb-2">SK Mutasi</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control " name="sk_mutasi" id="sk_mutasi"
                                                        required>
                                                </div>
                                                @if ($item->sk_mutasi)
                                                    <small class="text-muted">File sebelumnya:
                                                        <a href="{{ asset($item->sk_mutasi) }}" target="_blank">
                                                            {{ basename($item->sk_mutasi) }}
                                                        </a>
                                                    </small>
                                                @endif

                                            </div>
                                            <div class="form-group">
                                                <label for="keterangan" class="fw-medium mb-2">Keterangan</label>
                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"
                                                    placeholder="Masukkan Keterangan"
                                                    required>{{ $item->keterangan }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TOMBOL MODAL -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                                    <i class="bx bx-x d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Batal</span>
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

        {{-- Menampilkan Modal Detail Data --}}
        @foreach ($mutasi as $item)
            <div class="modal fade modal-borderless modal-lg" id="detail{{ $item->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                    <div class="modal-content p-3" style="max-height: 90vh; overflow-y: auto;">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-title">Detail Data Mutasi</h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="unit_kerja" class="fw-medium mb-2">Unit Kerja</label>
                                <input type="text" class="form-control" value="{{ $item->unit_kerja }}" readonly>
                            </div>

                            @if($item->unit_kerja == 'Unit Kerja Lama')
                                <!-- UNIT KERJA LAMA -->
                                <div id="unit-kerja-lama_detail{{ $item->id }}" class="unit-kerja">
                                    <h5>Unit Kerja Lama</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                                <input type="text" class="form-control" value="{{ $item->eselon->nip }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="golongan" class="fw-medium mb-2">Golongan</label>
                                                <input type="text" class="form-control" value="{{ $item->golongan }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="jabatan" class="fw-medium mb-2">Jabatan</label>
                                                <input type="text" class="form-control" value="{{ $item->jabatan }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Lama</label>
                                                <input type="number" class="form-control" value="{{ $item->gaji_pokok }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Lama</label>
                                                <input type="text" class="form-control" value="{{ $item->tempat_tugas }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else


                                <!-- UNIT KERJA BARU -->
                                <div id="unit-kerja-baru_detail{{ $item->id }}" class="unit-kerja">
                                    <h5>Unit Kerja Baru</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="eselonId" class="fw-medium mb-2">NIP</label>
                                                <input type="text" class="form-control" value="{{ $item->eselon->nip }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="golongan" class="fw-medium mb-2">Golongan</label>
                                                <input type="text" class="form-control" value="{{ $item->golongan }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="tanggal_sk" class="fw-medium mb-2">Tanggal SK Baru</label>
                                                <input type="date" class="form-control" value="{{ $item->tanggal_sk }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="no_sk" class="fw-medium mb-2">No SK Baru</label>
                                                <input type="text" class="form-control" value="{{ $item->no_sk }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="tmt" class="fw-medium mb-2">TMT</label>
                                                <input type="date" class="form-control" value="{{ $item->tmt }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jabatan" class="fw-medium mb-2">Jabatan Baru</label>
                                                <input type="text" class="form-control" value="{{ $item->jabatan }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="gaji_pokok" class="fw-medium mb-2">Gaji Pokok Baru</label>
                                                <input type="number" class="form-control" value="{{ $item->gaji_pokok }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="tempat_tugas" class="fw-medium mb-2">Tempat Tugas Baru</label>
                                                <input type="text" class="form-control" value="{{ $item->tempat_tugas }}" readonly>
                                            </div>
                                            <div class="form-group">
                                                <label for="pejabat" class="fw-medium mb-2">Pejabat Berwenang</label>
                                                <input type="text" class="form-control" value="{{ $item->pejabat }}" readonly>
                                            </div>
                                            <label for="sk_mutasi" class="fw-medium mb-2">SK Mutasi</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" name="sk_mutasi" id="sk_mutasi" readonly
                                                    value="{{ basename($item->sk_mutasi) }}"
                                                    onclick="window.open('{{ asset($item->sk_mutasi) }}', '_blank')">
                                            </div>
                                            <div class="form-group">
                                                <label for="keterangan" class="fw-medium mb-2">Keterangan</label>
                                                <textarea class="form-control" rows="3" readonly>{{ $item->keterangan }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif





                        </div>

                        <!-- TOMBOL MODAL -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                                <i class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Tutup</span>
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
        function toggleUnitKerja() {
            var selectedValue = document.getElementById("unit_kerja").value;
            var lama = document.getElementById("unit-kerja-lama");
            var baru = document.getElementById("unit-kerja-baru");

            lama.style.display = (selectedValue === "Unit Kerja Lama") ? "block" : "none";
            baru.style.display = (selectedValue === "Unit Kerja Baru") ? "block" : "none";


            toggleRequiredFields(lama, selectedValue === "Unit Kerja Lama");
            toggleRequiredFields(baru, selectedValue === "Unit Kerja Baru");
        }

        function toggleRequiredFields(container, isEnabled) {
            if (!container) return;
            var inputs = container.querySelectorAll("input, select, textarea");

            inputs.forEach(input => {
                if (isEnabled) {
                    input.setAttribute("required", "required");
                } else {
                    input.removeAttribute("required");
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            toggleUnitKerja();
        });

    </script>

    <script>
        function toggleUnitKerjaModal(id) {
            var selectElement = document.getElementById("unit_kerja_edit" + id);
            var selectedValue = selectElement.value;
            var lama = document.getElementById("unit-kerja-lama_edit" + id);
            var baru = document.getElementById("unit-kerja-baru_edit" + id);

            // Tampilkan sesuai pilihan
            lama.style.display = (selectedValue === "Unit Kerja Lama") ? "block" : "none";
            baru.style.display = (selectedValue === "Unit Kerja Baru") ? "block" : "none";
        }

        document.addEventListener("DOMContentLoaded", function () {
            @foreach($mutasi as $item)
                toggleUnitKerjaModal('{{ $item->id }}');
            @endforeach


        });

        // Jalankan fungsi ketika modal dibuka
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('show.bs.modal', function () {
                let modalId = this.getAttribute('id').replace('edit', '');
                toggleUnitKerjaModal(modalId);
            });
        });

    </script>

    <script>
        $(document).ready(function () {
            $('#search-input').on('keyup', function () {
                let searchValue = $(this).val();
                $.ajax({
                    url: "{{ route('mutasi.search') }}",
                    type: "GET",
                    data: {
                        search: searchValue
                    },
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
                            $('#golongan').val(response.golongan);
                        }
                    });
                } else {
                    $('#golongan').val('');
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
        document.getElementById("unit_kerja").addEventListener("change", function () {
            var selectedValue = this.value;
            var lamaInputs = document.querySelectorAll("#unit-kerja-lama input, #unit-kerja-lama select");
            var baruInputs = document.querySelectorAll("#unit-kerja-baru input, #unit-kerja-baru select");

            if (selectedValue === "Unit Kerja Lama") {
                lamaInputs.forEach(input => input.removeAttribute("disabled"));
                baruInputs.forEach(input => input.setAttribute("disabled", "disabled"));
            } else {
                baruInputs.forEach(input => input.removeAttribute("disabled"));
                lamaInputs.forEach(input => input.setAttribute("disabled", "disabled"));
            }
        });

        document.getElementById("form-id").addEventListener("submit", function () {
            if (document.getElementById("unit_kerja").value === "lama") {
                document.getElementById("unit-kerja-baru").remove();
            } else {
                document.getElementById("unit-kerja-lama").remove();
            }
        });

    </script>

    <script>
        $(document).ready(function () {
            $('#search-input').on('keyup', function () {
                let query = $(this).val();

                $.ajax({
                    url: "{{ route('mutasi.search') }}",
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
                                                <td>${value.golongan}</td>
                                                <td>${value.unit_kerja}</td>
                                                <td class="d-flex align-items-center gap-2">
                                                    <a href="/mutasi/${value.id}/report" class="btn btn-danger">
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
                                                    <form action="/mutasi/${value.id}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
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