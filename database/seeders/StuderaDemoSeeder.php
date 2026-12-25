<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Semester;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StuderaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (opsional, untuk cek role admin)
        User::updateOrCreate(
            ['email' => 'admin@studera.test'],
            [
                'name' => 'Admin Studera',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'university' => 'Universitas Indonesia',
                'major' => 'Sistem Informasi',
            ]
        );

        // 2. Mahasiswa Free User (punya 2 semester: 1 lalu, 1 aktif)
        $nadia = User::updateOrCreate(
            ['email' => 'nadia@studera.test'],
            [
                'name' => 'Nadia Pratama',
                'password' => Hash::make('password123'),
                'role' => 'free',
                'university' => 'Universitas Brawijaya',
                'major' => 'Teknik Informatika',
            ]
        );

        $sem1 = Semester::updateOrCreate(
            ['user_id' => $nadia->id, 'name' => 'Semester 2 - Genap 2025/2026'],
            [
                'is_active' => false,
                'ips' => 3.68,
            ]
        );

        $sem2 = Semester::updateOrCreate(
            ['user_id' => $nadia->id, 'name' => 'Semester 3 - Ganjil 2026/2027'],
            [
                'is_active' => true,
                'ips' => 3.82,
            ]
        );

        // Mata kuliah Semester 2 (sudah punya nilai)
        $mkPast = Course::updateOrCreate(
            ['semester_id' => $sem1->id, 'code' => 'IF201'],
            [
                'name' => 'Struktur Data',
                'credits' => 4,
                'lecturer' => 'Dr. Hendra Wijaya',
                'day' => 'Selasa',
                'start_time' => '08:00:00',
                'end_time' => '10:30:00',
                'room' => 'Gedung FILKOM 2.4',
                'grade' => 'A-',
            ]
        );

        Task::updateOrCreate(
            ['course_id' => $mkPast->id, 'title' => 'Implementasi AVL Tree'],
            [
                'description' => 'Laporan dan kode C++ untuk rotasi pohon.',
                'due_date' => now()->subMonths(6),
                'priority' => 'medium',
                'status' => 'done',
            ]
        );

        // Mata kuliah Semester 3 (aktif)
        $mkWeb = Course::updateOrCreate(
            ['semester_id' => $sem2->id, 'code' => 'IF304'],
            [
                'name' => 'Pemrograman Web',
                'credits' => 3,
                'lecturer' => 'Rina Kusuma, M.Kom.',
                'day' => 'Senin',
                'start_time' => '10:00:00',
                'end_time' => '12:30:00',
                'room' => 'Lab RPL 1',
                'grade' => null,
            ]
        );

        $mkBasisData = Course::updateOrCreate(
            ['semester_id' => $sem2->id, 'code' => 'IF308'],
            [
                'name' => 'Basis Data Lanjut',
                'credits' => 3,
                'lecturer' => 'Budi Santoso, Ph.D.',
                'day' => 'Rabu',
                'start_time' => '13:00:00',
                'end_time' => '15:30:00',
                'room' => 'Gedung F 3.1',
                'grade' => null,
            ]
        );

        $mkStat = Course::updateOrCreate(
            ['semester_id' => $sem2->id, 'code' => 'IF312'],
            [
                'name' => 'Probabilitas & Statistika',
                'credits' => 2,
                'lecturer' => 'Dewi Anggraini, M.Si.',
                'day' => 'Kamis',
                'start_time' => '07:30:00',
                'end_time' => '09:10:00',
                'room' => 'Ruang 402',
                'grade' => null,
            ]
        );

        // Tugas-tugas Nadia di semester aktif
        Task::updateOrCreate(
            ['course_id' => $mkWeb->id, 'title' => 'Setup Auth & Migration Laravel'],
            [
                'description' => 'Pastikan relasi foreign key berjalan saat migrate.',
                'due_date' => now()->addDays(2),
                'priority' => 'high',
                'status' => 'in_progress',
            ]
        );

        Task::updateOrCreate(
            ['course_id' => $mkWeb->id, 'title' => 'Wireframe Dashboard Studera'],
            [
                'description' => 'Draft layout responsif desktop dan mobile.',
                'due_date' => now()->addDays(6),
                'priority' => 'medium',
                'status' => 'pending',
            ]
        );

        Task::updateOrCreate(
            ['course_id' => $mkBasisData->id, 'title' => 'Normalisasi ERD Proyek Kelompok'],
            [
                'description' => 'Dokumentasikan relasi 1-N dan index kolom.',
                'due_date' => now()->addDays(4),
                'priority' => 'high',
                'status' => 'pending',
            ]
        );

        Task::updateOrCreate(
            ['course_id' => $mkStat->id, 'title' => 'Latihan Distribusi Normal'],
            [
                'description' => 'Kerjakan soal nomor 1 sampai 10.',
                'due_date' => now()->subDay(),
                'priority' => 'low',
                'status' => 'done',
            ]
        );

        // 3. Mahasiswa Premium User (untuk uji isolasi data antar user)
        $raka = User::updateOrCreate(
            ['email' => 'raka@studera.test'],
            [
                'name' => 'Raka Mahendra',
                'password' => Hash::make('password123'),
                'role' => 'premium',
                'university' => 'ITS Surabaya',
                'major' => 'Informatika',
            ]
        );

        $semRaka = Semester::updateOrCreate(
            ['user_id' => $raka->id, 'name' => 'Semester 5 - Ganjil 2026/2027'],
            [
                'is_active' => true,
                'ips' => 3.90,
            ]
        );

        $mkRaka = Course::updateOrCreate(
            ['semester_id' => $semRaka->id, 'code' => 'IF501'],
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'credits' => 3,
                'lecturer' => 'Ir. Antonius, M.T.',
                'day' => 'Jumat',
                'start_time' => '09:00:00',
                'end_time' => '11:30:00',
                'room' => 'RPL-2',
                'grade' => null,
            ]
        );

        Task::updateOrCreate(
            ['course_id' => $mkRaka->id, 'title' => 'SRS Dokumen Studera'],
            [
                'description' => 'Review kebutuhan fungsional dan non-fungsional.',
                'due_date' => now()->addDays(5),
                'priority' => 'medium',
                'status' => 'in_progress',
            ]
        );
    }
}
