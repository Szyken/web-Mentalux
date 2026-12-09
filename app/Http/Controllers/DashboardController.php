<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Dashboard Customer
    public function customer()
    {
        $user = Auth::user();

        // Ambil konsultasi aktif milik customer
        $activeConsultations = DB::table('consultations')
            ->where('patient_id', $user->id)
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        // Tandai konsultasi yang sudah pernah dipakai chat oleh customer (tidak bisa di-cancel lagi)
        $chattedIds = DB::table('chat_messages')
            ->whereIn('consultation_id', $activeConsultations->pluck('id'))
            ->where('sender_role', 'patient')
            ->distinct()
            ->pluck('consultation_id')
            ->all();

        $activeConsultations->transform(function ($consult) use ($chattedIds) {
            $consult->has_chatted = in_array($consult->id, $chattedIds, true);
            return $consult;
        });

        // Ambil riwayat booking yang sudah dibatalkan (di-ACC Admin) agar tampil sebagai Cancelled
        $cancelledConsultations = DB::table('consultations')
            ->where('patient_id', $user->id)
            ->where('cancel_status', 'approved')
            ->orderBy('cancel_reviewed_at', 'desc')
            ->limit(5)
            ->get();

        return view('customer_dashboard', compact('activeConsultations', 'cancelledConsultations'));
    }

    // Dashboard Psikolog
    public function psychologist()
    {
        // Ambil data user yang login
        $user = Auth::user();

        // Ambil konsultasi dari database
        $consultationsRaw = DB::table('consultations')
            ->where('psychologist_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Format data untuk view
        $appointments = [];
        foreach ($consultationsRaw as $consult) {
            // Ambil nama pasien
            $patient = DB::table('account')->where('id', $consult->patient_id)->first();

            // Hitung pesan belum dibaca dari pasien
            $unreadCount = DB::table('chat_messages')
                ->where('consultation_id', $consult->id)
                ->where('sender_role', 'patient')
                ->where('is_read', false)
                ->count();

            // Format tanggal dan jam berbasis GMT+7 Asia/Jakarta (utamakan scheduled_date jika ada)
            $scheduleDate = !empty($consult->scheduled_date)
                ? \Carbon\Carbon::parse($consult->scheduled_date, 'Asia/Jakarta')
                : \Carbon\Carbon::parse($consult->created_at)->timezone('Asia/Jakarta');
            $todayStart = \Carbon\Carbon::today('Asia/Jakarta')->startOfDay();
            $weekEnd = \Carbon\Carbon::today('Asia/Jakarta')->addDays(6)->endOfDay();
            
            $timeFormatted = !empty($consult->scheduled_time)
                ? $consult->scheduled_time
                : \Carbon\Carbon::parse($consult->created_at)->timezone('Asia/Jakarta')->format('H:i');

            $dateLabel = 'Lainnya';
            $dateType = 'other';

            if ($scheduleDate->isToday()) {
                $dateLabel = 'Hari Ini';
                $dateType = 'today';
            } elseif ($scheduleDate->isTomorrow()) {
                $dateLabel = 'Besok';
                $dateType = 'tomorrow';
            } else {
                $dateLabel = $scheduleDate->format('d M Y');
            }

            $isThisWeek = $scheduleDate->isCurrentWeek() || $scheduleDate->between($todayStart, $weekEnd);
            $displayStatus = \App\Support\ConsultationSchedule::displayStatus($consult);

            $appointments[] = [
                'id' => $consult->id,
                'client' => $patient->username ?? 'Unknown',
                'time' => $timeFormatted,
                'date' => $dateLabel,
                'date_type' => $dateType,
                'is_this_week' => $isThisWeek,
                'is_urgent' => !empty($consult->is_urgent),
                'urgent_status' => $consult->urgent_status ?? null,
                'status' => $displayStatus,
                'unread' => $unreadCount,
            ];
        }

        $verification = DB::table('psychologist_certificates')
            ->where('psychologist_id', $user->id)
            ->orderBy('uploaded_at', 'desc') // Ambil yang paling baru
            ->first();

        // Hitung total unread
        $totalUnread = collect($appointments)->sum('unread');

        // Kirim data ke View
        return view('psychologist_dashboard', compact('user', 'appointments', 'verification', 'totalUnread'));
    }

    // Terima Permintaan Urgent & Langsung Masuk ke Chat
    public function acceptUrgentConsultation($id)
    {
        $user = Auth::user();

        $consult = DB::table('consultations')
            ->where('id', $id)
            ->where('psychologist_id', $user->id)
            ->where('is_urgent', true)
            ->where('urgent_status', 'pending')
            ->first();

        if (!$consult) {
            return redirect()->route('dashboard.psychologist')
                ->with('error', 'Permintaan konsultasi urgent tidak ditemukan atau sudah diproses.');
        }

        $nowWib = \Carbon\Carbon::now('Asia/Jakarta');
        $endWib = $nowWib->copy()->addHours(2);
        $slotLabel = $nowWib->format('H.i') . ' - ' . $endWib->format('H.i') . ' WIB (Urgent)';

        DB::table('consultations')->where('id', $id)->update([
            'urgent_status' => 'accepted',
            'urgent_started_at' => $nowWib,
            'scheduled_date' => $nowWib->format('Y-m-d'),
            'scheduled_time' => $slotLabel,
            'status' => 'active',
            'updated_at' => $nowWib,
        ]);

        // Kirim pesan pembuka otomatis dari psikolog
        $hasMessages = DB::table('chat_messages')->where('consultation_id', $id)->exists();
        if (!$hasMessages) {
            DB::table('chat_messages')->insert([
                'consultation_id' => $id,
                'sender_id' => $user->id,
                'sender_role' => 'psychologist',
                'message' => "Halo, saya {$consult->psychologist_name}. Permintaan konsultasi urgent Anda telah saya terima. Saya siap mendengarkan — apa yang sedang Anda rasakan saat ini?",
                'is_read' => false,
                'created_at' => $nowWib,
            ]);
        }

        return redirect()->route('chat.room', $id);
    }

    // Tolak Permintaan Urgent
    public function rejectUrgentConsultation($id)
    {
        $user = Auth::user();

        $consult = DB::table('consultations')
            ->where('id', $id)
            ->where('psychologist_id', $user->id)
            ->where('is_urgent', true)
            ->where('urgent_status', 'pending')
            ->first();

        if (!$consult) {
            return redirect()->route('dashboard.psychologist')
                ->with('error', 'Permintaan konsultasi urgent tidak ditemukan atau sudah diproses.');
        }

        DB::table('consultations')->where('id', $id)->update([
            'urgent_status' => 'rejected',
            'status' => 'ended',
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard.psychologist')
            ->with('success', 'Permintaan konsultasi urgent telah ditolak.');
    }

    // Hapus Riwayat Konsultasi (Sesi Berakhir)
    public function deleteConsultation($id)
    {
        $user = Auth::user();

        // Pastikan sesi konsultasi ini ada dan milik psikolog yang login
        $consult = DB::table('consultations')
            ->where('id', $id)
            ->where('psychologist_id', $user->id)
            ->first();

        if ($consult) {
            // Hapus pesan chat di dalamnya terlebih dahulu (karena foreign key / database cleanup)
            DB::table('chat_messages')->where('consultation_id', $id)->delete();

            // Hapus data konsultasi
            DB::table('consultations')->where('id', $id)->delete();

            return back()->with('success', 'Riwayat konsultasi berhasil dihapus secara permanen!');
        }

        return back()->with('error', 'Gagal menghapus! Riwayat konsultasi tidak ditemukan.');
    }

    // --- CUSTOMER REQUEST CANCEL BOOKING (Perlu ACC Admin) ---
    public function requestCancelConsultation(Request $request, $id)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'cancel_reason' => 'required|string|min:5|max:500',
        ], [
            'cancel_reason.required' => 'Alasan pembatalan wajib diisi.',
            'cancel_reason.min' => 'Alasan pembatalan minimal 5 karakter agar dapat ditinjau Admin.',
        ]);

        $consult = DB::table('consultations')
            ->where('id', $id)
            ->where('patient_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$consult) {
            return back()->withErrors(['cancel_reason' => 'Booking konsultasi tidak ditemukan atau sudah berakhir.']);
        }

        if (($consult->cancel_status ?? null) === 'pending') {
            return back()->with('success', 'Pengajuan pembatalan untuk booking ini sudah dikirim dan sedang menunggu persetujuan Admin.');
        }

        // Tidak bisa cancel jika customer sudah pernah mengirim pesan di ruang chat
        $hasChatted = DB::table('chat_messages')
            ->where('consultation_id', $id)
            ->where('sender_role', 'patient')
            ->exists();

        if ($hasChatted) {
            return back()->withErrors([
                'cancel_reason' => 'Booking tidak dapat dibatalkan karena Anda sudah memulai percakapan di ruang chat.',
            ]);
        }

        DB::table('consultations')->where('id', $id)->update([
            'cancel_status' => 'pending',
            'cancel_reason' => trim($validated['cancel_reason']),
            'cancel_requested_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard.customer')
            ->with('success', 'Pengajuan pembatalan booking berhasil dikirim! Mohon tunggu persetujuan (ACC) dari Admin.');
    }

    // --- CUSTOMER PROFILE UPDATE ---
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'username' => 'required|min:3|max:255',
            'email'    => 'required|email|unique:account,email,' . $user->id,
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'username' => $validated['username'],
            'email'    => $validated['email'],
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        // Update the account
        DB::table('account')->where('id', $user->id)->update($data);

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}