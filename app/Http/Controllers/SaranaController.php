<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SaranaController extends Controller
{
    // Sarana Infrastruktur
public function infrastruktur()
{
    $fasilitas = [
        'bangunan' => [
            [
                'nama' => 'Gedung Utama',
                'deskripsi' => 'Gedung dua lantai dengan 6 ruang kelas, ruang guru, dan ruang kepala sekolah',
                'spesifikasi' => [
                    'Luas Bangunan' => '800 m²',
                    'Jumlah Lantai' => '2 Lantai',
                    'Ruang Kelas' => '6 Ruang',
                    'Status' => 'Milik Sendiri'
                ],
                'fasilitas' => ['AC di setiap ruang', 'Pencahayaan alami maksimal', 'Ventilasi udara baik'],
                'foto' => ['gedung1.jpg', 'gedung2.jpg', 'gedung3.jpg']
            ],
            [
                'nama' => 'Ruang Kelas',
                'deskripsi' => 'Ruang kelas yang nyaman dan aman dengan kapasitas 20 siswa per kelas',
                'spesifikasi' => [
                    'Ukuran' => '7x8 meter',
                    'Kapasitas' => '20 siswa',
                    'Lantai' => 'Vinyl anak (anti slip)',
                    'Dinding' => 'Cat tembok ramah anak'
                ],
                'fasilitas' => ['Meja kursi anak', 'Papan tulis putih', 'Rak buku', 'Display karya siswa'],
                'foto' => ['images/kelas.jpeg', 'kelas2.jpg', 'kelas3.jpg']
            ]
        ],
        
        'area_bermain' => [
            [
                'nama' => 'Playground Outdoor',
                'deskripsi' => 'Area bermain outdoor yang luas dengan berbagai permainan edukatif',
                'spesifikasi' => [
                    'Luas Area' => '300 m²',
                    'Permainan' => '10 jenis',
                    'Material' => 'Besi galvanis & kayu',
                    'Keamanan' => 'Rubber flooring'
                ],
                'fasilitas' => ['Perosotan', 'Ayunan', 'Jungkat-jungkit', 'Panjat tali', 'Jembatan gantung'],
                'foto' => ['playground1.jpg', 'playground2.jpg', 'playground3.jpg']
            ],
            [
                'nama' => 'Kolam Renang Mini',
                'deskripsi' => 'Kolam renang khusus anak dengan kedalaman aman 60 cm',
                'spesifikasi' => [
                    'Ukuran' => '5x10 meter',
                    'Kedalaman' => '60 cm',
                    'Sistem Air' => 'Sirkulasi & filtrasi',
                    'Suhu Air' => '28-30°C'
                ],
                'fasilitas' => ['Pelampung safety', 'Peralatan renang', 'Area ganti', 'Shower'],
                'foto' => ['kolam1.jpg', 'kolam2.jpg']
            ]
        ],
        
        'fasilitas_penunjang' => [
            [
                'nama' => 'Perpustakaan Mini',
                'deskripsi' => 'Ruang baca dengan koleksi buku anak-anak dan pendidikan',
                'spesifikasi' => [
                    'Koleksi Buku' => '500+ judul',
                    'Jenis Buku' => 'Buku cerita, ensiklopedia, pendidikan',
                    'Area Baca' => 'Karpet empuk & bean bag',
                    'Sistem' => 'Peminjaman teratur'
                ],
                'fasilitas' => ['Rak buku rendah', 'Area baca nyaman', 'Buku bergambar', 'Story corner'],
                'foto' => ['perpustakaan1.jpg', 'perpustakaan2.jpg']
            ],
            [
                'nama' => 'Ruang UKS',
                'deskripsi' => 'Fasilitas kesehatan lengkap dengan perawat jaga',
                'spesifikasi' => [
                    'Luas' => '4x4 meter',
                    'Tenaga' => 'Perawat bersertifikat',
                    'Obat' => 'P3K lengkap',
                    'Peralatan' => 'Timbangan, pengukur tinggi'
                ],
                'fasilitas' => ['Tempat tidur', 'Kotak P3K', 'Alat kesehatan', 'Buku kesehatan'],
                'foto' => ['uks1.jpg']
            ],
            [
                'nama' => 'Ruang Makan',
                'deskripsi' => 'Area makan bersama dengan dapur bersih dan higienis',
                'spesifikasi' => [
                    'Kapasitas' => '50 anak',
                    'Peralatan' => 'Food grade',
                    'Kebersihan' => 'Standar kesehatan',
                    'Menu' => 'Gizi seimbang'
                ],
                'fasilitas' => ['Meja makan anak', 'Wastafel kecil', 'Peralatan makan', 'Display makanan'],
                'foto' => ['makan1.jpg', 'makan2.jpg']
            ]
        ],
        
        'keamanan' => [
            [
                'nama' => 'Sistem Keamanan',
                'deskripsi' => 'Sistem keamanan 24 jam untuk kenyamanan orang tua',
                'item' => [
                    'CCTV' => '12 kamera di seluruh area',
                    'Security' => 'Satpam 24 jam',
                    'Pagar' => 'Pagar setinggi 2 meter',
                    'Akses' => 'Sistem kartu orang tua'
                ],
                'foto' => ['keamanan1.jpg', 'keamanan2.jpg']
            ]
        ],
        
        // Data untuk galeri foto
        'galeri_foto' => [
            [
                'kategori' => 'Bangunan',
                'foto' => [
                    ['src' => 'gedung1.jpg', 'alt' => 'Gedung Utama Depan'],
                    ['src' => 'gedung2.jpg', 'alt' => 'Gedung Samping'],
                    ['src' => 'gedung3.jpg', 'alt' => 'Pintu Masuk'],
                    ['src' => 'kelas1.jpg', 'alt' => 'Ruang Kelas A'],
                    ['src' => 'kelas2.jpg', 'alt' => 'Ruang Kelas B'],
                    ['src' => 'kelas3.jpg', 'alt' => 'Ruang Kelas C']
                ]
            ],
            [
                'kategori' => 'Area Bermain',
                'foto' => [
                    ['src' => 'playground1.jpg', 'alt' => 'Playground Utama'],
                    ['src' => 'playground2.jpg', 'alt' => 'Area Perosotan'],
                    ['src' => 'playground3.jpg', 'alt' => 'Jungkat-jungkit'],
                    ['src' => 'kolam1.jpg', 'alt' => 'Kolam Renang'],
                    ['src' => 'kolam2.jpg', 'alt' => 'Area Bermain Air']
                ]
            ],
            [
                'kategori' => 'Fasilitas Penunjang',
                'foto' => [
                    ['src' => 'perpustakaan1.jpg', 'alt' => 'Perpustakaan'],
                    ['src' => 'perpustakaan2.jpg', 'alt' => 'Area Baca'],
                    ['src' => 'uks1.jpg', 'alt' => 'Ruang UKS'],
                    ['src' => 'makan1.jpg', 'alt' => 'Ruang Makan'],
                    ['src' => 'makan2.jpg', 'alt' => 'Area Makan Bersama']
                ]
            ]
        ]
    ];

    return view('sarana.infrastruktur', [
        'title' => 'Sarana Infrastruktur',
        'fasilitas' => $fasilitas
    ]);
}
    // Sarana Pembelajaran
 public function pembelajaran()
    {
        $pembelajaran = [
            'media_visual' => [
                [
                    'nama' => 'Smart TV Interaktif',
                    'icon' => 'fas fa-tv',
                    'gradient' => 'from-blue-500 to-cyan-500',
                    'deskripsi' => 'TV layar sentuh 65" dengan konten edukasi interaktif untuk pembelajaran menyenangkan.',
                    'spesifikasi' => [
                        'Ukuran: 65 Inch 4K',
                        'Fitur: Touch Screen',
                        'Konten: 500+ Video Edukasi',
                        'Koneksi: WiFi & Bluetooth'
                    ],
                    'kegunaan' => ['Belajar Huruf', 'Pengenalan Angka', 'Cerita Interaktif', 'Lagu Anak']
                ],
                [
                    'nama' => 'Proyektor Digital',
                    'icon' => 'fas fa-video',
                    'gradient' => 'from-purple-500 to-pink-500',
                    'deskripsi' => 'Proyektor Full HD dengan speaker terintegrasi untuk presentasi visual yang menarik.',
                    'spesifikasi' => [
                        'Resolusi: 1920x1080',
                        'Lumen: 3500 ANSI',
                        'Sound: 20W Stereo',
                        'Koneksi: HDMI & USB'
                    ],
                    'kegunaan' => ['Presentasi', 'Film Edukasi', 'Story Telling', 'Tutorial Visual']
                ],
                [
                    'nama' => 'Sound System',
                    'icon' => 'fas fa-volume-up',
                    'gradient' => 'from-green-500 to-emerald-500',
                    'deskripsi' => 'Sistem audio profesional untuk kegiatan seni, musik, dan pengumuman sekolah.',
                    'spesifikasi' => [
                        'Power: 1000W RMS',
                        'Speaker: 4 Channel',
                        'Mic: Wireless 4 Set',
                        'Input: Bluetooth & AUX'
                    ],
                    'kegunaan' => ['Seni Musik', 'Pengumuman', 'Kegiatan Panggung', 'Belajar Lagu']
                ]
            ],
            
            'kit_edukatif' => [
                [
                    'nama' => 'Kit Matematika',
                    'icon' => 'fas fa-calculator',
                    'bg_color' => 'bg-blue-600',
                    'text_color' => 'text-blue-600',
                    'deskripsi' => 'Alat peraga matematika untuk pengenalan angka dan operasi dasar.',
                    'jumlah' => '25 Set'
                ],
                [
                    'nama' => 'Kit Sains',
                    'icon' => 'fas fa-flask',
                    'bg_color' => 'bg-green-600',
                    'text_color' => 'text-green-600',
                    'deskripsi' => 'Peralatan sains sederhana untuk eksperimen anak usia dini.',
                    'jumlah' => '15 Set'
                ],
                [
                    'nama' => 'Kit Seni',
                    'icon' => 'fas fa-palette',
                    'bg_color' => 'bg-purple-600',
                    'text_color' => 'text-purple-600',
                    'deskripsi' => 'Perlengkapan seni lengkap untuk mengembangkan kreativitas.',
                    'jumlah' => '30 Set'
                ],
                [
                    'nama' => 'Kit Bahasa',
                    'icon' => 'fa-solid fa-language',
                    'bg_color' => 'bg-yellow-600',
                    'text_color' => 'text-yellow-600',
                    'deskripsi' => 'Media pembelajaran bahasa Inggris dan Indonesia yang menarik.',
                    'jumlah' => '20 Set'
                ]
            ],
            
            'software' => [
                [
                    'nama' => 'ABC Learning App',
                    'deskripsi' => 'Aplikasi interaktif untuk belajar huruf dan membaca'
                ],
                [
                    'nama' => 'Math Adventure',
                    'deskripsi' => 'Game edukasi matematika dengan konsep petualangan'
                ],
                [
                    'nama' => 'Science Explorer',
                    'deskripsi' => 'Simulasi sains sederhana untuk anak usia dini'
                ],
                [
                    'nama' => 'Art Studio Digital',
                    'deskripsi' => 'Software menggambar dan mewarnai digital'
                ]
            ],
            
            'platform' => [
                [
                    'nama' => 'Parent Portal',
                    'deskripsi' => 'Platform untuk orang tua memantau perkembangan anak'
                ],
                [
                    'nama' => 'E-Library',
                    'deskripsi' => 'Perpustakaan digital dengan koleksi buku anak'
                ],
                [
                    'nama' => 'Learning Management System',
                    'deskripsi' => 'Sistem manajemen pembelajaran terintegrasi'
                ],
                [
                    'nama' => 'Digital Report Card',
                    'deskripsi' => 'Rapor digital dengan analisis perkembangan'
                ]
            ],
            
            'bahan_ajar' => [
                [
                    'nama' => 'Modul PAUD',
                    'icon' => 'fas fa-book',
                    'color' => 'text-blue-600',
                    'badge_color' => 'bg-blue-100 text-blue-800',
                    'deskripsi' => 'Kurikulum terbaru 2024',
                    'jumlah' => '12 Modul',
                    'tingkat' => 'Kelompok A-B',
                    'update' => 'Jan 2024'
                ],
                [
                    'nama' => 'Buku Cerita',
                    'icon' => 'fas fa-book-open',
                    'color' => 'text-green-600',
                    'badge_color' => 'bg-green-100 text-green-800',
                    'deskripsi' => 'Koleksi cerita bergambar',
                    'jumlah' => '150 Judul',
                    'tingkat' => 'Usia 3-6 Tahun',
                    'update' => 'Mar 2024'
                ],
                [
                    'nama' => 'Flash Card',
                    'icon' => 'fas fa-images',
                    'color' => 'text-purple-600',
                    'badge_color' => 'bg-purple-100 text-purple-800',
                    'deskripsi' => 'Kartu pembelajaran visual',
                    'jumlah' => '500 Kartu',
                    'tingkat' => 'Semua Usia',
                    'update' => 'Feb 2024'
                ],
                [
                    'nama' => 'Worksheet',
                    'icon' => 'fas fa-file-alt',
                    'color' => 'text-yellow-600',
                    'badge_color' => 'bg-yellow-100 text-yellow-800',
                    'deskripsi' => 'Lembar kerja harian',
                    'jumlah' => '300 Lembar',
                    'tingkat' => 'Kelompok A-B',
                    'update' => 'Apr 2024'
                ]
            ],
            
            'sistem' => [
                [
                    'nama' => 'Pembelajaran Tematik',
                    'icon' => 'fas fa-th-large',
                    'bg_color' => 'bg-blue-100',
                    'deskripsi' => 'Pembelajaran terintegrasi berdasarkan tema menarik'
                ],
                [
                    'nama' => 'Sentra Bermain',
                    'icon' => 'fas fa-puzzle-piece',
                    'bg_color' => 'bg-green-100',
                    'deskripsi' => 'Area bermain dengan berbagai pusat pembelajaran'
                ],
                [
                    'nama' => 'Project Based Learning',
                    'icon' => 'fas fa-project-diagram',
                    'bg_color' => 'bg-purple-100',
                    'deskripsi' => 'Belajar melalui proyek dan eksplorasi langsung'
                ]
            ]
        ];

        return view('sarana.pembelajaran', [
            'title' => 'Sarana Pembelajaran',
            'pembelajaran' => $pembelajaran
        ]);
    }
}