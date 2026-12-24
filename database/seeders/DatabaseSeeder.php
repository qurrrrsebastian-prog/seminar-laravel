<?php

namespace Database\Seeders;

use App\Entity\Model\Admin;
use App\Entity\Model\Mahasiswa;
use App\Entity\Model\Seminar;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'password' => 'admin123', // di-hash otomatis (cast hashed)
            'nama' => 'Administrator',
        ]);

        Mahasiswa::create([
            'nim' => '2400000001',
            'nama' => 'Avatar Putra',
            'email' => 'avatar@budiluhur.ac.id',
            'password' => 'password123', // di-hash otomatis (cast hashed)
        ]);

        // 1) Gratis + bersertifikat, tanggal hari ini.
        Seminar::create([
            'judul' => 'Laravel untuk Pemula',
            'deskripsi' => 'Belajar dasar framework Laravel dari nol hingga membuat aplikasi pertama.',
            'pembicara' => 'Budi Santoso',
            'tanggal' => today(),
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '12:00',
            'lokasi' => 'Aula Gedung A',
            'kuota' => 50,
            'harga' => 0,
            'bersertifikat' => true,
            'status' => 'AKTIF',
        ]);

        // 2) Berbayar + bersertifikat.
        Seminar::create([
            'judul' => 'Advanced Cyber Security',
            'deskripsi' => 'Teknik pengamanan aplikasi web modern dan praktik defensive security.',
            'pembicara' => 'Siti Rahma',
            'tanggal' => today()->addDays(7),
            'waktu_mulai' => '13:00',
            'waktu_selesai' => '16:00',
            'lokasi' => 'Lab Komputer 3',
            'kuota' => 30,
            'harga' => 75000,
            'bersertifikat' => true,
            'status' => 'AKTIF',
        ]);

        // 3) Berbayar, tanpa sertifikat.
        Seminar::create([
            'judul' => 'Artificial Intelligence Basics',
            'deskripsi' => 'Pengenalan kecerdasan buatan dan penerapan machine learning di industri.',
            'pembicara' => 'Andi Wijaya',
            'tanggal' => today()->addDays(14),
            'waktu_mulai' => '10:00',
            'waktu_selesai' => '15:00',
            'lokasi' => 'Auditorium Utama',
            'kuota' => 100,
            'harga' => 50000,
            'bersertifikat' => false,
            'status' => 'AKTIF',
        ]);
    }
}
