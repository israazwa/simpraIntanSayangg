<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use App\Models\Classes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\JoinedClassNotification;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class SelectClass extends Component
{
    public string $classCode = '';

    public bool $isClassTermsModalOpen = false;
    public ?int $pendingClassId = null;
    public string $pendingClassName = '';
    public string $pendingClassCode = '';
    public string $pendingUniversityName = '';
    public string $pendingDosenName = '';
    public bool $agreeClassTerms = false;

    public bool $isGuestModalOpen = false;
    public bool $agreeGuestTerms = false;

    public function prepareJoinClass(): void
    {
        $this->validate([
            'classCode' => 'required|string|max:50',
        ], [
            'classCode.required' => 'Kode unik kelas wajib diisi!',
        ]);

        $code = strtoupper(trim($this->classCode));
        $class = Classes::with(['university:id,name', 'dosen:id,name'])
            ->where('class_code', $code)
            ->first();

        if (!$class) {
            $this->addError('classCode', 'Kode kelas tidak ditemukan!');
            return;
        }

        if ($class->class_code === 'GST-Guest') {
            $this->openGuestModal();
            return;
        }

        $user = Auth::user();
        $this->pendingClassId = $class->id;
        $this->pendingClassName = $class->name;
        $this->pendingClassCode = $class->class_code;
        $this->pendingUniversityName = $class->university?->name ?? 'Institusi Terdaftar';
        $this->pendingDosenName = $class->dosen?->name ?? 'Dosen Pengampu';
        $this->agreeClassTerms = (bool) ($user?->terms_accepted ?? false);

        $this->resetValidation(['agreeClassTerms']);
        $this->isClassTermsModalOpen = true;
        $this->dispatch('reset-class-slider');
    }

    public function closeClassTermsModal(): void
    {
        $this->isClassTermsModalOpen = false;
        $this->pendingClassId = null;
        $this->pendingClassName = '';
        $this->pendingClassCode = '';
        $this->pendingUniversityName = '';
        $this->pendingDosenName = '';
        $this->agreeClassTerms = false;
        $this->resetValidation(['agreeClassTerms']);
        $this->dispatch('reset-class-slider');
    }

    public function confirmJoinClassWithCode(): void
    {
        $this->validate([
            'agreeClassTerms' => 'accepted',
        ], [
            'agreeClassTerms.accepted' => 'Anda wajib mencentang Syarat & Ketentuan terlebih dahulu sebelum menggeser konfirmasi.',
        ]);

        if (!$this->pendingClassId) {
            $this->closeClassTermsModal();
            $this->addError('classCode', 'Sesi konfirmasi kelas berakhir. Silakan masukkan kode kelas kembali.');
            return;
        }

        $class = Classes::find($this->pendingClassId);

        if (!$class) {
            $this->closeClassTermsModal();
            $this->addError('classCode', 'Kode kelas tidak ditemukan!');
            return;
        }

        $user = Auth::user();
        $now = now();
        $isNewEnrollment = false;

        if ($user) {
            DB::transaction(function () use ($user, $class, $now, &$isNewEnrollment) {
                $userUpdate = [
                    'terms_accepted' => true,
                    'terms_accepted_at' => $user->terms_accepted_at ?? $now,
                    'updated_at' => $now,
                ];

                if ($class->university_id) {
                    $userUpdate['university_id'] = $class->university_id;
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update($userUpdate);

                DB::table('class_user')
                    ->where('user_id', $user->id)
                    ->update(['is_active' => false]);

                $existingRecord = DB::table('class_user')
                    ->where('user_id', $user->id)
                    ->where('class_id', $class->id)
                    ->first();

                if ($existingRecord) {
                    DB::table('class_user')
                        ->where('user_id', $user->id)
                        ->where('class_id', $class->id)
                        ->update([
                            'is_active' => true,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('class_user')->insert([
                        'class_id' => $class->id,
                        'user_id' => $user->id,
                        'joined_at' => $now,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $isNewEnrollment = true;
                }
            });

            if ($user->email && $isNewEnrollment) {
                Notification::route('mail', $user->email)
                    ->notify(new JoinedClassNotification($class, $now->toDateTimeString(), $user->name));
            }
        }

        $className = $class->name;
        $classId = $class->id;
        $universityId = $class->university_id;

        $this->closeClassTermsModal();

        session([
            'siswa_active_class_id' => $classId,
            'siswa_university_id' => $universityId,
            'is_guest_mode' => false,
        ]);

        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Berhasil bergabung dengan kelas ' . $className,
        ]);

        $this->redirectRoute('siswa.dashboard', navigate: true);
    }

    public function openGuestModal(): void
    {
        $user = Auth::user();
        $this->resetValidation(['agreeGuestTerms']);
        $this->agreeGuestTerms = (bool) ($user?->terms_accepted ?? false);
        $this->isGuestModalOpen = true;
        $this->dispatch('reset-guest-slider');
    }

    public function closeGuestModal(): void
    {
        $this->isGuestModalOpen = false;
        $this->agreeGuestTerms = false;
        $this->resetValidation(['agreeGuestTerms']);
        $this->dispatch('reset-guest-slider');
    }

    public function confirmJoinAsGuest(): void
    {
        $this->validate([
            'agreeGuestTerms' => 'accepted',
        ], [
            'agreeGuestTerms.accepted' => 'Anda wajib mencentang Syarat & Ketentuan terlebih dahulu sebelum menggeser konfirmasi.',
        ]);

        $guestClass = Classes::where('class_code', 'GST-Guest')
            ->orWhere('name', 'like', '%Guest%')
            ->orWhere('class_code', 'GUEST')
            ->first();

        $targetClass = $guestClass ?: Classes::first();

        if (!$targetClass) {
            $this->addError('agreeGuestTerms', 'Belum ada kelas yang tersedia di sistem.');
            $this->dispatch('reset-guest-slider');
            return;
        }

        $user = Auth::user();
        $now = now();
        $isNewGuestEnrollment = false;

        if ($user) {
            DB::transaction(function () use ($user, $targetClass, $now, &$isNewGuestEnrollment) {
                $userUpdate = [
                    'terms_accepted' => true,
                    'terms_accepted_at' => $user->terms_accepted_at ?? $now,
                    'updated_at' => $now,
                ];

                if ($targetClass->university_id) {
                    $userUpdate['university_id'] = $targetClass->university_id;
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update($userUpdate);

                DB::table('class_user')
                    ->where('user_id', $user->id)
                    ->update(['is_active' => false]);

                $existingRecord = DB::table('class_user')
                    ->where('user_id', $user->id)
                    ->where('class_id', $targetClass->id)
                    ->first();

                if ($existingRecord) {
                    DB::table('class_user')
                        ->where('user_id', $user->id)
                        ->where('class_id', $targetClass->id)
                        ->update([
                            'is_active' => true,
                            'updated_at' => $now,
                        ]);
                } else {
                    DB::table('class_user')->insert([
                        'class_id' => $targetClass->id,
                        'user_id' => $user->id,
                        'joined_at' => $now,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $isNewGuestEnrollment = true;
                }
            });

            if ($user->email && $isNewGuestEnrollment) {
                Notification::route('mail', $user->email)
                    ->notify(new JoinedClassNotification($targetClass, $now->toDateTimeString(), $user->name));
            }
        }

        session([
            'siswa_active_class_id' => $targetClass->id,
            'siswa_university_id' => $targetClass->university_id,
            'is_guest_mode' => true,
        ]);

        $this->closeGuestModal();

        $this->dispatch('toast-notification', [
            'type' => 'info',
            'message' => 'Anda masuk sebagai Pengunjung (Guest).',
        ]);

        $this->redirectRoute('siswa.dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.siswa.select-class');
    }
}