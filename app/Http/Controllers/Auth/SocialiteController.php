<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Exception;

class SocialiteController extends Controller
{
    /**
     * Redirect pengguna ke halaman otentikasi Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Ambil informasi pengguna dari Google setelah otentikasi.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $avatarUrl = $googleUser->getAvatar();
            $filename = 'avatars/' . $googleUser->getId() . '.jpg';

            // Ganti file_get_contents dengan Http client bawaan Laravel agar lebih stabil
            if ($avatarUrl) {
                $response = Http::get($avatarUrl);
                if ($response->successful()) {
                    Storage::disk('public')->put($filename, $response->body());
                }
            }

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // SOLUSI: Perbarui juga avatar (dan google_id jika belum ada) pada user yang sudah terdaftar
                $updateData = [
                    'avatar' => $filename,
                ];

                if (!$user->google_id) {
                    $updateData['google_id'] = $googleUser->getId();
                }

                $user->update($updateData);
            } else {
                // User Baru
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'role' => 'mahasiswa',
                    'avatar' => $filename,
                    'email_verified_at' => now(),
                    'password' => null,
                ]);
            }

            Auth::login($user);
            $user->touch();
            if (in_array($user->role, ['admin', 'superadmin', 'dosen'])) {
                return redirect()->route('destination');
            }

            return redirect()->route('siswa.dashboard');
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal melakukan login via Google: ' . $e->getMessage());
        }
    }
}