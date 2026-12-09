<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jadwal - MentalUX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
    <link rel="icon" href="{{ asset('/logo.png') }}" type="image/x-icon">
</head>
<body>

    @include('navbar') 

    <div class="container mb-5">
        <div class="booking-card">
            
            <div class="text-center mb-4">
                <h5 class="text-muted small mb-1">Booking Konsultasi</h5>
                <h3 class="fw-bold text-dark mb-2">Pilih Jadwal</h3>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-light border text-muted" style="font-size: 0.78rem;">
                    <i class="fas fa-clock text-primary"></i>
                    <span>Waktu Sekarang: <strong id="realtimeClockWib" class="text-dark">Memuat...</strong></span>
                </div>
            </div>

            <!-- Dokter Summary Card -->
            @if(isset($psikolog))
            <div class="d-flex align-items-center gap-3 p-3 mb-4 bg-primary bg-opacity-10 rounded-4" style="border: 1px solid rgba(75, 77, 237, 0.1);">
                <img src="{{ asset($psikolog->image) }}" class="rounded-circle shadow-sm border border-2 border-white" style="width: 65px; height: 65px; object-fit: cover;" alt="{{ $psikolog->name }}">
                <div>
                    <span class="badge bg-primary text-white rounded-pill mb-1" style="font-size: 0.65rem; font-weight: 600;">{{ $psikolog->role }}</span>
                    <h5 class="fw-bold text-dark mb-0" style="font-size: 1.05rem;">{{ $psikolog->name }}</h5>
                    <small class="text-muted" style="font-size: 0.8rem;"><i class="fas fa-heartbeat me-1 text-primary"></i> {{ $psikolog->specialist }}</small>
                </div>
            </div>
            @else
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">{{ $name }}</h3>
            </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 small">
                    <i class="fas fa-info-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @php
                $bookedDates = $bookedDates ?? [];
                $weeklyBookingCount = $weeklyBookingCount ?? 0;
                $reachedWeeklyLimit = $reachedWeeklyLimit ?? false;
            @endphp

            @if($reachedWeeklyLimit)
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 small d-flex align-items-start gap-2">
                    <i class="fas fa-calendar-times mt-1"></i>
                    <div>
                        <strong>Batas Booking Mingguan Tercapai ({{ $weeklyBookingCount }}/2)</strong><br>
                        Anda sudah memiliki 2 jadwal konsultasi dalam 1 minggu ini. Anda belum dapat membuat booking baru sampai periode minggu ini selesai.
                    </div>
                </div>
            @else
                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 mb-4 py-2 px-3 small d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-ticket-alt text-primary me-1"></i> Kuota booking minggu ini</span>
                    <strong class="text-primary">{{ $weeklyBookingCount }} / 2 terpakai</strong>
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST">
                @csrf 
                <input type="hidden" name="psikolog_name" value="{{ $name }}">

                <!-- Horizontal Scroll Date Selector -->
                @php
                    $days = [];
                    $englishDays = ['Sun' => 'Min', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab'];
                    $englishMonths = ['Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr', 'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agt', 'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'];
                    
                    $current = \Carbon\Carbon::today('Asia/Jakarta');
                    for ($i = 0; $i < 7; $i++) {
                        $rawDay = $current->format('D');
                        $rawMonth = $current->format('M');
                        
                        $dayLabel = $i === 0 ? 'Hari Ini' : ($i === 1 ? 'Besok' : ($englishDays[$rawDay] ?? $rawDay));
                        $monthLabel = $englishMonths[$rawMonth] ?? $rawMonth;

                        $days[] = [
                            'date_str' => $current->format('Y-m-d'),
                            'day_label' => $dayLabel,
                            'day_num' => $current->format('d'),
                            'month' => $monthLabel
                        ];
                        $current->addDay();
                    }
                @endphp

                <div class="mb-4">
                    <label class="fw-bold mb-1 ps-1 text-dark d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                        <i class="fas fa-calendar-day text-primary"></i> Pilih Tanggal Konsultasi
                    </label>
                    <p class="text-muted ps-1 mb-2" style="font-size: 0.78rem;">
                        <i class="fas fa-info-circle text-primary me-1"></i> Jadwal tersedia hingga <strong>7 hari</strong> ke depan (maks. <strong>1x/hari</strong> &amp; <strong>2x/minggu</strong>). Chat dibuka sesuai hari yang dipilih.
                    </p>
                    @php
                        $firstAvailableKey = null;
                        foreach ($days as $k => $item) {
                            if (!in_array($item['date_str'], $bookedDates, true)) {
                                $firstAvailableKey = $k;
                                break;
                            }
                        }
                    @endphp
                    <div class="scroll-date-container gap-2">
                        @foreach($days as $key => $d)
                            @php
                                $isAlreadyBooked = in_array($d['date_str'], $bookedDates, true);
                                $isDisabledDate = $isAlreadyBooked || $reachedWeeklyLimit;
                            @endphp
                            <div class="date-card-wrapper">
                                <input type="radio" class="btn-check date-slot-input" name="tanggal" id="date_{{ $key }}" value="{{ $d['date_str'] }}"
                                       {{ (!$reachedWeeklyLimit && $key === $firstAvailableKey) ? 'checked' : '' }}
                                       {{ $isDisabledDate ? 'disabled' : '' }} required>
                                <label class="date-card-label" for="date_{{ $key }}">
                                    <small class="day-name">{{ $d['day_label'] }}</small>
                                    <strong class="day-num">{{ $d['day_num'] }}</strong>
                                    <small class="month-name">{{ $isAlreadyBooked ? 'Booked' : $d['month'] }}</small>
                                </label>
                            </div>
                        @endforeach

                        {{-- Opsi Urgent: Saya Butuh Sekarang --}}
                        <div class="col-12">
                            <input type="radio" class="btn-check urgent-slot-input" name="jam" id="time_urgent" value="Saya Butuh Sekarang (Urgent)" {{ $reachedWeeklyLimit ? 'disabled' : '' }} required>
                            <label class="time-card-label urgent-card-label w-100" for="time_urgent">
                                <div class="d-flex align-items-center justify-content-between py-3 px-3 gap-3">
                                    <div class="d-flex align-items-center gap-3 text-start">
                                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                            <i class="fas fa-bolt fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-danger" style="font-size: 0.95rem;">Saya Butuh Sekarang (Urgent)</div>
                                            <small class="text-muted d-block" style="font-size: 0.76rem;">
                                                Khusus hari ini • Membutuhkan konfirmasi dari psikolog sebelum chat dibuka
                                            </small>
                                        </div>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 urgent-only-today-badge d-none" style="font-size: 0.7rem;">Hanya Hari Ini</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 2x2 Grid Time Slot Selector -->
                <div class="mb-4">
                    <label class="fw-bold mb-3 ps-1 text-dark d-flex align-items-center gap-2" style="font-size: 0.95rem;">
                        <i class="fas fa-clock text-primary"></i> Pilih Jam Konsultasi
                    </label>
                    <div class="row g-3">
                        @foreach($timeSlots as $key => $slot)
                            @php
                                $icon = 'fas fa-clock text-secondary';
                                $endHour = 21;
                                if (str_contains($slot, '10.00')) {
                                    $icon = 'fas fa-sun text-warning';
                                    $endHour = 12;
                                } elseif (str_contains($slot, '13.00')) {
                                    $icon = 'fas fa-cloud-sun text-primary';
                                    $endHour = 15;
                                } elseif (str_contains($slot, '16.00')) {
                                    $icon = 'fas fa-cloud-moon text-primary';
                                    $endHour = 18;
                                } elseif (str_contains($slot, '19.00')) {
                                    $icon = 'fas fa-moon text-indigo';
                                    $endHour = 21;
                                }
                            @endphp
                            <div class="col-6">
                                <input type="radio" class="btn-check time-slot-input" name="jam" id="time_{{ $key }}" value="{{ $slot }}" data-end-hour="{{ $endHour }}" required>
                                <label class="time-card-label" for="time_{{ $key }}">
                                    <div class="d-flex flex-column align-items-center gap-2 py-3 px-2">
                                        <i class="{{ $icon }} fa-lg mb-1"></i>
                                        <span class="slot-text">{{ $slot }}</span>
                                        <small class="slot-passed-badge text-danger fw-semibold d-none" style="font-size: 0.7rem;">Sudah Lewat</small>
                                    </div>
                                </label>
                            </div>
                        @endforeach

                        {{-- Opsi Urgent: Saya Butuh Sekarang --}}
                        <div class="col-12">
                            <input type="radio" class="btn-check urgent-slot-input" name="jam" id="time_urgent" value="Saya Butuh Sekarang (Urgent)" {{ $reachedWeeklyLimit ? 'disabled' : '' }} required>
                            <label class="time-card-label urgent-card-label w-100" for="time_urgent">
                                <div class="d-flex align-items-center justify-content-between py-3 px-3 gap-3">
                                    <div class="d-flex align-items-center gap-3 text-start">
                                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                            <i class="fas fa-bolt fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-danger" style="font-size: 0.95rem;">Saya Butuh Sekarang (Urgent)</div>
                                            <small class="text-muted d-block" style="font-size: 0.76rem;">
                                                Khusus hari ini • Membutuhkan konfirmasi dari psikolog sebelum chat dibuka
                                            </small>
                                        </div>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 urgent-only-today-badge d-none" style="font-size: 0.7rem;">Hanya Hari Ini</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-continue shadow" {{ $reachedWeeklyLimit ? 'disabled' : '' }}>
                    @if($reachedWeeklyLimit)
                        Batas 2 Booking Minggu Ini Tercapai <i class="fas fa-lock ms-1"></i>
                    @else
                        Lanjutkan Ke Pembayaran <i class="fas fa-arrow-right ms-1"></i>
                    @endif
                </button>
            </form>

        </div>
    </div>

    @include('footer')

    <style>
        .time-slot-input:disabled + .time-card-label,
        .date-slot-input:disabled + .date-card-label,
        .urgent-slot-input:disabled + .urgent-card-label {
            opacity: 0.45;
            cursor: not-allowed;
            background-color: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            transform: none !important;
            box-shadow: none !important;
        }
        .urgent-card-label {
            border: 1.5px dashed rgba(220, 53, 69, 0.45) !important;
            background: rgba(220, 53, 69, 0.03) !important;
        }
        .urgent-slot-input:checked + .urgent-card-label {
            border: 2px solid #dc3545 !important;
            background: rgba(220, 53, 69, 0.08) !important;
            box-shadow: 0 6px 18px rgba(220, 53, 69, 0.18) !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const clockEl = document.getElementById('realtimeClockWib');
            const dateInputs = document.querySelectorAll('input[name="tanggal"]');
            const timeInputs = document.querySelectorAll('.time-slot-input');

            function getWibParts() {
                const now = new Date();
                const parts = new Intl.DateTimeFormat('en-CA', {
                    timeZone: 'Asia/Jakarta',
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).formatToParts(now);

                const map = {};
                parts.forEach(p => { map[p.type] = p.value; });
                return {
                    dateStr: `${map.year}-${map.month}-${map.day}`,
                    hour: parseInt(map.hour, 10),
                    minute: parseInt(map.minute, 10),
                    display: new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'short',
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(now).replace(/\./g, ':') + ' WIB'
                };
            }

            function updateSlotAvailability() {
                const wib = getWibParts();
                const selectedDate = document.querySelector('input[name="tanggal"]:checked')?.value;
                const isToday = selectedDate === wib.dateStr;

                timeInputs.forEach(input => {
                    const endHour = parseInt(input.getAttribute('data-end-hour'), 10);
                    const label = document.querySelector(`label[for="${input.id}"]`);
                    const badge = label?.querySelector('.slot-passed-badge');
                    const isPassed = isToday && (wib.hour >= endHour);

                    input.disabled = isPassed;
                    if (isPassed && input.checked) {
                        input.checked = false;
                    }
                    if (badge) {
                        badge.classList.toggle('d-none', !isPassed);
                    }
                });

                // Opsi "Saya Butuh Sekarang (Urgent)" hanya aktif jika tanggal yang dipilih adalah Hari Ini
                const urgentInput = document.getElementById('time_urgent');
                const urgentBadge = document.querySelector('.urgent-only-today-badge');
                const reachedLimit = @json($reachedWeeklyLimit);
                if (urgentInput) {
                    const disableUrgent = reachedLimit || !isToday;
                    urgentInput.disabled = disableUrgent;
                    if (disableUrgent && urgentInput.checked) {
                        urgentInput.checked = false;
                    }
                    if (urgentBadge) {
                        urgentBadge.classList.toggle('d-none', isToday);
                    }
                }
            }

            function tickClock() {
                const wib = getWibParts();
                if (clockEl) {
                    clockEl.textContent = wib.display;
                }
            }

            dateInputs.forEach(input => input.addEventListener('change', updateSlotAvailability));

            tickClock();
            updateSlotAvailability();
            setInterval(tickClock, 1000);
            setInterval(updateSlotAvailability, 15000);
        })();
    </script>
</body>
</html>