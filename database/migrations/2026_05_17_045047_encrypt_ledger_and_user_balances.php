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
            $table->text('credit_balance')->nullable()->change();
            $table->text('commission_balance')->nullable()->change();
        });

        Schema::table('ledgers', function (Blueprint $table) {
            $table->text('amount')->nullable()->change();
            $table->text('balance_before')->nullable()->change();
            $table->text('balance_after')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('credit_balance', 15, 2)->default(0)->change();
            $table->decimal('commission_balance', 15, 2)->default(0)->change();
        });

        Schema::table('ledgers', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->change();
            $table->decimal('balance_before', 15, 2)->change();
            $table->decimal('balance_after', 15, 2)->change();
        });
    }
};
