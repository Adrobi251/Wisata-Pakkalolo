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

        // SQLite (tes) menyimpan enum sebagai CHECK; ubah constraint di MySQL dan Postgres.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'paid', 'checked_in', 'cancelled', 'expired', 'no_show') NOT NULL DEFAULT 'pending'");
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'paid', 'checked_in', 'cancelled', 'expired', 'no_show'))");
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
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::table('bookings')->where('status', 'no_show')->update(['status' => 'expired']);
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'paid', 'checked_in', 'cancelled', 'expired'))");
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('rescheduled_at');
        });
    }
};
