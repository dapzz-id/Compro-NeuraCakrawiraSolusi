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
        Schema::table('transactions', function (Blueprint $table) {
            // Change type from enum to string to allow 'extension'
            $table->string('type')->default('purchase')->change();
            
            // Add akun_service_id to know which service to extend
            $table->foreignUuid('akun_service_id')->nullable()->constrained('akun_services')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Revert type to enum
            $table->enum('type', ['purchase', 'topup'])->default('purchase')->change();
            
            $table->dropForeign(['akun_service_id']);
            $table->dropColumn('akun_service_id');
        });
    }
};
