<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vehicle_logs', function (Blueprint $table) {
            $table->boolean('is_manual_override')->default(false)->after('type');
        });

        Schema::table('vehicle_registrations', function (Blueprint $table) {
            $table->boolean('manual_override_alert')->default(false)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_logs', function (Blueprint $table) {
            $table->dropColumn('is_manual_override');
        });

        Schema::table('vehicle_registrations', function (Blueprint $table) {
            $table->dropColumn('manual_override_alert');
        });
    }
};
