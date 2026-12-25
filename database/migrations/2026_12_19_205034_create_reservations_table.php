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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_session_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('booking_reference', 40)->unique();

            // For visitors without accounts
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('guest_phone', 30)->nullable();

            $table->string('booking_type', 20)
                ->default('regular');

            $table->string('status', 30)
                ->default('confirmed');

            $table->dateTime('booked_at');

            $table->dateTime('cancelled_at')->nullable();

            $table->string('cancellation_reason')->nullable();

            $table->timestamps();

            $table->unique(
                ['class_session_id', 'student_id'],
                'unique_student_session'
            );

            $table->index(['class_session_id', 'status']);
            $table->index(['guest_email', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
