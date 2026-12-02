<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. TRIGGER PROTEKSI KELAS GUEST ('GST-Guest')
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_guest_class');
        DB::unprepared("
            CREATE TRIGGER prevent_delete_guest_class
            BEFORE DELETE ON classes
            FOR EACH ROW
            BEGIN
                IF OLD.class_code = 'GST-Guest' THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Kelas Guest SIMPRA (GST-Guest) dilindungi sistem dan tidak dapat dihapus!';
                END IF;
            END
        ");

        DB::unprepared('DROP TRIGGER IF EXISTS prevent_update_guest_class_code');
        DB::unprepared("
            CREATE TRIGGER prevent_update_guest_class_code
            BEFORE UPDATE ON classes
            FOR EACH ROW
            BEGIN
                IF OLD.class_code = 'GST-Guest' AND NEW.class_code <> 'GST-Guest' THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Kode kelas GST-Guest tidak dapat diubah!';
                END IF;
            END
        ");

        // 2. TRIGGER PROTEKSI UNIVERSITAS DEFAULT ('UDINUS')
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_default_university');
        DB::unprepared("
            CREATE TRIGGER prevent_delete_default_university
            BEFORE DELETE ON universities
            FOR EACH ROW
            BEGIN
                IF OLD.code = 'UDINUS' THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Universitas default sistem (UDINUS) tidak dapat dihapus!';
                END IF;
            END
        ");

        DB::unprepared('DROP TRIGGER IF EXISTS prevent_update_default_university_code');
        DB::unprepared("
            CREATE TRIGGER prevent_update_default_university_code
            BEFORE UPDATE ON universities
            FOR EACH ROW
            BEGIN
                IF OLD.code = 'UDINUS' AND NEW.code <> 'UDINUS' THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Kode universitas UDINUS tidak dapat diubah!';
                END IF;
            END
        ");

        // 3. TRIGGER PROTEKSI SUPERADMIN UTAMA
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_primary_superadmin');
        DB::unprepared("
            CREATE TRIGGER prevent_delete_primary_superadmin
            BEFORE DELETE ON users
            FOR EACH ROW
            BEGIN
                IF OLD.email = '111202315287@mhs.dinus.ac.id' OR OLD.role = 'superadmin' THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Akun Superadmin utama dilindungi sistem dan tidak dapat dihapus!';
                END IF;
            END
        ");

        DB::unprepared('DROP TRIGGER IF EXISTS prevent_downgrade_primary_superadmin');
        DB::unprepared("
            CREATE TRIGGER prevent_downgrade_primary_superadmin
            BEFORE UPDATE ON users
            FOR EACH ROW
            BEGIN
                IF OLD.email = '111202315287@mhs.dinus.ac.id' AND (NEW.role <> 'superadmin' OR NEW.email <> '111202315287@mhs.dinus.ac.id') THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'AKSES DITOLAK: Role dan email Superadmin utama tidak dapat diubah!';
                END IF;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_guest_class');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_update_guest_class_code');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_default_university');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_update_default_university_code');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_delete_primary_superadmin');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_downgrade_primary_superadmin');
    }
};