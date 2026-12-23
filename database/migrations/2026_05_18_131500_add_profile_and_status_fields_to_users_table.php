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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'nik')) {
                $table->string('nik')->nullable()->after('address');
            }
            if (!Schema::hasColumn('users', 'nib')) {
                $table->string('nib')->nullable()->after('nik');
            }
            if (!Schema::hasColumn('users', 'npwp')) {
                $table->string('npwp')->nullable()->after('nib');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'address', 'nik', 'nib', 'npwp']);
        });
    }
};
