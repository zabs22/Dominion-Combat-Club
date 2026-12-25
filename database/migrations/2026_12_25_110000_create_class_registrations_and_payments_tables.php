<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Which classes a client belongs to. Their dated places are kept in reservations.
        Schema::create('class_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('academy_classes')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['student_id', 'class_id']);
        });

        // A record of money already received at the academy. Nothing is charged here.
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->date('paid_on');
            $table->date('ends_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('class_registrations');
    }
};
