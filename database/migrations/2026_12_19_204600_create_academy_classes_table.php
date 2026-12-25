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
        Schema::create('academy_classes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('program_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('instructor_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('title');

            $table->text('description')->nullable();

            $table->string('skill_level', 30)
                ->default('all_levels');

            $table->unsignedSmallInteger('default_capacity');

            $table->unsignedSmallInteger('duration_minutes')
                ->default(90);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['program_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academy_classes');
    }
};
