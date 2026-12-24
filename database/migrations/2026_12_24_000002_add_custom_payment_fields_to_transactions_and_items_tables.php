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
            $table->uuid('user_id')->nullable()->change();
            $table->foreignUuid('custom_transaction_id')->nullable()->constrained('custom_transactions')->nullOnDelete();
            $table->string('public_access_token', 64)->nullable()->unique();
            $table->text('payment_url')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->text('customer_phone')->nullable();
            $table->text('customer_notes')->nullable();
        });

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->uuid('service_id')->nullable()->change();
            $table->uuid('service_plan_id')->nullable()->change();
            $table->string('custom_name')->nullable();
            $table->string('custom_description')->nullable();
            $table->unsignedInteger('quantity')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn(['custom_name', 'custom_description', 'quantity']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['custom_transaction_id']);
            $table->dropUnique(['public_access_token']);
            $table->dropColumn([
                'custom_transaction_id',
                'public_access_token',
                'payment_url',
                'customer_name',
                'customer_email',
                'customer_phone',
                'customer_notes',
            ]);
        });
    }
};
