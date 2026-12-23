<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_codes', function (Blueprint $table) {
            $table->string('code_hash', 64)->nullable()->after('code');
        });

        // Update existing records
        $promoCodes = \DB::table('promo_codes')->get();
        foreach ($promoCodes as $promo) {
            \DB::table('promo_codes')
                ->where('id', $promo->id)
                ->update(['code_hash' => hash('sha256', strtoupper($promo->code))]);
        }

        // Add unique constraint after filling data
        Schema::table('promo_codes', function (Blueprint $table) {
            $table->unique('code_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promo_codes', function (Blueprint $table) {
            $table->dropUnique(['code_hash']);
            $table->dropColumn('code_hash');
        });
    }
};
