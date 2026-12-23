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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('career_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('npwp')->nullable();
            $table->string('blood_type')->nullable();
            $table->text('address');
            $table->string('phone');
            $table->string('email');
            $table->string('cv_path');
            $table->string('cover_letter_path')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
