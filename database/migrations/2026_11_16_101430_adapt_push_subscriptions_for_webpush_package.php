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
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            // MySQL ikut menghapus index implisit FK; sqlite tidak punya index terpisah.
            $table->dropColumn('user_id');

            // Bentuk package laravel-notification-channels/webpush: polymorphic.
            $table->string('subscribable_type');
            $table->unsignedBigInteger('subscribable_id');
            $table->index(['subscribable_type', 'subscribable_id']);

            $table->renameColumn('p256dh', 'public_key');
            $table->renameColumn('auth', 'auth_token');
            $table->string('content_encoding')->nullable();

            // Endpoint push service (mis. WNS) bisa melebihi 500 karakter;
            // charset ascii menjaga unique index dalam batas MySQL 5.7.
            $table->string('endpoint', 1024)->charset('ascii')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->string('endpoint', 500)->change();
            $table->dropColumn(['subscribable_type', 'subscribable_id', 'content_encoding']);
            $table->renameColumn('public_key', 'p256dh');
            $table->renameColumn('auth_token', 'auth');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }
};
