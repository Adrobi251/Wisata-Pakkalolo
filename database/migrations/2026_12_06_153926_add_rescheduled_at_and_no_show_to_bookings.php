<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('rescheduled_at')->nullable()->after('checked_in_by');
        });

        // SQLite (tes) menyimpan enum sebagai CHECK; ubah enum hanya di MySQL.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'paid', 'checked_in', 'cancelled', 'expired', 'no_show') NOT NULL DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('bookings')->where('status', 'no_show')->update(['status' => 'expired']);
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'paid', 'checked_in', 'cancelled', 'expired') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('rescheduled_at');
        });
    }
};
