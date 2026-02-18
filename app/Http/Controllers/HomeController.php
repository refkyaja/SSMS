<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita; // Jika ada model Berita

class HomeController extends Controller
{
    public function index()
    {
        // Data dummy untuk guru
        $guru = [
            [
                'nama' => 'Siti Nurhaliza, S.Pd',
                'jabatan' => 'Kepala Sekolah',
                'deskripsi' => 'S1 Pendidikan Anak Usia Dini, 15 tahun pengalaman mengajar',
                'foto' => 'images/kepala-sekolah.jpg'
            ],
            [
                'nama' => 'Ahmad Rizki, S.Pd',
                'jabatan' => 'Guru Kelompok A',
                'deskripsi' => 'S1 Pendidikan Guru PAUD, spesialis anak usia 4-5 tahun',
                'foto' => 'images/kepala-sekolah.jpg'
            ],
            [
                'nama' => 'Maya Sari, S.Pd',
                'jabatan' => 'Guru Kelompok B',
                'deskripsi' => 'S1 Psikologi Pendidikan, ahli perkembangan anak',
                'foto' => 'images/kepala-sekolah.jpg'
            ],
        ];

        // Data dummy untuk kegiatan
        $kegiatan = [
            [
                'judul' => 'Field Trip ke Kebun Binatang',
                'tanggal' => '15 Maret 2024',
                'deskripsi' => 'Anak-anak belajar mengenal berbagai jenis hewan',
                'foto' => 'images/kegiatan1.jpg'
            ],
            [
                'judul' => 'Pentas Seni Akhir Tahun',
                'tanggal' => '20 Juni 2024',
                'deskripsi' => 'Pertunjukan bakat dan kreativitas anak-anak',
                'foto' => 'images/kegiatan2.jpg'
            ],
        ];

        // Data berita - PASTIKAN MENGGUNAKAN ARRAY, BUKAN OBJECT
        $berita = [
            [
                'judul' => 'Penerimaan Peserta Didik Baru Tahun 2024',
                'deskripsi' => 'Pendaftaran peserta didik baru tahun ajaran 2024/2025 sudah dibuka.',
                'tanggal' => '2 hari yang lalu',
                'link' => '/berita'
            ],
            [
                'judul' => 'Workshop Parenting untuk Orang Tua',
                'deskripsi' => 'Mengundang orang tua untuk workshop tentang pendidikan anak usia dini.',
                'tanggal' => '7 hari yang lalu',
                'link' => '/berita'
            ],
            [
                'judul' => 'Libur Semester Genap 2024',
                'deskripsi' => 'Jadwal libur semester genap tahun ajaran 2023/2024.',
                'tanggal' => '14 hari yang lalu',
                'link' => '/berita'
            ]
        ];

        // Jika ada query database, konversi ke array
        // try {
        //     $beritaFromDB = Berita::latest()->take(3)->get()->toArray();
        //     $berita = $beritaFromDB;
        // } catch (\Exception $e) {
        //     // Gunakan data dummy jika query error
        //     $berita = $berita;
        // }

        return view('home', compact('guru', 'kegiatan', 'berita'));
    }
}