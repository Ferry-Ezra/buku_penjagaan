@extends('layouts.admin')

@section('title', 'Kepegawaian Dashboard')

@section('heading', 'Dashboard')

@section('style')
<style>
    .notification-card {
        transition: 0.3s;
        border-left: 5px solid #007bff;
    }

    .notification-card.unread {
        border-left: 5px solid #ff9800;
        background: #fff8e1;
    }

    .notification-card .icon {
        font-size: 20px;
        color: #007bff;
    }

    .notification-card.unread .icon {
        color: #ff9800;
    }

    .notification-card .message {
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    .notification-card .time {
        font-size: 12px;
        color: #777;
    }

    .pagination .page-link {
        color: #007bff;
        border: 1px solid #007bff;
    }

    .pagination .page-link:hover {
        background: #007bff;
        color: white;
    }

</style>

@endsection

@section('content')
<section class="row">
    <div class="col-12 col-lg-12">
        <div class="row">

            <!-- Pengajuan Cuti -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="d-flex align-items-center gap-4">
                            <div class="stats-icon purple d-flex align-items-center justify-content-center">
                                <i class="iconly-boldCalendar"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Pengajuan Cuti</h6>
                                <h6 class="font-extrabold mb-0">{{ $data['cuti'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kenaikan Pangkat -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="d-flex align-items-center gap-4">
                            <div class="stats-icon purple d-flex align-items-center justify-content-center">
                                <i class="iconly-boldShield-Done"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Kenaikan Pangkat</h6>
                                <h6 class="font-extrabold mb-0">{{ $data['pangkat'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kenaikan Gaji -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="d-flex align-items-center gap-4">
                            <div class="stats-icon purple d-flex align-items-center justify-content-center">
                                <i class="iconly-boldWallet"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Kenaikan Gaji</h6>
                                <h6 class="font-extrabold mb-0">{{ $data['gaji'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pensiun -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="d-flex align-items-center gap-4">
                            <div class="stats-icon purple d-flex align-items-center justify-content-center">
                                <i class="iconly-boldUser"></i>
                            </div>
                            <div>
                                <h6 class="text-muted font-semibold">Pensiun</h6>
                                <h6 class="font-extrabold mb-0">{{ $data['pensiun'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="container mt-3">
            <div class="row">
                <div class="col-12">
                    <h3 class="mb-3">Notifikasi</h3>
                </div>

                @foreach($data['notifications'] as $notif)
                @php
                $notifData = json_decode($notif->data, true);
                @endphp
                <div class="col-12">
                    <div class="card notification-card mb-3 {{ $notif->read_at ? 'read' : 'unread' }}">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon me-3">
                                <i class="bi bi-bell"></i>
                            </div>
                            <div class="content flex-grow-1">
                                <p class="message mb-1">
                                    <strong class="text-muted font-semibold">{{ $notifData['message'] ?? 'Tidak ada pesan' }}</strong>
                                </p>
                                <p class="time font-extrabold ">
                                    <i class="bi bi-clock"></i> {{ $notif->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
               
                <div class="col-12 mt-3 d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Results: {{ $data['notifications']->firstItem() }} - {{ $data['notifications']->lastItem() }} of
                        {{ $data['notifications']->total() }}
                    </div>

                
                    <div>
                        {{ $data['notifications']->links('pagination::bootstrap-5') }}
                    </div>

                    <div>
                        <form method="GET">
                            <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            </select>
                        </form>
                    </div>
                </div>

            </div>
        </div>


    </div>
</section>
@endsection
