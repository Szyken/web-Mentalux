<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psychologist Dashboard - MentalUX</title>
    <link rel="icon" href="{{ asset('/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6fb;
        }

        .dashboard-hero {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 40px 0;
            margin-top: 70px;
        }

        .stat-card-mini {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            transition: transform 0.3s, box-shadow 0.3s;
            background: white;
        }

        .stat-card-mini:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .icon-stat {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .appointment-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }

        .appointment-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        .appointment-card.has-unread {
            border-left: 4px solid #4e73df;
        }

        .unread-badge {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            animation: pulse-badge 2s infinite;
        }

        @keyframes pulse-badge {
            0% { box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(255, 107, 107, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 107, 107, 0); }
        }

        .btn-join-chat {
            background: linear-gradient(135deg, #4e73df, #224abe);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-join-chat:hover {
            background: linear-gradient(135deg, #3a5fc8, #1a3da0);
            transform: scale(1.05);
            color: white;
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.4);
        }

        .btn-join-ended {
            background: #e9ecef;
            color: #6c757d;
            cursor: default;
        }

        .btn-join-ended:hover {
            background: #e9ecef;
            color: #6c757d;
            transform: none;
            box-shadow: none;
        }

        .date-badge {
            background: linear-gradient(135deg, #f0f4ff, #e8eeff);
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            min-width: 80px;
        }

        .quick-menu-item {
            border: none !important;
            border-radius: 12px !important;
            margin-bottom: 4px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .quick-menu-item:hover {
            background-color: #f0f4ff !important;
            padding-left: 1.5rem !important;
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 3rem;
            color: #c5cfe0;
            margin-bottom: 15px;
        }

        .section-title {
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(135deg, #4e73df, #224abe);
            border-radius: 10px;
        }

        .notif-bell {
            position: relative;
            display: inline-block;
        }

        .notif-bell .bell-count {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 700;
        }
    </style>
</head>

<body>

    @include('navbar')

    {{-- Hero Section --}}
    <section class="dashboard-hero">
        <div class="container">
            <div class="d-flex align-items-center flex-wrap gap-3">
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 80px; height: 80px; font-size: 2rem; flex-shrink: 0;">
                    <i class="fas fa-user-md"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">
                        Dr. {{ auth()->user()->name ?? auth()->user()->username }}
                        @if(isset($verification) && $verification->status == 'approved')
                            <i class="fas fa-check-circle text-warning ms-2" title="Verified Psychologist" style="font-size: 1.2rem;"></i>
                        @endif
                    </h2>
                    <p class="mb-0 opacity-75">Clinical Psychologist</p>
                    <small class="d-inline-flex align-items-center gap-1 mt-1 px-2 py-1 rounded-pill" style="background: rgba(255,255,255,0.16); font-size: 0.78rem;">
                        <i class="fas fa-clock"></i>
                        <span id="psychologistLiveClock">Memuat waktu...</span>
                    </small>
                </div>

                <div class="ms-auto text-end d-none d-md-block">
                    <div class="d-flex align-items-center gap-3">
                        @if($totalUnread > 0)
                        <div class="notif-bell">
                            <i class="fas fa-bell fa-lg text-warning"></i>
                            <span class="bell-count">{{ $totalUnread }}</span>
                        </div>
                        @endif
                        <div>
                            <h4 class="fw-bold mb-0">{{ count($appointments) }}</h4>
                            <small>Total Consultations</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        
        {{-- Verification Status Alerts --}}
        <div class="mb-4">
            @if(isset($verification))
                @if($verification->status == 'pending')
                    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center" style="border-radius: 14px;">
                        <div class="fs-1 me-3"><i class="fas fa-clock"></i></div>
                        <div>
                            <strong>Dokumen Sedang Ditinjau</strong><br>
                            Tim admin kami sedang memverifikasi sertifikat Anda. Fitur konsultasi akan aktif setelah disetujui.
                        </div>
                    </div>
                @elseif($verification->status == 'rejected')
                    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center" style="border-radius: 14px;">
                        <div class="fs-1 me-3"><i class="fas fa-times-circle"></i></div>
                        <div>
                            <strong>Verifikasi Ditolak</strong><br>
                            Maaf, dokumen Anda ditolak. Alasan: {{ $verification->reject_reason ?? 'Dokumen tidak valid' }}.<br>
                            Silakan <a href="{{ route('psychologist.upload') }}" class="fw-bold text-danger text-decoration-underline">Upload Ulang</a>.
                        </div>
                    </div>
                @endif
            @else
                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center" style="border-radius: 14px;">
                    <div class="fs-1 me-3"><i class="fas fa-info-circle"></i></div>
                    <div>
                        <strong>Akun Belum Terverifikasi</strong><br>
                        Silakan upload sertifikat praktek Anda agar profil Anda muncul di pencarian user.
                        <a href="{{ route('psychologist.upload') }}" class="fw-bold text-primary text-decoration-underline ms-1">Upload Sekarang</a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-stat bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Active</small>
                            <h5 class="fw-bold mb-0">{{ collect($appointments)->where('status', 'Active')->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-stat bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Ended</small>
                            <h5 class="fw-bold mb-0">{{ collect($appointments)->where('status', 'Ended')->count() }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-stat bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Unread</small>
                            <h5 class="fw-bold mb-0">{{ $totalUnread }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card-mini p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-stat bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Total</small>
                            <h5 class="fw-bold mb-0">{{ count($appointments) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            {{-- Consultation List --}}
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 mb-4 align-items-center justify-content-between">
                    <h4 class="fw-bold mb-0 section-title">
                        <i class="fas fa-calendar-alt text-primary me-2"></i>Consultations
                    </h4>
                    <!-- Filter Dropdown (6 opsi) -->
                    @php
                        $appointmentsCol = collect($appointments);
                        $countAll = $appointmentsCol->count();
                        $countToday = $appointmentsCol->where('date_type', 'today')->count();
                        $countTomorrow = $appointmentsCol->where('date_type', 'tomorrow')->count();
                        $countWeek = $appointmentsCol->where('is_this_week', true)->count();
                        $countUpcoming = $appointmentsCol->where('status', 'Upcoming')->count();
                        $countActive = $appointmentsCol->where('status', 'Active')->count();
                        $countEnded = $appointmentsCol->where('status', 'Ended')->count();
                        $countCancelled = $appointmentsCol->where('status', 'Cancelled')->count();
                    @endphp
                    <div class="dropdown">
                        <button class="btn btn-white bg-white border rounded-pill shadow-sm px-3 py-2 dropdown-toggle d-flex align-items-center gap-2 fw-semibold text-dark"
                                type="button" id="consultationFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.88rem;">
                            <i class="fas fa-filter text-primary"></i>
                            <span id="currentFilterLabel">Semua ({{ $countAll }})</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2" aria-labelledby="consultationFilterDropdown" style="min-width: 210px;">
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 active filter-option"
                                        data-filter="all" data-label="Semua ({{ $countAll }})">
                                    <span><i class="fas fa-layer-group me-2 text-primary"></i>Semua</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">{{ $countAll }}</span>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="today" data-label="Hari Ini ({{ $countToday }})">
                                    <span><i class="fas fa-calendar-day me-2 text-info"></i>Hari Ini</span>
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill">{{ $countToday }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="tomorrow" data-label="Besok ({{ $countTomorrow }})">
                                    <span><i class="fas fa-calendar-plus me-2 text-warning"></i>Besok</span>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">{{ $countTomorrow }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="week" data-label="Minggu Ini ({{ $countWeek }})">
                                    <span><i class="fas fa-calendar-week me-2 text-primary"></i>Minggu Ini</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">{{ $countWeek }}</span>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="upcoming" data-label="Upcoming ({{ $countUpcoming }})">
                                    <span><i class="fas fa-clock me-2 text-warning"></i>Upcoming</span>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">{{ $countUpcoming }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="active" data-label="Aktif ({{ $countActive }})">
                                    <span><i class="fas fa-comments me-2 text-success"></i>Aktif</span>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $countActive }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="ended" data-label="Selesai ({{ $countEnded }})">
                                    <span><i class="fas fa-check-circle me-2 text-secondary"></i>Selesai</span>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">{{ $countEnded }}</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item rounded-3 d-flex align-items-center justify-content-between py-2 filter-option"
                                        data-filter="cancelled" data-label="Cancelled ({{ $countCancelled }})">
                                    <span><i class="fas fa-ban me-2 text-danger"></i>Cancelled</span>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">{{ $countCancelled }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                @forelse($appointments as $apt)
                <div class="appointment-card mb-3 {{ $apt['unread'] > 0 ? 'has-unread' : '' }} {{ ($apt['status'] === 'Pending Urgent') ? 'border border-danger border-opacity-50' : '' }} filter-item" 
                     data-date-type="{{ $apt['date_type'] }}" 
                     data-this-week="{{ !empty($apt['is_this_week']) ? '1' : '0' }}"
                     data-status="{{ strtolower($apt['status']) }}">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center gap-3">
                            {{-- Date Badge --}}
                            <div class="date-badge">
                                <small class="d-block text-muted" style="font-size: 0.75rem;">{{ $apt['date'] }}</small>
                                <strong class="text-primary" style="font-size: 0.9rem;">{{ $apt['time'] }}</strong>
                            </div>

                            {{-- Client Info --}}
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="fw-bold mb-0">{{ $apt['client'] }}</h6>
                                    @if($apt['unread'] > 0)
                                        <span class="unread-badge">{{ $apt['unread'] }}</span>
                                    @endif
                                </div>
                                <div class="mt-1">
                                    @if($apt['status'] == 'Pending Urgent')
                                        <span class="badge bg-danger bg-opacity-10 text-danger" style="font-size: 0.75rem;">
                                            <i class="fas fa-bolt me-1"></i> Urgent • Menunggu Konfirmasi
                                        </span>
                                    @elseif($apt['status'] == 'Active')
                                        <span class="badge bg-success bg-opacity-10 text-success" style="font-size: 0.75rem;">
                                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Active
                                        </span>
                                        @if(!empty($apt['is_urgent']))
                                            <span class="badge bg-danger bg-opacity-10 text-danger ms-1" style="font-size: 0.7rem;">Urgent</span>
                                        @endif
                                    @elseif($apt['status'] == 'Upcoming')
                                        <span class="badge bg-warning bg-opacity-15 text-warning-emphasis" style="font-size: 0.75rem;">
                                            <i class="fas fa-clock me-1" style="font-size: 9px;"></i> Upcoming
                                        </span>
                                    @elseif($apt['status'] == 'Cancelled')
                                        <span class="badge bg-danger bg-opacity-10 text-danger" style="font-size: 0.75rem;">
                                            <i class="fas fa-ban me-1" style="font-size: 9px;"></i> Cancelled
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size: 0.75rem;">
                                            <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Ended
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                            @if($apt['status'] == 'Pending Urgent')
                                <form action="{{ route('psychologist.consultation.accept-urgent', $apt['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success rounded-pill btn-sm px-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Terima &amp; Lanjutkan ke Chat
                                    </button>
                                </form>
                                <form action="{{ route('psychologist.consultation.reject-urgent', $apt['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger rounded-pill btn-sm px-3" title="Tolak Permintaan Urgent">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            @elseif($apt['status'] == 'Active')
                                <a href="{{ route('chat.room', $apt['id']) }}" class="btn-join-chat">
                                    <i class="fas fa-comment-dots"></i> Join Chat
                                </a>
                            @elseif($apt['status'] == 'Upcoming')
                                <button type="button" class="btn-join-chat btn-join-ended" disabled title="Chat baru terbuka saat jam konsultasi dimulai">
                                    <i class="fas fa-lock"></i> Upcoming
                                </button>
                            @elseif($apt['status'] == 'Cancelled')
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2" style="font-size: 0.78rem;">
                                    <i class="fas fa-ban me-1"></i> Dibatalkan
                                </span>
                                <form action="{{ route('psychologist.consultation.delete', $apt['id']) }}" method="POST" class="d-inline delete-consultation-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger rounded-circle p-2 d-flex align-items-center justify-content-center border-0 btn-delete-history" style="width: 38px; height: 38px;" title="Hapus Riwayat">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('chat.room', $apt['id']) }}" class="btn-join-chat btn-join-ended">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <form action="{{ route('psychologist.consultation.delete', $apt['id']) }}" method="POST" class="d-inline delete-consultation-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger rounded-circle p-2 d-flex align-items-center justify-content-center border-0 btn-delete-history" style="width: 38px; height: 38px;" title="Hapus Riwayat">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="appointment-card">
                    <div class="empty-state">
                        <i class="fas fa-inbox d-block"></i>
                        <h5 class="fw-bold text-muted">Belum Ada Konsultasi</h5>
                        <p class="text-muted small mb-0">Konsultasi dari pasien akan muncul di sini saat mereka memulai sesi.</p>
                    </div>
                </div>
                @endforelse

            </div>

            {{-- Quick Menu Sidebar --}}
            <div class="col-lg-4">
                <h4 class="fw-bold mb-4 section-title">
                    <i class="fas fa-bolt text-warning me-2"></i>Quick Menu
                </h4>
                <div class="list-group shadow-sm rounded-3 overflow-hidden">
                    <a href="{{ route('psychologist.upload') }}" class="list-group-item list-group-item-action py-3 quick-menu-item">
                        <i class="fas fa-certificate me-2 text-warning"></i> Upload Sertifikat
                    </a>
                    <a href="{{ route('dashboard.psychologist') }}" class="list-group-item list-group-item-action py-3 quick-menu-item">
                        <i class="fas fa-sync-alt me-2 text-primary"></i> Refresh Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="list-group-item list-group-item-action py-3 quick-menu-item text-danger fw-bold w-100 text-start bg-transparent border-0">
                            <i class="fas fa-sign-out-alt me-2"></i> Log Out
                        </button>
                    </form>
                </div>

                {{-- Tips Card --}}
                <div class="stat-card-mini p-4 mt-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-stat bg-info bg-opacity-10 text-info flex-shrink-0">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Tips</h6>
                            <p class="text-muted small mb-0">
                                Klik <strong>"Join Chat"</strong> untuk membuka ruang konsultasi dengan pasien. 
                                Badge merah menunjukkan pesan yang belum dibaca.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    {{-- Auto-refresh unread count & Advanced interactivity --}}
    <script>
        function refreshUnreadBadges() {
            fetch('/chat/unread-count', {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.total_unread > 0) {
                    // Update title
                    document.title = `(${data.total_unread}) Psychologist Dashboard - MentalUX`;
                } else {
                    document.title = 'Psychologist Dashboard - MentalUX';
                }
            })
            .catch(() => {});
        }

        // Real-time WIB Clock di Hero
        (function () {
            const liveClockEl = document.getElementById('psychologistLiveClock');
            if (!liveClockEl) return;

            function updateLiveClock() {
                const now = new Date();
                liveClockEl.textContent = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    weekday: 'long',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).format(now).replace(/\./g, ':') + ' WIB';
            }

            updateLiveClock();
            setInterval(updateLiveClock, 1000);
        })();

        // Refresh setiap 10 detik
        setInterval(refreshUnreadBadges, 10000);

        // Filter functionality (Dropdown)
        document.querySelectorAll('.filter-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.filter-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');

                const labelEl = document.getElementById('currentFilterLabel');
                if (labelEl) {
                    labelEl.textContent = this.getAttribute('data-label');
                }

                const filterValue = this.getAttribute('data-filter');
                const items = document.querySelectorAll('.filter-item');
                let visibleCount = 0;

                items.forEach(item => {
                    const dateType = item.getAttribute('data-date-type');
                    const isThisWeek = item.getAttribute('data-this-week') === '1';
                    const status = item.getAttribute('data-status');

                    let show = false;
                    if (filterValue === 'all') {
                        show = true;
                    } else if (filterValue === 'today' && dateType === 'today') {
                        show = true;
                    } else if (filterValue === 'tomorrow' && dateType === 'tomorrow') {
                        show = true;
                    } else if (filterValue === 'week' && isThisWeek) {
                        show = true;
                    } else if (filterValue === 'upcoming' && status === 'upcoming') {
                        show = true;
                    } else if (filterValue === 'active' && status === 'active') {
                        show = true;
                    } else if (filterValue === 'ended' && status === 'ended') {
                        show = true;
                    } else if (filterValue === 'cancelled' && status === 'cancelled') {
                        show = true;
                    }

                    if (show) {
                        item.style.display = 'block';
                        item.classList.add('chat-animate-in');
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('chat-animate-in');
                    }
                });

                // Show/hide empty state if no items match
                const emptyState = document.getElementById('filterEmptyState');
                if (visibleCount === 0) {
                    if (!emptyState) {
                        const noMatchHtml = `
                            <div id="filterEmptyState" class="appointment-card filter-empty-state w-100">
                                <div class="empty-state">
                                    <i class="fas fa-search d-block"></i>
                                    <h5 class="fw-bold text-muted">Tidak Ada Hasil</h5>
                                    <p class="text-muted small mb-0">Tidak ada konsultasi yang sesuai dengan filter ini.</p>
                                </div>
                            </div>
                        `;
                        document.querySelector('.col-lg-8').insertAdjacentHTML('beforeend', noMatchHtml);
                    } else {
                        emptyState.style.display = 'block';
                    }
                } else if (emptyState) {
                    emptyState.style.display = 'none';
                }
            });
        });

    </script>

    {{-- Toast feedback alerts --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
</body>

</html>