<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'cancel_status')) {
                $table->string('cancel_status', 20)->nullable()->after('urgent_started_at');
            }
            if (!Schema::hasColumn('consultations', 'cancel_reason')) {
                $table->text('cancel_reason')->nullable()->after('cancel_status');
            }
            if (!Schema::hasColumn('consultations', 'cancel_requested_at')) {
                $table->timestamp('cancel_requested_at')->nullable()->after('cancel_reason');
            }
            if (!Schema::hasColumn('consultations', 'cancel_reviewed_at')) {
                $table->timestamp('cancel_reviewed_at')->nullable()->after('cancel_requested_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['cancel_status', 'cancel_reason', 'cancel_requested_at', 'cancel_reviewed_at']);
        });
    }
};
