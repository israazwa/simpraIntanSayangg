<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\University;
use App\Models\User;
use App\Models\Classes;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use App\Models\LearningLayout;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\MaterialProgress;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. BUAT UNIVERSITAS DEFAULT
        $defaultUniv = University::firstOrCreate(
            ['code' => 'UDINUS'],
            ['name' => 'Universitas Dian Nuswantoro']
        );

        // 2. BUAT USERS (Superadmin, Dosen, Admin, Mahasiswa)
        $superadmin = User::firstOrCreate(
            ['email' => '111202315287@mhs.dinus.ac.id'],
            [
                'university_id' => $defaultUniv->id,
                'name' => 'Isra Saqiba',
                'role' => 'superadmin',
                'nidn' => '0000000001',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $dosen = User::firstOrCreate(
            ['email' => 'dosen@dinus.ac.id'],
            [
                'university_id' => $defaultUniv->id,
                'name' => 'Dr. Budi Santoso, M.Kom.',
                'role' => 'dosen',
                'nidn' => '0612048501',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@dinus.ac.id'],
            [
                'university_id' => $defaultUniv->id,
                'name' => 'Administrator SIMPRA',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $mahasiswa1 = User::firstOrCreate(
            ['email' => 'mahasiswa1@mhs.dinus.ac.id'],
            [
                'university_id' => $defaultUniv->id,
                'name' => 'Ahmad Rizky',
                'role' => 'mahasiswa',
                'nim' => 'A11.2023.15001',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $mahasiswa2 = User::firstOrCreate(
            ['email' => 'mahasiswa2@mhs.dinus.ac.id'],
            [
                'university_id' => $defaultUniv->id,
                'name' => 'Siti Nurhaliza',
                'role' => 'mahasiswa',
                'nim' => 'A11.2023.15002',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 3. BUAT KELAS GUEST / UMUM SIMPRA (KELAS UTAMA)
        $kelasGuest = Classes::firstOrCreate(
            ['class_code' => 'GST-Guest'],
            [
                'university_id' => $defaultUniv->id,
                'dosen_id' => $superadmin->id,
                'name' => 'Kelas Guest / Umum SIMPRA',
                'description' => 'Kelas default/terbuka untuk pengguna publik & pengujian simulasi.',
                'is_active' => true,
            ]
        );

        // Daftarkan Mahasiswa ke Kelas Guest
        $kelasGuest->users()->syncWithoutDetaching([
            $mahasiswa1->id => ['joined_at' => now(), 'is_active' => true],
            $mahasiswa2->id => ['joined_at' => now(), 'is_active' => true],
            $superadmin->id => ['joined_at' => now(), 'is_active' => true],
        ]);

        // 4. BUAT PRE-TEST DI KELAS GUEST
        $pretest = Quiz::create([
            'class_id' => $kelasGuest->id,
            'type' => 'pretest',
            'title' => 'Pre-Test Anatomi Dasar',
            'description' => 'Uji kemampuan awal mengenai bagian dasar otak manusia.',
            'duration_minutes' => 10,
            'passing_score' => 60,
            'order_index' => 1,
            'is_active' => true,
        ]);

        $qPre1 = Question::create([
            'quiz_id' => $pretest->id,
            'question_text' => 'Bagian otak mana yang berfungsi mengatur keseimbangan dan koordinasi tubuh?',
            'type' => 'multiple_choice',
            'points' => 50,
        ]);
        Option::create(['question_id' => $qPre1->id, 'option_text' => 'Cerebrum (Otak Besar)', 'is_correct' => false]);
        Option::create(['question_id' => $qPre1->id, 'option_text' => 'Cerebellum (Otak Kecil)', 'is_correct' => true]);
        Option::create(['question_id' => $qPre1->id, 'option_text' => 'Batang Otak', 'is_correct' => false]);
        Option::create(['question_id' => $qPre1->id, 'option_text' => 'Hypothalamus', 'is_correct' => false]);

        $qPre2 = Question::create([
            'quiz_id' => $pretest->id,
            'question_text' => 'Lobus otak mana yang bertanggung jawab atas proses penglihatan?',
            'type' => 'multiple_choice',
            'points' => 50,
        ]);
        Option::create(['question_id' => $qPre2->id, 'option_text' => 'Lobus Frontal', 'is_correct' => false]);
        Option::create(['question_id' => $qPre2->id, 'option_text' => 'Lobus Parietal', 'is_correct' => false]);
        Option::create(['question_id' => $qPre2->id, 'option_text' => 'Lobus Occipital', 'is_correct' => true]);
        Option::create(['question_id' => $qPre2->id, 'option_text' => 'Lobus Temporal', 'is_correct' => false]);

        // 5. BUAT MATERI PEMBELAJARAN DI KELAS GUEST
        $materi1 = Material::create([
            'class_id' => $kelasGuest->id,
            'title' => 'Pengantar Struktur Otak Manusia',
            'description' => 'Penjelasan komprehensif mengenai pembagian area utama sistem saraf pusat.',
            'media_type' => 'youtube',
            'file_path' => 'https://www.youtube.com/watch?v=gA4A57g652w',
            'content' => 'Otak manusia terdiri dari tiga bagian utama: Cerebrum, Cerebellum, dan Brainstem.',
        ]);

        $materi2 = Material::create([
            'class_id' => $kelasGuest->id,
            'title' => 'Modul Panduan Visual 3D Brain Anatomy',
            'description' => 'Buku panduan PDF untuk melakukan eksplorasi model 3D dan AR.',
            'media_type' => 'pdf',
            'file_path' => 'materials/modul_anatomi_otak.pdf',
            'content' => 'Pelajari koordinat dan lobus frontal sebelum memulai simulasi VR/3D.',
        ]);

        // 6. BUAT KUIS LATIHAN DI KELAS GUEST
        $kuisLatihan = Quiz::create([
            'class_id' => $kelasGuest->id,
            'type' => 'quiz',
            'title' => 'Latihan Kuis Lobus & Fungsi Otak',
            'description' => 'Kuis latihan mandiri untuk menguji pemahaman materi 1 dan 2.',
            'duration_minutes' => 15,
            'passing_score' => 70,
            'order_index' => 2,
            'is_active' => true,
        ]);

        // Soal Essay dengan Referensi AI
        Question::create([
            'quiz_id' => $kuisLatihan->id,
            'question_text' => 'Jelaskan fungsi utama dari Lobus Frontal pada otak manusia!',
            'type' => 'essay',
            'points' => 50,
            'correct_answer' => 'Lobus frontal berfungsi untuk proses berpikir tingkat tinggi, perencanaan, pengambilan keputusan, emosi, dan kontrol gerakan motorik.',
            'ai_evaluation_rubric' => 'Harus menyebutkan minimal fungsi perencanaan/pengambilan keputusan dan kontrol motorik.',
        ]);

        // Soal PG
        $qKuis2 = Question::create([
            'quiz_id' => $kuisLatihan->id,
            'question_text' => 'Bagian otak yang menghubungkan otak besar dengan sumsum tulang belakang adalah...',
            'type' => 'multiple_choice',
            'points' => 50,
        ]);
        Option::create(['question_id' => $qKuis2->id, 'option_text' => 'Batang Otak (Brainstem)', 'is_correct' => true]);
        Option::create(['question_id' => $qKuis2->id, 'option_text' => 'Thalamus', 'is_correct' => false]);
        Option::create(['question_id' => $qKuis2->id, 'option_text' => 'Hippocampus', 'is_correct' => false]);
        Option::create(['question_id' => $qKuis2->id, 'option_text' => 'Amygdala', 'is_correct' => false]);

        // 7. BUAT POST-TEST DI KELAS GUEST
        $posttest = Quiz::create([
            'class_id' => $kelasGuest->id,
            'type' => 'posttest',
            'title' => 'Post-Test Ujian Akhir Sesi Anatomi',
            'description' => 'Evaluasi komprehensif penentu kelulusan modul anatomi.',
            'duration_minutes' => 20,
            'passing_score' => 75,
            'order_index' => 3,
            'is_active' => true,
        ]);

        $qPost1 = Question::create([
            'quiz_id' => $posttest->id,
            'question_text' => 'Struktur mana yang berperan penting dalam pembentukan ingatan jangka panjang?',
            'type' => 'multiple_choice',
            'points' => 100,
        ]);
        Option::create(['question_id' => $qPost1->id, 'option_text' => 'Hippocampus', 'is_correct' => true]);
        Option::create(['question_id' => $qPost1->id, 'option_text' => 'Cerebellum', 'is_correct' => false]);
        Option::create(['question_id' => $qPost1->id, 'option_text' => 'Lobus Parietal', 'is_correct' => false]);

        // 8. BUAT ALUR PEMBELAJARAN (LEARNING LAYOUTS) DI KELAS GUEST
        LearningLayout::create([
            'class_id' => $kelasGuest->id,
            'learnable_type' => Quiz::class,
            'learnable_id' => $pretest->id,
            'order_position' => 1,
        ]);

        LearningLayout::create([
            'class_id' => $kelasGuest->id,
            'learnable_type' => Material::class,
            'learnable_id' => $materi1->id,
            'order_position' => 2,
        ]);

        LearningLayout::create([
            'class_id' => $kelasGuest->id,
            'learnable_type' => Material::class,
            'learnable_id' => $materi2->id,
            'order_position' => 3,
        ]);

        LearningLayout::create([
            'class_id' => $kelasGuest->id,
            'learnable_type' => Quiz::class,
            'learnable_id' => $kuisLatihan->id,
            'order_position' => 4,
        ]);

        LearningLayout::create([
            'class_id' => $kelasGuest->id,
            'learnable_type' => Quiz::class,
            'learnable_id' => $posttest->id,
            'order_position' => 5,
        ]);

        // 9. DUMMY PROGRESS & ATTEMPT MAHASISWA
        MaterialProgress::create([
            'user_id' => $mahasiswa1->id,
            'learnable_type' => Material::class,
            'learnable_id' => $materi1->id,
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $attempt1 = QuizAttempt::create([
            'user_id' => $mahasiswa1->id,
            'quiz_id' => $pretest->id,
            'score' => 100,
            'is_passed' => true,
            'completed_at' => now(),
        ]);

        QuizAttemptAnswer::create([
            'quiz_attempt_id' => $attempt1->id,
            'question_id' => $qPre1->id,
            'answer_text' => 'Cerebellum (Otak Kecil)',
            'score_given' => 50,
            'feedback' => 'Jawaban benar.',
        ]);

        QuizAttemptAnswer::create([
            'quiz_attempt_id' => $attempt1->id,
            'question_id' => $qPre2->id,
            'answer_text' => 'Lobus Occipital',
            'score_given' => 50,
            'feedback' => 'Jawaban benar.',
        ]);

        $this->command->info('Database seeder berhasil di-run! Semua data terhubung ke Kelas Guest (GST-Guest).');
    }
}