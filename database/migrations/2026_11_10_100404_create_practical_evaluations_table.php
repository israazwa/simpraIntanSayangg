<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('practical_evaluations', function (Blueprint $table) {
            $table->id();

            // Relasi Foreign Key
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('dosen_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('class_id')
                ->constrained('classes')
                ->cascadeOnDelete();

            $table->foreignId('university_id')
                ->nullable()
                ->constrained('universities')
                ->nullOnDelete();

            // Informasi Pelaksanaan Praktik
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('evaluated_at');

            // Hasil Penilaian Manual
            $table->integer('score')->default(0);
            $table->boolean('is_passed')->default(false);

            // Catatan Evaluasi Dosen
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('feedback')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('practical_evaluations');
    }
};