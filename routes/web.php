<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

// Controllers
use App\Http\Controllers\Superadmin\DashboardController;
use App\Http\Controllers\Auth\SocialiteController;

// Middlewares
use App\Http\Middleware\EnsureSiswaClassIsSelected;
use App\Http\Middleware\EnsureClassIsSelected;

// Livewire Components
use App\Livewire\Superadmin\AiConfigIndex;
use App\Livewire\Auth\Destination;
use App\Livewire\Siswa\Dashboard as SiswaDashboard;
use App\Livewire\Superadmin\Vrsetting;
use App\Livewire\Siswa\SelectClass as SiswaSelectClass;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\ClassSelector as AdminClassSelector;
use App\Livewire\Admin\MateriPembelajaran;
use App\Livewire\Admin\DaftarMahasiswa;
use App\Livewire\Superadmin\Dashboard as SuperadminDashboard;
use App\Livewire\Superadmin\KelolaAdmin;
use App\Livewire\Siswa\Materi;
use App\Livewire\Siswa\KerjakanQuiz;
use App\Livewire\Admin\Nilai;
use App\Http\Controllers\WelcomeUsers;
use App\Livewire\Siswa\Evaluasi;
use App\Livewire\Superadmin\Users;
use App\Livewire\Siswa\Vr;
use App\Livewire\Superadmin\ChatLogs;
use App\Livewire\Siswa\TanyaChatbot;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::middleware(['guest'])->group(function () {
    Route::view('/', 'welcome')->name('welcome');
    Route::get('/welcome', WelcomeUsers::class)->name('welcomeUsers');
});

// Autentikasi Google OAuth
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

// Redirector Dashboard Utama
Route::get('/dashboard', function () {
    return redirect()->route('destination');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile & Logout
Route::middleware(['auth'])->group(function () {
    Route::view('/profile', 'profile')->name('profile');

    Route::post('/logout', function () {
        Auth::guard('web')->logout();
        Session::invalidate();
        Session::regenerateToken();
        return redirect()->route('welcome');
    })->name('logout');
});

// =========================================================================
// ROUTE TERPROTEKSI AUTENTIKASI (LOGIN REQUIRED)
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // Routing Penentu Tujuan Berdasarkan Role User
    Route::get('/destination', Destination::class)->name('destination');

    // ---------------------------------------------------------------------
    // 1. AREA MAHASISWA / SISWA
    // ---------------------------------------------------------------------
    Route::middleware(['role:mahasiswa,dosen,admin,superadmin'])->prefix('siswa')->group(function () {
        // Halaman Pemilih Kelas Siswa
        Route::get('/select-class', SiswaSelectClass::class)->name('siswa.select-class');

        Route::middleware([EnsureSiswaClassIsSelected::class])->group(function () {
            Route::get('/siswa/tanya-chatbot', TanyaChatbot::class)->name('siswa.tanya-chatbot');
            Route::get('/dashboard', SiswaDashboard::class)->name('siswa.dashboard');
            Route::get('/materi', Materi::class)->name('siswa.materi');
            Route::get('/siswa/quiz/{quiz}', KerjakanQuiz::class)->name('siswa.quiz.take');
            Route::get('/evaluasi', Evaluasi::class)->name('siswa.evaluasi');
            Route::get('/vr', Vr::class)->name('siswa.vr');
        });
    });

    // ---------------------------------------------------------------------
    // 2. AREA DOSEN / ADMIN
    // ---------------------------------------------------------------------
    Route::middleware(['role:dosen,admin,superadmin'])->prefix('admin')->group(function () {
        // Halaman Pemilih Kelas Admin
        Route::get('/select-class', AdminClassSelector::class)->name('admin.select-class');

        // Halaman yang Membutuhkan Kelas Aktif Admin
        Route::middleware([EnsureClassIsSelected::class])->group(function () {
            Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
            Route::get('/materi-pembelajaran', MateriPembelajaran::class)->name('admin.materi-pembelajaran');
            Route::get('/daftar-mahasiswa', DaftarMahasiswa::class)->name('admin.daftar-mahasiswa');
            Route::get('/nilai', Nilai::class)->name('admin.nilai');
        });
    });

    // ---------------------------------------------------------------------
    // 3. AREA SUPERADMIN
    // ---------------------------------------------------------------------
    Route::middleware(['role:superadmin'])->prefix('superadmin')->group(function () {
        Route::get('/dashboard', SuperadminDashboard::class)->name('superadmin.dashboard');
        Route::get('/dashboard/export-users', [DashboardController::class, 'exportUsers'])->name('superadmin.dashboard.export-users');
        Route::get('/kelola-admin', KelolaAdmin::class)->name('superadmin.kelola-admin');
        Route::get('/ai-config', AiConfigIndex::class)->name('superadmin.ai-config');
        Route::get('/users', Users::class)->name('superadmin.users');
        Route::get('/superadmin/vr-setting', Vrsetting::class)->name('superadmin.vr-setting');
        Route::get('/superadmin/chat-logs', ChatLogs::class)->name('superadmin.chat-logs');
    });

});

require __DIR__ . '/auth.php';