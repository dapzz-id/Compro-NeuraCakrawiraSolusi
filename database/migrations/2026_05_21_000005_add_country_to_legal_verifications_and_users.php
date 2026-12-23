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
            if (!Schema::hasColumn('legal_verification_requests', 'country')) {
                $table->string('country', 10)->default('ID')->after('type');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country', 10)->default('ID')->after('address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legal_verification_requests', function (Blueprint $table) {
            if (Schema::hasColumn('legal_verification_requests', 'country')) {
                $table->dropColumn('country');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'country')) {
                $table->dropColumn('country');
            }
        });
    }
};
