<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'is_urgent')) {
                $table->boolean('is_urgent')->default(false)->after('scheduled_time');
            }
            if (!Schema::hasColumn('consultations', 'urgent_status')) {
                $table->string('urgent_status', 20)->nullable()->after('is_urgent');
            }
            if (!Schema::hasColumn('consultations', 'urgent_started_at')) {
                $table->timestamp('urgent_started_at')->nullable()->after('urgent_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['is_urgent', 'urgent_status', 'urgent_started_at']);
        });
    }
};
