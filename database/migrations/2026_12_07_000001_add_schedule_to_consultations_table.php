<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'scheduled_date')) {
                $table->date('scheduled_date')->nullable()->after('psychologist_name');
            }
            if (!Schema::hasColumn('consultations', 'scheduled_time')) {
                $table->string('scheduled_time', 50)->nullable()->after('scheduled_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['scheduled_date', 'scheduled_time']);
        });
    }
};
