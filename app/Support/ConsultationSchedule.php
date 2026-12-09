<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ConsultationSchedule
{
    public const WEEKLY_TOKEN_LIMIT = 2;

    /**
     * Query builder untuk booking yang terhitung memakai token mingguan (7 hari ke depan)
     * milik seorang customer, menghormati ACC cancel & quota_reset_at dari Admin.
     */
    public static function weeklyBookingsQuery(int $userId, $quotaResetAt = null)
    {
        $today = Carbon::today('Asia/Jakarta')->format('Y-m-d');
        $maxDate = Carbon::today('Asia/Jakarta')->addDays(6)->format('Y-m-d');

        $query = DB::table('consultations')
            ->where('patient_id', $userId)
            ->where(function ($q) {
                $q->whereNull('cancel_status')->orWhere('cancel_status', '!=', 'approved');
            })
            ->whereRaw('COALESCE(scheduled_date, DATE(created_at)) BETWEEN ? AND ?', [$today, $maxDate]);

        if (!empty($quotaResetAt)) {
            $query->where('created_at', '>', $quotaResetAt);
        }

        return $query;
    }
    /**
     * Parse jadwal konsultasi (scheduled_date & scheduled_time) menjadi waktu mulai & selesai (WIB).
     *
     * @return array{start: ?Carbon, end: ?Carbon}
     */
    public static function parseWindow(?string $scheduledDate, ?string $scheduledTime): array
    {
        if (empty($scheduledDate)) {
            return ['start' => null, 'end' => null];
        }

        $baseDate = Carbon::parse($scheduledDate, 'Asia/Jakarta');

        if (!empty($scheduledTime) && preg_match('/(\d{2})\.(\d{2})\s*-\s*(\d{2})\.(\d{2})/', $scheduledTime, $matches)) {
            $start = $baseDate->copy()->setTime((int) $matches[1], (int) $matches[2], 0);
            $end = $baseDate->copy()->setTime((int) $matches[3], (int) $matches[4], 0);

            return ['start' => $start, 'end' => $end];
        }

        return [
            'start' => $baseDate->copy()->startOfDay(),
            'end' => $baseDate->copy()->endOfDay(),
        ];
    }

    /**
     * True jika konsultasi adalah permintaan Urgent yang masih menunggu konfirmasi psikolog.
     */
    public static function isPendingUrgent(object $consultation): bool
    {
        return !empty($consultation->is_urgent)
            && strtolower((string) ($consultation->urgent_status ?? '')) === 'pending'
            && strtolower((string) ($consultation->status ?? '')) === 'active';
    }

    /**
     * True jika konsultasi belum waktunya dimulai (belum masuk hari/jam konsul).
     */
    public static function isUpcoming(object $consultation): bool
    {
        if (strtolower((string) ($consultation->status ?? '')) !== 'active') {
            return false;
        }

        if (!empty($consultation->is_urgent)) {
            return false;
        }

        $window = self::parseWindow(
            $consultation->scheduled_date ?? null,
            $consultation->scheduled_time ?? null
        );

        if (!$window['start']) {
            return false;
        }

        return Carbon::now('Asia/Jakarta')->lt($window['start']);
    }

    /**
     * Status tampilan: 'Cancelled', 'Pending Urgent', 'Upcoming', 'Active', atau 'Ended'.
     */
    public static function displayStatus(object $consultation): string
    {
        if (strtolower((string) ($consultation->cancel_status ?? '')) === 'approved') {
            return 'Cancelled';
        }

        if (strtolower((string) ($consultation->status ?? '')) === 'ended') {
            return 'Ended';
        }

        if (self::isPendingUrgent($consultation)) {
            return 'Pending Urgent';
        }

        return self::isUpcoming($consultation) ? 'Upcoming' : 'Active';
    }

    /**
     * Timestamp ISO8601 waktu berakhirnya sesi (untuk countdown & reminder 5 menit di chat).
     */
    public static function endTimestampIso(object $consultation): ?string
    {
        if (strtolower((string) ($consultation->status ?? '')) !== 'active') {
            return null;
        }

        if (!empty($consultation->is_urgent)) {
            if (($consultation->urgent_status ?? '') === 'accepted' && !empty($consultation->urgent_started_at)) {
                return Carbon::parse($consultation->urgent_started_at, 'Asia/Jakarta')->addHours(2)->toIso8601String();
            }
            return null;
        }

        $window = self::parseWindow(
            $consultation->scheduled_date ?? null,
            $consultation->scheduled_time ?? null
        );

        return $window['end'] ? $window['end']->toIso8601String() : null;
    }
}
