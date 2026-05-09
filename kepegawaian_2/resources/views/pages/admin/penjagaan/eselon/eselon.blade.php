@extends('layouts.admin')

@section('title', 'Kepegawaian Dashboard')

@section('heading', 'Eselon')

@section('content')

    <div class="d-flex align-items-center justify-content-between">
        {{-- Button Trigger Modal --}}
        <button class="btn btn-primary mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
            data-bs-toggle="modal" data-bs-target="#modal">
            Tambah Data
        </button>

        {{-- Button Report --}}
        <button class="btn btn-success mb-4 px-3 py-2 text-white rounded-3 fw-semibold d-flex align-items-center gap-2"
            onclick="location.href='{{ route('eselon.report') }}'"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                height="16" fill="currentColor" class="bi bi-file-earmark-pdf-fill" viewBox="0 0 16 16">
                <path
                    d="M5.523 12.424q.21-.124.459-.238a8 8 0 0 1-.45.606c-.28.337-.498.516-.635.572l-.035.012a.3.3 0 0 1-.026-.044c-.056-.11-.054-.216.04-.36.106-.165.319-.354.647-.548m2.455-1.647q-.178.037-.356.078a21 21 0 0 0 .5-1.05 12 12 0 0 0 .51.858q-.326.048-.654.114m2.525.939a4 4 0 0 1-.435-.41q.344.007.612.054c.317.057.466.147.518.209a.1.1 0 0 1 .026.064.44.44 0 0 1-.06.2.3.3 0 0 1-.094.124.1.1 0 0 1-.069.015c-.09-.003-.258-.066-.498-.256M8.278 6.97c-.04.244-.108.524-.2.829a5 5 0 0 1-.089-.346c-.076-.353-.087-.63-.046-.822.038-.177.11-.248.196-.283a.5.5 0 0 1 .145-.04c.013.03.028.092.032.198q.008.183-.038.465z" />
                <path fill-rule="evenodd"
                    d="M4 0h5.293A1 1 0 0 1 10 .293L13.707 4a1 1 0 0 1 .293.707V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2m5.5 1.5v2a1 1 0 0 0 1 1h2zM4.165 13.668c.09.18.23.343.438.419.207.075.412.04.58-.03.318-.13.635-.436.926-.786.333-.401.683-.927 1.021-1.51a11.7 11.7 0 0 1 1.997-.406c.3.383.61.713.91.95.28.22.603.403.934.417a.86.86 0 0 0 .51-.138c.155-.101.27-.247.354-.416.09-.181.145-.37.138-.563a.84.84 0 0 0-.2-.518c-.226-.27-.596-.4-.96-.465a5.8 5.8 0 0 0-1.335-.05 11 11 0 0 1-.98-1.686c.25-.66.437-1.284.52-1.794.036-.218.055-.426.048-.614a1.24 1.24 0 0 0-.127-.538.7.7 0 0 0-.477-.365c-.202-.043-.41 0-.601.077-.377.15-.576.47-.651.823-.073.34-.04.736.046 1.136.088.406.238.848.43 1.295a20 20 0 0 1-1.062 2.227 7.7 7.7 0 0 0-1.482.645c-.37.22-.699.48-.897.787-.21.326-.275.714-.08 1.103" />
            </svg>
            Report Data
        </button>
    </div>

    <form action="" method="GET" class="d-flex">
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
                        <th>Pangkat</th>
                        <th>Status Pensiun</th>
                        <th>Action</th>
                    </tr>
                    @forelse ($eselon as $data)
                        <tr>
                            <td>{{ $data->nip }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->golongan }}</td>
                            <td><span class="badge bg-success">{{ $data->status_pensiun }}</span></td>
                            <td class="d-flex  align-items-center gap-2">
                                <a href="{{ route('eselon.reportUser', $data->id) }}" class="btn btn-danger">
                                    <i class="bi bi-file-earmark-pdf text-white"></i>
                                </a>
                                <a href="" class="btn btn-info" data-bs-toggle="modal"
                                    data-bs-target="#detail{{ $data->id }}"><i class="bi bi-eye text-white"></i></a>
                                <a href="" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $data->id }}"><i class="bi bi-pencil-square text-white"></i></a>
                                <form action="{{ route('eselon.destroy', $data->id) }}" method="POST"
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
            <div class="modal-content p-3">
                <form action="{{ route('eselon.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-title">Tambah Data</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nip" class="fw-medium mb-2">NIP</label>
                                    <input type="text" class="form-control" id="nip" name="nip" required
                                        placeholder="Masukkan NIP Pegawai">
                                </div>
                                <div class="form-group">
                                    <label for="nama" class="fw-medium mb-2">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" required
                                        placeholder="Masukkan Nama Pegawai">
                                </div>
                                <div class="form-group">
                                    <label for="golongan" class="fw-medium mb-2">Golongan</label>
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
                                    <label for="esselon" class="fw-medium mb-2">Eselon</label>
                                    <select class="form-select" id="esselon" name="esselon">
                                        <option value="">--Pilih Eselon --</option>
                                        <option value="2">Eselon 2</option>
                                        <option value="3">Eselon 3</option>
                                        <option value="4">Eselon 4</option>
                                        <option value="Non-Eselon">Non Eselon</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir" class="fw-medium mb-2">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="usia_pensiun" class="fw-medium mb-2">Usia Pensiun</label>
                                    <input type="number" class="form-control" name="usia_pensiun" id="usia_pensiun"
                                        readonly>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_pensiun" class="fw-medium mb-2">Tanggal Pensiun</label>
                                    <input type="date" class="form-control" id="tanggal_pensiun" name="tanggal_pensiun"
                                        readonly>
                                </div>
                                <div class="form-group">
                                    <label for="status_pensiun" class="fw-medium mb-2">Status Pensiun</label>
                                    <input type="text" class="form-control" id="status_pensiun" name="status_pensiun"
                                        readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">
                            <span class="d-none d-sm-block">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
                            <span class="d-none d-sm-block">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Showing Edit Modal --}}
    @foreach ($eselon as $item)
        <div class="modal fade modal-borderless modal-lg" id="edit{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-scrollable" role="document">
                <div class="modal-content p-3">
                    <form action="{{ route('eselon.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title" id="modal-title">Edit Data</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nip" class="fw-medium mb-2">NIP</label>
                                        <input type="text" class="form-control" name="nip" required
                                            placeholder="Masukkan NIP Pegawai" value="{{ $item->nip }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="nama" class="fw-medium mb-2">Nama</label>
                                        <input type="text" class="form-control" name="nama" required
                                            placeholder="Masukkan Nama Pegawai" value="{{ $item->nama }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Golongan</label>
                                        <select class="form-select" name="golongan">
                                            <option value="">-- Pilih Tingkatan Golongan --</option>
                                            @foreach (['Golongan 1A' => '1A - Juru Muda', 'Golongan 1B' => '1B - Juru Muda Tingkat I', 'Golongan 1C' => '1C - Juru', 'Golongan 1D' => '1D - Juru Tingkat I', 'Golongan 2A' => '2A - Pengatur Muda', 'Golongan 2B' => '2B - Pengatur Muda Tingkat I', 'Golongan 2C' => '2C - Pengatur', 'Golongan 2D' => '2D - Pengatur Tingkat I', 'Golongan 3A' => '3A - Penata Muda', 'Golongan 3B' => '3B - Penata Muda Tingkat I', 'Golongan 3C' => '3C - Penata', 'Golongan 3D' => '3D - Penata Tingkat I', 'Golongan 4A' => '4A - Pembina Muda', 'Golongan 4B' => '4B - Pembina Muda Tingkat I', 'Golongan 4C' => '4C - Pembina', 'Golongan 4D' => '4D - Pembina Tingkat I',] as $key => $label)
                                                <option value="{{ $key }}" @selected($item->golongan == $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Eselon</label>
                                        <select class="form-select" name="esselon">
                                            <option value="">-- Pilih Eselon --</option>
                                            <option value="Esselon 2" @selected($item->esselon == 'Esselon 2')>Eselon 2</option>
                                            <option value="Esselon 3" @selected($item->esselon == 'Esselon 3')>Eselon 3</option>
                                            <option value="Esselon 4" @selected($item->esselon == 'Esselon 4')>Eselon 4</option>
                                            <option value="Non-Eselon" @selected($item->esselon == 'Non-Eselon')>Non Eselon</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tanggal_lahir" required
                                            value="{{ $item->tanggal_lahir }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Usia Pensiun</label>
                                        <input type="number" class="form-control" name="usia_pensiun" required min="1"
                                            placeholder="Masukkan Usia Pensiun" value="{{ $item->usia_pensiun }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Tanggal Pensiun</label>
                                        <input type="date" class="form-control" name="tanggal_pensiun" required
                                            value="{{ $item->tanggal_pensiun }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">Status Pensiun</label>
                                        <input type="text" class="form-control" name="status_pensiun" required
                                            placeholder="Masukkan Status Pensiun" value="{{ $item->status_pensiun }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary ms-1">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach


    {{-- Showing Detail Modal --}}
    @foreach ($eselon as $item)
        <div class="modal fade modal-borderless modal-lg" id="detail{{ $item->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-scrollable" role="document">
                <div class="modal-content p-3">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Data</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                @foreach (['NIP' => 'nip', 'Nama' => 'nama', 'Golongan' => 'golongan', 'Eselon' => 'esselon', 'Tanggal Lahir' => 'tanggal_lahir'] as $label => $field)
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">{{ $label }}</label>
                                        <input type="text" class="form-control" readonly value="{{ $item->$field }}">
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-md-6">
                                @foreach (['Usia Pensiun' => 'usia_pensiun', 'Tanggal Pensiun' => 'tanggal_pensiun', 'Status Pensiun' => 'status_pensiun'] as $label => $field)
                                    <div class="form-group">
                                        <label class="fw-medium mb-2">{{ $label }}</label>
                                        <input type="text" class="form-control" readonly value="{{ $item->$field }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach


@endsection

@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function hitungUsiaPensiun(esselon) {
                switch (esselon) {
                    case "2": return 60;
                    case "3": return 58;
                    case "4": return 58;
                    case "Non-Eselon": return 58;
                    default: return null;
                }
            }

            function updateTanggalPensiun() {
                const esselonInput = document.getElementById("esselon");
                const tanggalLahirInput = document.getElementById("tanggal_lahir");
                const usiaPensiunInput = document.getElementById("usia_pensiun");
                const tanggalPensiunInput = document.getElementById("tanggal_pensiun");
                const statusPensiunInput = document.getElementById("status_pensiun");

                if (esselonInput && tanggalLahirInput && usiaPensiunInput && tanggalPensiunInput && statusPensiunInput) {
                    esselonInput.addEventListener("change", function () {
                        if (tanggalLahirInput.value) {
                            let usiaPensiun = hitungUsiaPensiun(esselonInput.value);
                            if (usiaPensiun) {
                                usiaPensiunInput.value = usiaPensiun;

                                let tanggalLahir = new Date(tanggalLahirInput.value);
                                let tanggalPensiun = new Date(tanggalLahir);
                                tanggalPensiun.setFullYear(tanggalPensiun.getFullYear() + usiaPensiun);

                                tanggalPensiunInput.value = tanggalPensiun.toISOString().split("T")[0];

                                let today = new Date();
                                statusPensiunInput.value = (today >= tanggalPensiun) ? "Sudah Purna Tugas" : "Aktif";
                            }
                        }
                    });

                    tanggalLahirInput.addEventListener("change", function () {
                        if (esselonInput.value) {
                            let usiaPensiun = hitungUsiaPensiun(esselonInput.value);
                            if (usiaPensiun) {
                                usiaPensiunInput.value = usiaPensiun;

                                let tanggalLahir = new Date(tanggalLahirInput.value);
                                let tanggalPensiun = new Date(tanggalLahir);
                                tanggalPensiun.setFullYear(tanggalPensiun.getFullYear() + usiaPensiun);

                                tanggalPensiunInput.value = tanggalPensiun.toISOString().split("T")[0];

                                let today = new Date();
                                statusPensiunInput.value = (today >= tanggalPensiun) ? "Sudah Pensiun" : "Belum Pensiun";
                            }
                        }
                    });
                }
            }

            updateTanggalPensiun();
        });

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function hitungUsiaPensiun(esselon) {
                switch (esselon) {
                    case "Esselon 2": return 60;
                    case "Esselon 3": return 58;
                    case "Esselon 4": return 58;
                    case "Non-Eselon": return 58;
                    default: return null;
                }
            }

            function updateTanggalPensiun(modalId) {
                const modal = document.getElementById(modalId);
                if (!modal) return;

                const esselonInput = modal.querySelector("[name='esselon']");
                const tanggalLahirInput = modal.querySelector("[name='tanggal_lahir']");
                const usiaPensiunInput = modal.querySelector("[name='usia_pensiun']");
                const tanggalPensiunInput = modal.querySelector("[name='tanggal_pensiun']");
                const statusPensiunInput = modal.querySelector("[name='status_pensiun']");

                function hitungDanUpdate() {
                    if (esselonInput.value && tanggalLahirInput.value) {
                        let usiaPensiun = hitungUsiaPensiun(esselonInput.value);
                        if (usiaPensiun) {
                            usiaPensiunInput.value = usiaPensiun;

                            let tanggalLahir = new Date(tanggalLahirInput.value);
                            let tanggalPensiun = new Date(tanggalLahir);
                            tanggalPensiun.setFullYear(tanggalPensiun.getFullYear() + usiaPensiun);

                            tanggalPensiunInput.value = tanggalPensiun.toISOString().split("T")[0];

                            let today = new Date();
                            statusPensiunInput.value = (today >= tanggalPensiun) ? "Sudah Purna Tugas" : "Aktif";
                        }
                    }
                }

                // Event listener untuk perubahan pada eselon dan tanggal lahir
                esselonInput.addEventListener("change", hitungDanUpdate);
                tanggalLahirInput.addEventListener("change", hitungDanUpdate);

                // Jalankan saat modal dibuka
                modal.addEventListener("shown.bs.modal", hitungDanUpdate);
            }

            // Loop melalui semua modal edit yang ada
            document.querySelectorAll(".modal").forEach(modal => {
                updateTanggalPensiun(modal.id);
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function hitungUsiaPensiun(esselon) {
                switch (esselon) {
                    case "Esselon 2": return 60;
                    case "Esselon 3": return 58;
                    case "Esselon 4": return 58;
                    case "Non-Eselon": return 58;
                    
                    default: return null;
                }
            }

            function updateTanggalPensiun(modalId) {
                const modal = document.getElementById(modalId);
                if (!modal) return;

                const esselonInput = modal.querySelector("[name='esselon']");
                const tanggalLahirInput = modal.querySelector("[name='tanggal_lahir']");
                const usiaPensiunInput = modal.querySelector("[name='usia_pensiun']");
                const tanggalPensiunInput = modal.querySelector("[name='tanggal_pensiun']");
                const statusPensiunInput = modal.querySelector("[name='status_pensiun']");
                const form = modal.querySelector("form");

                function hitungDanUpdate() {
                    if (esselonInput.value && tanggalLahirInput.value) {
                        let usiaPensiun = hitungUsiaPensiun(esselonInput.value);
                        if (usiaPensiun) {
                            usiaPensiunInput.value = usiaPensiun;

                            let tanggalLahir = new Date(tanggalLahirInput.value);
                            let tanggalPensiun = new Date(tanggalLahir);
                            tanggalPensiun.setFullYear(tanggalPensiun.getFullYear() + usiaPensiun);

                            tanggalPensiunInput.value = tanggalPensiun.toISOString().split("T")[0];

                            let today = new Date();
                            statusPensiunInput.value = (today >= tanggalPensiun) ? "Sudah Purna Tugas" : "Aktif";
                        }
                    }
                }

                // Event listener untuk perubahan pada eselon dan tanggal lahir
                esselonInput.addEventListener("change", hitungDanUpdate);
                tanggalLahirInput.addEventListener("change", hitungDanUpdate);

                // Jalankan saat modal dibuka
                modal.addEventListener("shown.bs.modal", hitungDanUpdate);

                // Pastikan data terbaru dikirim ke backend
                if (form) {
                    form.addEventListener("submit", function () {
                        hitungDanUpdate(); // Pastikan perhitungan terbaru sebelum submit
                    });
                }
            }

            // Loop melalui semua modal edit yang ada
            document.querySelectorAll(".modal").forEach(modal => {
                updateTanggalPensiun(modal.id);
            });
        });
    </script>



    <script>
        $(document).ready(function () {
            $('#search-input').on('keyup', function () {
                let query = $(this).val();

                $.ajax({
                    url: "{{ route('eselon.search') }}",
                    type: "GET",
                    data: { 'search': query },
                    success: function (data) {
                        let tableBody = '';
                        if (data.length > 0) {
                            $.each(data, function (index, value) {
                                tableBody += `
                                                <tr>
                                                    <td>${value.nip}</td>
                                                    <td>${value.nama}</td>
                                                    <td>${value.golongan}</td>
                                                    <td><span class="badge bg-success">${value.status_pensiun}</span></td>
                                                    <td class="d-flex align-items-center gap-2">
                                                        <a href="/eselon/report/${value.id}" class="btn btn-danger">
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
                                                        <form action="/eselon/${value.id}" method="POST" onsubmit="return confirm('Are you sure?')">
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
                    }
                });
            });
        });
    </script>



@endsection