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
        Schema::create('legal_verification_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type')->default('initial'); // 'initial' | 'update'
            $table->text('nik')->nullable(); // encrypted
            $table->text('nib')->nullable(); // encrypted
            $table->text('npwp')->nullable(); // encrypted
            $table->text('reason')->nullable(); // change request justification
            $table->string('status')->default('pending'); // 'pending' | 'approved' | 'rejected'
            $table->foreignUuid('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_verification_requests');
    }
};
