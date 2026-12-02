<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\University;
use App\Models\Classes;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->nullable()->constrained('universities')->onDelete('cascade');
            $table->string('name');
            $table->enum('role', ['mahasiswa', 'dosen', 'admin', 'superadmin'])->default('mahasiswa');
            $table->string('nim')->nullable();
            $table->string('nidn')->nullable();
            $table->string('email')->unique();
            $table->string('avatar')->default('default.png');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('google_id')->nullable();
            $table->string('password')->nullable();
            $table->boolean('terms_accepted')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained('universities')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('class_code', 15)->unique();
            $table->timestamps();
        });

        Schema::create('class_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('joined_at')->useCurrent();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['class_id', 'user_id']);
        });

        $defaultUniv = University::create([
            'name' => 'Universitas Dian Nuswantoro',
            'code' => 'UDINUS',
        ]);

        $superadmin = User::create([
            'university_id' => $defaultUniv->id,
            'name' => 'Isra Saqiba',
            'email' => '111202315287@mhs.dinus.ac.id',
            'role' => 'superadmin',
            'nidn' => '0000000001',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        Classes::create([
            'university_id' => $defaultUniv->id,
            'dosen_id' => $superadmin->id,
            'name' => 'Kelas Guest / Umum SIMPRA',
            'description' => 'Kelas default/terbuka untuk pengguna publik & pengujian simulasi.',
            'class_code' => 'GST-Guest',
            'is_active' => true,
        ]);

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_user');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('universities');
    }
};