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
            if (!Schema::hasColumn('legal_verification_requests', 'nib_photo_path')) {
                $table->string('nib_photo_path')->nullable()->after('ktp_photo_path');
            }
            if (!Schema::hasColumn('legal_verification_requests', 'npwp_photo_path')) {
                $table->string('npwp_photo_path')->nullable()->after('nib_photo_path');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nib_photo_path')) {
                $table->string('nib_photo_path')->nullable()->after('ktp_photo_path');
            }
            if (!Schema::hasColumn('users', 'npwp_photo_path')) {
                $table->string('npwp_photo_path')->nullable()->after('nib_photo_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legal_verification_requests', function (Blueprint $table) {
            $table->dropColumn(['nib_photo_path', 'npwp_photo_path']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nib_photo_path', 'npwp_photo_path']);
        });
    }
};
