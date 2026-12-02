<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vr_modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('vr_url');
            $table->string('materi_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vr_module_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vr_module_id')
                ->constrained('vr_modules')
                ->cascadeOnDelete();
            $table->unsignedInteger('step_number');
            $table->string('title');
            $table->longText('markdown_content');
            $table->timestamps();

            $table->unique(['vr_module_id', 'step_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vr_module_steps');
        Schema::dropIfExists('vr_modules');
    }
};