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
        Schema::create('ai_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama konfigurasi, misal: Gemini Pro Primary');
            $table->string('provider')->comment('openai, gemini, anthropic, ollama, custom_api');
            $table->string('model_name')->comment('misal: gpt-4o, gemini-1.5-pro, claude-3-5-sonnet');
            $table->string('api_endpoint')->nullable()->comment('Custom endpoint URL jika menggunakan proxy/local server');
            $table->text('api_key')->nullable()->comment('API Key penyedia service');
            $table->json('parameters')->nullable()->comment('Mencakup system_instruction, temperature, top_p, max_tokens, penalty, dll');
            $table->enum('status', ['active', 'standby'])->default('standby');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_configs');
    }
};