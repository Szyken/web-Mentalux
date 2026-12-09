<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cancel Booking - Admin MentalUX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('/logo.png') }}" type="image/x-icon">
</head>
<body class="bg-light">

    @include('navbar')

    <div class="container" style="margin-top: 115px; min-height: 65vh;">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-1">
                    <i class="fas fa-calendar-times text-danger me-2"></i>Pengajuan Cancel Booking
                </h2>
                <p class="text-muted mb-0">Tinjau alasan pembatalan dari customer sebelum memberikan ACC atau penolakan.</p>
            </div>
            <a href="{{ route('dashboard.admin') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Admin Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Psikolog</th>
                            <th>Jadwal Sesi</th>
                            <th style="min-width: 240px;">Alasan Pembatalan</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $req->patient_name ?? 'User #' . $req->patient_id }}</div>
                                <small class="text-muted">{{ $req->patient_email ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $req->psychologist_name }}</div>
                                @if(!empty($req->is_urgent))
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size: 0.7rem;">Urgent</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold small">
                                    {{ $req->scheduled_date ? \Carbon\Carbon::parse($req->scheduled_date, 'Asia/Jakarta')->translatedFormat('D, d M Y') : \Carbon\Carbon::parse($req->created_at)->format('d M Y') }}
                                </div>
                                <small class="text-muted">{{ $req->scheduled_time ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="small text-dark">{{ $req->cancel_reason }}</div>
                                @if($req->cancel_requested_at)
                                    <small class="text-muted" style="font-size: 0.72rem;">
                                        Diajukan: {{ \Carbon\Carbon::parse($req->cancel_requested_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if($req->cancel_status === 'pending')
                                    <span class="badge bg-warning bg-opacity-15 text-warning-emphasis rounded-pill px-3 py-2">
                                        <i class="fas fa-clock me-1"></i> Menunggu ACC
                                    </span>
                                @elseif($req->cancel_status === 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> Di-ACC (Dibatalkan)
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                        <i class="fas fa-times-circle me-1"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($req->cancel_status === 'pending')
                                    <div class="d-inline-flex gap-2">
                                        <form action="{{ route('admin.cancellations.approve', $req->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                                                <i class="fas fa-check me-1"></i> ACC Cancel
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.cancellations.reject', $req->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                                <i class="fas fa-times me-1"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <small class="text-muted">
                                        Selesai ditinjau
                                        @if($req->cancel_reviewed_at)
                                            <br>{{ \Carbon\Carbon::parse($req->cancel_reviewed_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                        @endif
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                Belum ada pengajuan pembatalan booking dari customer.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
