<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - MentalUX</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('/logo.png') }}" type="image/x-icon">
    
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 100px 0 50px;
            margin-top: 60px;
        }
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

    @include('navbar')

    <section class="dashboard-header text-center">
        <div class="container">
            <h1 class="fw-bold">Welcome back, {{ Auth::user()->username }}!</h1>
            <p class="opacity-75">Customer Dashboard</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 fa-lg text-success"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="card stat-card h-100 p-3">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-primary bg-opacity-10 text-primary me-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">My Profile ({{ Auth::user()->username }})</h6>
                                    <h5 class="fw-bold mb-0" style="font-size: 0.95rem;">{{ Auth::user()->email }}</h5>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-outline-primary rounded-circle" data-bs-toggle="modal" data-bs-target="#editProfileModal" title="Ubah Profil">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    @php
                        $activeNowCount = isset($activeConsultations)
                            ? $activeConsultations->filter(fn($c) => !\App\Support\ConsultationSchedule::isUpcoming($c) && !\App\Support\ConsultationSchedule::isPendingUrgent($c))->count()
                            : 0;
                        $upcomingCount = isset($activeConsultations)
                            ? $activeConsultations->filter(fn($c) => \App\Support\ConsultationSchedule::isUpcoming($c))->count()
                            : 0;
                        $pendingUrgentCount = isset($activeConsultations)
                            ? $activeConsultations->filter(fn($c) => \App\Support\ConsultationSchedule::isPendingUrgent($c))->count()
                            : 0;
                    @endphp
                    <div class="card stat-card h-100 p-3">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-circle bg-success bg-opacity-10 text-success me-3">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">My Sessions</h6>
                                <h5 class="fw-bold mb-0" style="font-size: 0.95rem;">
                                    @if($activeNowCount > 0 || $upcomingCount > 0)
                                        {{ $activeNowCount }} Active • {{ $upcomingCount }} Upcoming
                                    @else
                                        No Active Session
                                    @endif
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card h-100 p-3">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold mb-1">Need Help?</h6>
                                <p class="text-muted small mb-0">Book a psychologist now</p>
                            </div>
                            <a href="{{ route('psychologist.index') }}" class="btn btn-primary rounded-pill btn-sm px-3">
                                Find Expert
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Active & Upcoming Consultations Section --}}
            @if(isset($activeConsultations) && $activeConsultations->count() > 0)
            <div class="mt-5">
                <h4 class="fw-bold mb-3"><i class="fas fa-comments text-primary me-2"></i>My Consultations</h4>
                <div class="row g-3">
                    @foreach($activeConsultations as $consult)
                    @php
                        $window = \App\Support\ConsultationSchedule::parseWindow($consult->scheduled_date ?? null, $consult->scheduled_time ?? null);
                        $scheduledDateObj = $window['start'];
                        $isPendingUrgent = \App\Support\ConsultationSchedule::isPendingUrgent($consult);
                        $isUpcoming = \App\Support\ConsultationSchedule::isUpcoming($consult);
                    @endphp
                    <div class="col-md-6">
                        <div class="card stat-card p-3 {{ $isPendingUrgent ? 'border border-danger border-opacity-25' : '' }}">
                            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($consult->psychologist_name) }}&background=random" 
                                         class="rounded-circle me-3" width="50" height="50" alt="Doctor">
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $consult->psychologist_name }}</h6>
                                        @if($scheduledDateObj)
                                            <small class="text-muted d-block">
                                                <i class="fas fa-calendar-alt text-primary me-1"></i>
                                                {{ $scheduledDateObj->translatedFormat('D, d M Y') }}
                                                @if(!empty($consult->scheduled_time))
                                                    • {{ $consult->scheduled_time }}
                                                @endif
                                            </small>
                                        @endif
                                        <div class="mt-1 d-flex flex-wrap gap-1 align-items-center">
                                            @if($isPendingUrgent)
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-bolt me-1"></i> Urgent • Menunggu Konfirmasi Psikolog
                                                </span>
                                            @elseif($isUpcoming)
                                                <span class="badge bg-warning bg-opacity-15 text-warning-emphasis rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-clock me-1"></i> Upcoming
                                                </span>
                                            @else
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-circle me-1" style="font-size: 6px;"></i> Active
                                                </span>
                                            @endif

                                            @if(($consult->cancel_status ?? null) === 'pending')
                                                <span class="badge bg-secondary bg-opacity-15 text-dark rounded-pill px-2 py-1" style="font-size: 0.7rem;" title="Alasan: {{ $consult->cancel_reason }}">
                                                    <i class="fas fa-hourglass-half me-1 text-warning"></i> Cancel: Menunggu ACC Admin
                                                </span>
                                            @elseif(($consult->cancel_status ?? null) === 'rejected')
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                                    <i class="fas fa-times-circle me-1"></i> Pengajuan Cancel Ditolak
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column align-items-end gap-1">
                                    @if($isPendingUrgent)
                                        <button type="button" class="btn btn-outline-danger rounded-pill btn-sm px-3" disabled title="Menunggu konfirmasi dari psikolog">
                                            <i class="fas fa-hourglass-half me-1"></i> Menunggu
                                        </button>
                                    @elseif($isUpcoming)
                                        <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm px-3" disabled title="Chat baru dapat dibuka pada {{ $scheduledDateObj->format('d M Y H:i') }} WIB">
                                            <i class="fas fa-lock me-1"></i> {{ $scheduledDateObj->format('d M, H:i') }}
                                        </button>
                                    @else
                                        <a href="{{ route('chat.room', $consult->id) }}" 
                                           class="btn btn-primary rounded-pill btn-sm px-3">
                                            <i class="fas fa-comment-dots me-1"></i> Continue Chat
                                        </a>
                                    @endif

                                    @if(($consult->cancel_status ?? null) === 'pending')
                                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none p-0" style="font-size: 0.75rem;" disabled>
                                            <i class="fas fa-clock me-1"></i> Menunggu ACC Cancel
                                        </button>
                                    @elseif(empty($consult->has_chatted))
                                        <button type="button"
                                                class="btn btn-link btn-sm text-danger text-decoration-none p-0 btn-open-cancel-modal"
                                                style="font-size: 0.76rem;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#cancelBookingModal"
                                                data-cancel-url="{{ route('customer.consultation.cancel', $consult->id) }}"
                                                data-doctor="{{ $consult->psychologist_name }}">
                                            <i class="fas fa-times-circle me-1"></i> Cancel Booking
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Cancelled Consultations Section --}}
            @if(isset($cancelledConsultations) && $cancelledConsultations->count() > 0)
            <div class="mt-4">
                <h5 class="fw-bold mb-3 text-muted"><i class="fas fa-ban text-danger me-2"></i>Cancelled Bookings</h5>
                <div class="row g-3">
                    @foreach($cancelledConsultations as $consult)
                    <div class="col-md-6">
                        <div class="card stat-card p-3 opacity-75">
                            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($consult->psychologist_name) }}&background=random"
                                         class="rounded-circle me-3" width="46" height="46" alt="Doctor">
                                    <div>
                                        <h6 class="fw-bold mb-0">{{ $consult->psychologist_name }}</h6>
                                        @if(!empty($consult->scheduled_date))
                                            <small class="text-muted d-block">
                                                {{ \Carbon\Carbon::parse($consult->scheduled_date, 'Asia/Jakarta')->translatedFormat('D, d M Y') }}
                                                @if(!empty($consult->scheduled_time))
                                                    • {{ $consult->scheduled_time }}
                                                @endif
                                            </small>
                                        @endif
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 mt-1" style="font-size: 0.72rem;">
                                            <i class="fas fa-ban me-1"></i> Cancelled
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="text-center mt-5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger px-4">
                        <i class="fas fa-sign-out-alt me-2"></i> Log Out
                    </button>
                </form>
            </div>

        </div>
    </section>

    <!-- Modal Edit Profil Customer -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="editProfileModalLabel"><i class="fas fa-user-edit text-primary me-2"></i>Ubah Profil Saya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control rounded-3" name="username" value="{{ Auth::user()->username }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control rounded-3" name="email" value="{{ Auth::user()->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru (Opsional)</label>
                            <input type="password" class="form-control rounded-3" name="password" placeholder="Kosongkan jika tidak ingin diubah" minlength="6">
                            <small class="text-muted">Isi hanya jika Anda ingin mengganti password login.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Ajukan Cancel Booking -->
    <div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="cancelBookingModalLabel">
                        <i class="fas fa-calendar-times me-2"></i>Ajukan Pembatalan Booking
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="cancelBookingForm" method="POST" action="">
                    @csrf
                    <div class="modal-body py-3">
                        <p class="text-muted small mb-3">
                            Pembatalan sesi dengan <strong id="cancelDoctorName" class="text-dark">Psikolog</strong> memerlukan persetujuan (ACC) dari Admin terlebih dahulu.
                        </p>

                        <div class="mb-2 d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill cancel-preset-btn" data-reason="Ada keperluan mendadak yang tidak bisa ditinggalkan">Keperluan mendadak</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill cancel-preset-btn" data-reason="Salah memilih tanggal atau jam konsultasi">Salah pilih jadwal</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill cancel-preset-btn" data-reason="Ingin mengganti jadwal atau psikolog lain">Ganti jadwal/psikolog</button>
                        </div>

                        <div class="mb-2">
                            <label for="cancelReasonInput" class="form-label fw-semibold small">Alasan Pembatalan <span class="text-danger">*</span></label>
                            <textarea class="form-control rounded-3" id="cancelReasonInput" name="cancel_reason" rows="3" minlength="5" maxlength="500" placeholder="Tuliskan alasan pembatalan booking Anda..." required></textarea>
                            <small class="text-muted">Minimal 5 karakter. Setelah di-ACC Admin, kuota booking Anda akan dikembalikan.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Kirim Pengajuan Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/script.js"></script>
    <script>
        document.querySelectorAll('.btn-open-cancel-modal').forEach(btn => {
            btn.addEventListener('click', function () {
                const form = document.getElementById('cancelBookingForm');
                const doctorEl = document.getElementById('cancelDoctorName');
                const textarea = document.getElementById('cancelReasonInput');
                if (form) form.action = this.getAttribute('data-cancel-url');
                if (doctorEl) doctorEl.textContent = this.getAttribute('data-doctor') || 'Psikolog';
                if (textarea) textarea.value = '';
            });
        });

        document.querySelectorAll('.cancel-preset-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const textarea = document.getElementById('cancelReasonInput');
                if (textarea) {
                    textarea.value = this.getAttribute('data-reason');
                    textarea.focus();
                }
            });
        });
    </script>
    @if(!empty($pendingUrgentCount) && $pendingUrgentCount > 0)
    <script>
        // Auto-refresh tiap 10 detik saat ada permintaan Urgent menunggu konfirmasi psikolog
        setTimeout(() => window.location.reload(), 10000);
    </script>
    @endif
</body>
</html>