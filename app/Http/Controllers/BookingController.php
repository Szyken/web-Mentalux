<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{   

    public function show($psikolog_name)
    {
        // Data Jam
        $timeSlots = [
            "10.00 - 12.00 WIB",
            "13.00 - 15.00 WIB",
            "16.00 - 18.00 WIB",
            "19.00 - 21.00 WIB",
        ];

        // urldecode buat ngilangin %20 dari URL
        $name = urldecode($psikolog_name);

        // Ambil data detail psikolog dari database
        $psikolog = DB::table('psychologists')->where('name', $name)->first();

        if ($psikolog) {
            // Cari akun psychologist di tabel account
            $psychologistAccount = DB::table('account')
                ->whereRaw('LOWER(role) = ?', ['psychologist'])
                ->where(function($query) use ($name) {
                    $query->where('username', 'LIKE', '%' . $name . '%')
                          ->orWhereRaw('LOWER(?) LIKE CONCAT("%", LOWER(username), "%")', [$name]);
                })
                ->first();

            if ($psychologistAccount) {
                // CEK APAKAH USER LOGGED IN ADALAH PSIKOLOG INI SENDIRI!
                if (Auth::check() && Auth::id() === $psychologistAccount->id) {
                    return redirect()->route('psychologist.index')
                        ->with('error', 'Anda tidak dapat melakukan booking atau berkonsultasi dengan diri Anda sendiri!');
                }

                // Cek apakah ada sertifikat dengan status approved
                $isApproved = DB::table('psychologist_certificates')
                    ->where('psychologist_id', $psychologistAccount->id)
                    ->where('status', 'approved')
                    ->exists();

                if (!$isApproved) {
                    return redirect()->route('psychologist.index')
                        ->with('error', 'Maaf, psikolog ini belum terverifikasi oleh Admin dan belum bisa menerima konsultasi!');
                }
            } else {
                return redirect()->route('psychologist.index')
                    ->with('error', 'Maaf, akun login untuk psikolog ini belum terdaftar di platform!');
            }
        }

        // Hitung kuota booking user dalam 7 hari (1 minggu) ke depan & tanggal yang sudah dibooking
        $quotaResetAt = Auth::user()->quota_reset_at ?? null;
        $existingBookings = \App\Support\ConsultationSchedule::weeklyBookingsQuery(Auth::id(), $quotaResetAt)
            ->selectRaw('COALESCE(scheduled_date, DATE(created_at)) as booking_date')
            ->get();

        $bookedDates = $existingBookings->pluck('booking_date')->unique()->values()->all();
        $weeklyBookingCount = $existingBookings->count();
        $reachedWeeklyLimit = $weeklyBookingCount >= \App\Support\ConsultationSchedule::WEEKLY_TOKEN_LIMIT;

        return view('booking', compact('name', 'timeSlots', 'psikolog', 'bookedDates', 'weeklyBookingCount', 'reachedWeeklyLimit'));
    }

    public function store(Request $request)
    {
        $today = \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d');
        $maxDate = \Carbon\Carbon::today('Asia/Jakarta')->addDays(6)->format('Y-m-d');

        // Validasi (jangka waktu booking maksimal 7 hari / 1 minggu ke depan)
        $data = $request->validate([
            'psikolog_name' => 'required',
            'tanggal' => ['required', 'date', 'after_or_equal:' . $today, 'before_or_equal:' . $maxDate],
            'jam' => 'required',
        ], [
            'tanggal.after_or_equal' => 'Tanggal konsultasi tidak boleh sebelum hari ini.',
            'tanggal.before_or_equal' => 'Pendaftaran jadwal hanya tersedia maksimal 7 hari (1 minggu) ke depan. Jadwal bulan depan atau tahun depan belum dibuka.',
        ]);

        // Cek batas maksimal 2 booking dalam 1 minggu (7 hari)
        $quotaResetAt = Auth::user()->quota_reset_at ?? null;
        $weeklyBookingCount = \App\Support\ConsultationSchedule::weeklyBookingsQuery(Auth::id(), $quotaResetAt)->count();

        if ($weeklyBookingCount >= \App\Support\ConsultationSchedule::WEEKLY_TOKEN_LIMIT) {
            return back()
                ->withErrors(['tanggal' => 'Batas booking tercapai! Anda sudah memiliki maksimal 2 jadwal konsultasi dalam 1 minggu ini.'])
                ->withInput();
        }

        // Cek apakah customer sudah booking pada tanggal yang sama (maksimal 1 booking per hari)
        $alreadyBookedThatDay = \App\Support\ConsultationSchedule::weeklyBookingsQuery(Auth::id(), $quotaResetAt)
            ->whereRaw('COALESCE(scheduled_date, DATE(created_at)) = ?', [$data['tanggal']])
            ->exists();

        if ($alreadyBookedThatDay) {
            return back()
                ->withErrors(['tanggal' => 'Anda sudah memiliki jadwal booking pada tanggal tersebut. Setiap akun hanya dapat booking 1 kali per hari.'])
                ->withInput();
        }

        $isUrgent = ($data['jam'] === 'Saya Butuh Sekarang (Urgent)');
        $data['is_urgent'] = $isUrgent;

        if ($isUrgent && $data['tanggal'] !== $today) {
            return back()
                ->withErrors(['jam' => 'Opsi "Saya Butuh Sekarang (Urgent)" hanya tersedia untuk hari ini.'])
                ->withInput();
        }

        // Cek jika booking reguler untuk hari ini, pastikan jam sesi belum lewat (real-time WIB)
        $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
        if (!$isUrgent && $data['tanggal'] === $nowWib->format('Y-m-d')) {
            if (preg_match('/-\s*(\d{2})\.(\d{2})/', $data['jam'], $matches)) {
                $slotEnd = \Carbon\Carbon::today('Asia/Jakarta')->setTime((int) $matches[1], (int) $matches[2]);
                if ($nowWib->greaterThanOrEqualTo($slotEnd)) {
                    return back()
                        ->withErrors(['jam' => 'Slot jam ' . $data['jam'] . ' untuk hari ini sudah lewat. Silakan pilih jam atau hari lain.'])
                        ->withInput();
                }
            }
        }

        $data['price'] = 'Rp 200.000';

        // Simpan ke session agar tetap tersedia saat konfirmasi pembayaran
        session()->put('bookingData', $data);

        return redirect('/payment');
    }


    public function payment()
    {
        // Ambil data dari session
        $booking = session('bookingData');

        if (!$booking) {
            return redirect('/');
        }

        return view('payment', compact('booking'));
    }

    public function chat(Request $request)
    {
        $user = Auth::user();

        // Ambil nama dokter dari URL (?doctor=...)
        $doctorName = $request->query('doctor');

        if (!$doctorName) {
            $booking = session('bookingData');
            $doctorName = $booking['psikolog_name'] ?? null;
        }

        // Kalau kosong, pake Default
        if (!$doctorName) {
            $doctorName = 'Dr. Dicky Oktrianda'; 
        }

        // Bersihkan format URL
        $doctorName = urldecode($doctorName);

        // Cari psychologist_id dari tabel account berdasarkan nama psikolog
        // Coba cocokkan dengan tabel psychologists dulu, lalu cari di account
        $psychologistAccount = null;
        
        // Cari di tabel account yang role-nya Psychologist
        $psychologistAccount = DB::table('account')
            ->whereRaw('LOWER(role) = ?', ['psychologist'])
            ->where(function($query) use ($doctorName) {
                $query->where('username', 'LIKE', '%' . $doctorName . '%')
                      ->orWhereRaw('LOWER(?) LIKE CONCAT("%", LOWER(username), "%")', [$doctorName]);
            })
            ->first();

        $psychologistId = $psychologistAccount->id ?? null;

        if ($psychologistId) {
            // CEK APAKAH USER LOGGED IN ADALAH PSIKOLOG INI SENDIRI!
            if ($user->id === $psychologistId) {
                return redirect()->route('psychologist.index')
                    ->with('error', 'Anda tidak dapat berkonsultasi dengan diri Anda sendiri!');
            }

            // Cek apakah ada sertifikat dengan status approved
            $isApproved = DB::table('psychologist_certificates')
                ->where('psychologist_id', $psychologistId)
                ->where('status', 'approved')
                ->exists();

            if (!$isApproved) {
                return redirect()->route('psychologist.index')
                    ->with('error', 'Gagal! Psikolog ini belum terverifikasi oleh Admin.');
            }
        } else {
            return redirect()->route('psychologist.index')
                ->with('error', 'Gagal! Akun login Psikolog tidak ditemukan atau belum aktif.');
        }

        $booking = session('bookingData');
        $today = \Carbon\Carbon::today('Asia/Jakarta')->format('Y-m-d');
        $maxDate = \Carbon\Carbon::today('Asia/Jakarta')->addDays(6)->format('Y-m-d');

        $scheduledDate = $booking['tanggal'] ?? $request->query('tanggal') ?? $today;
        $scheduledTime = $booking['jam'] ?? $request->query('jam') ?? null;
        $isUrgent = !empty($booking['is_urgent'])
            || $request->query('urgent') == '1'
            || ($scheduledTime === 'Saya Butuh Sekarang (Urgent)');

        if ($isUrgent) {
            $scheduledDate = $today;
            $scheduledTime = 'Urgent (Menunggu Konfirmasi)';
        }

        // Cek apakah sudah ada konsultasi aktif dengan psikolog ini pada tanggal yang sama
        $existingConsultation = DB::table('consultations')
            ->where('patient_id', $user->id)
            ->where('psychologist_name', $doctorName)
            ->whereRaw('COALESCE(scheduled_date, DATE(created_at)) = ?', [$scheduledDate])
            ->where('status', 'active')
            ->first();

        if ($existingConsultation) {
            session()->forget('bookingData');
            if (\App\Support\ConsultationSchedule::isPendingUrgent($existingConsultation)) {
                return redirect()->route('dashboard.customer')
                    ->with('success', "Permintaan konsultasi Urgent Anda ke {$doctorName} sudah terkirim dan sedang menunggu konfirmasi psikolog.");
            }
            if (\App\Support\ConsultationSchedule::isUpcoming($existingConsultation)) {
                $formattedDate = \Carbon\Carbon::parse($scheduledDate, 'Asia/Jakarta')->translatedFormat('l, d M Y');
                return redirect()->route('dashboard.customer')
                    ->with('success', "Jadwal konsultasi dengan {$doctorName} berstatus Upcoming. Sesi chat baru dapat dibuka pada {$formattedDate}" . ($scheduledTime ? " pukul {$scheduledTime}" : '') . ".");
            }
            return redirect()->route('chat.room', $existingConsultation->id);
        }

        // Validasi ulang batas 1 booking/hari & maksimal 2 booking/minggu
        $quotaResetAt = $user->quota_reset_at ?? null;
        $alreadyBookedThatDay = \App\Support\ConsultationSchedule::weeklyBookingsQuery($user->id, $quotaResetAt)
            ->whereRaw('COALESCE(scheduled_date, DATE(created_at)) = ?', [$scheduledDate])
            ->exists();

        if ($alreadyBookedThatDay) {
            session()->forget('bookingData');
            return redirect()->route('dashboard.customer')
                ->with('access_restricted', 'Anda sudah memiliki jadwal booking pada tanggal tersebut. Setiap akun hanya dapat booking 1 kali per hari.');
        }

        $weeklyBookingCount = \App\Support\ConsultationSchedule::weeklyBookingsQuery($user->id, $quotaResetAt)->count();

        if ($weeklyBookingCount >= 2) {
            session()->forget('bookingData');
            return redirect()->route('dashboard.customer')
                ->with('access_restricted', 'Batas booking tercapai! Anda sudah memiliki maksimal 2 jadwal konsultasi dalam 1 minggu ini.');
        }

        // Buat konsultasi baru dengan jadwal yang dipilih
        $consultationId = DB::table('consultations')->insertGetId([
            'patient_id' => $user->id,
            'psychologist_id' => $psychologistId,
            'psychologist_name' => $doctorName,
            'scheduled_date' => $scheduledDate,
            'scheduled_time' => $scheduledTime,
            'is_urgent' => $isUrgent,
            'urgent_status' => $isUrgent ? 'pending' : null,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Untuk booking reguler, langsung buat pesan pembuka; untuk Urgent, dibuat saat psikolog menerima
        if (!$isUrgent) {
            DB::table('chat_messages')->insert([
                'consultation_id' => $consultationId,
                'sender_id' => $psychologistId ?? $user->id,
                'sender_role' => 'psychologist',
                'message' => "Halo, selamat datang! 👋\nSaya {$doctorName}. Bagaimana perasaan Anda hari ini? Ada yang bisa saya bantu?",
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        session()->forget('bookingData');

        // Jika Urgent: tunggu konfirmasi psikolog dulu
        if ($isUrgent) {
            return redirect()->route('dashboard.customer')
                ->with('success', "Permintaan konsultasi Urgent telah dikirim ke {$doctorName}! Silakan tunggu konfirmasi dari psikolog. Setelah diterima, tombol chat akan langsung aktif di dashboard Anda.");
        }

        // Jika belum masuk jam/hari konsul (Upcoming), chat belum bisa dibuka sekarang
        $window = \App\Support\ConsultationSchedule::parseWindow($scheduledDate, $scheduledTime);
        if ($window['start'] && \Carbon\Carbon::now('Asia/Jakarta')->lt($window['start'])) {
            $formattedDate = \Carbon\Carbon::parse($scheduledDate, 'Asia/Jakarta')->translatedFormat('l, d M Y');
            return redirect()->route('dashboard.customer')
                ->with('success', "Booking berhasil! Sesi dengan {$doctorName} berstatus Upcoming dan ruang chat baru terbuka pada {$formattedDate}" . ($scheduledTime ? " pukul {$scheduledTime}" : '') . ".");
        }

        // Redirect ke chat room jika sudah masuk jam konsul
        return redirect()->route('chat.room', $consultationId);
    }
}

