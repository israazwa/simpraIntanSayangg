<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ai_chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('title', 160)->nullable();
            $table->string('last_message_preview', 255)->nullable();
            $table->unsignedInteger('message_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active', 'last_message_at'], 'idx_user_active_last_chat');
            $table->index(['class_id', 'last_message_at'], 'idx_class_chat_trend');
        });

        Schema::create('ai_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('ai_chat_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ai_config_id')->nullable()->constrained('ai_configs')->nullOnDelete();
            $table->enum('role', ['user', 'assistant']);
            $table->longText('content');

            // Metadata analitik untuk Superadmin (trend materi & evaluasi model AI)
            $table->string('provider', 50)->nullable();
            $table->string('model_name', 100)->nullable();
            $table->string('topic_tag', 100)->nullable();
            $table->boolean('is_quick_prompt')->default(false);
            $table->boolean('is_out_of_scope')->default(false);
            $table->boolean('is_error')->default(false);
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->timestamps();

            $table->index(['session_id', 'id'], 'idx_session_messages');
            $table->index(['role', 'created_at'], 'idx_role_trend_date');
            $table->index(['topic_tag', 'is_out_of_scope'], 'idx_topic_scope_analytics');
            $table->index(['model_name', 'is_error'], 'idx_model_health');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_chat_messages');
        Schema::dropIfExists('ai_chat_sessions');
    }
};