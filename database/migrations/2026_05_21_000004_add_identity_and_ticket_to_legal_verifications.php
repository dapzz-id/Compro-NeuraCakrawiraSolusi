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
        Schema::table('legal_verification_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('legal_verification_requests', 'ticket_no')) {
                $table->string('ticket_no')->nullable()->unique()->after('type');
            }
            if (!Schema::hasColumn('legal_verification_requests', 'legal_name')) {
                $table->text('legal_name')->nullable()->after('ticket_no');
            }
            if (!Schema::hasColumn('legal_verification_requests', 'legal_address')) {
                $table->text('legal_address')->nullable()->after('legal_name');
            }
            if (!Schema::hasColumn('legal_verification_requests', 'ktp_photo_path')) {
                $table->string('ktp_photo_path')->nullable()->after('npwp');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'legal_name')) {
                $table->text('legal_name')->nullable()->after('npwp');
            }
            if (!Schema::hasColumn('users', 'legal_address')) {
                $table->text('legal_address')->nullable()->after('legal_name');
            }
            if (!Schema::hasColumn('users', 'ktp_photo_path')) {
                $table->string('ktp_photo_path')->nullable()->after('legal_address');
            }
            if (!Schema::hasColumn('users', 'legal_verified_at')) {
                $table->timestamp('legal_verified_at')->nullable()->after('ktp_photo_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legal_verification_requests', function (Blueprint $table) {
            $table->dropColumn(['ticket_no', 'legal_name', 'legal_address', 'ktp_photo_path']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['legal_name', 'legal_address', 'ktp_photo_path', 'legal_verified_at']);
        });
    }
};
