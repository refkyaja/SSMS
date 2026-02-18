<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function kegiatan()
    {
        return view('akademik.kegiatan', [
            'title' => 'Kegiatan Sekolah TK',
            'kegiatan' => [
                'Upacara Bendera',
                'Field Trip',
                'Pentas Seni',
                'Hari Besar Nasional'
            ]
        ]);
    }

    public function prestasi()
    {
        return view('akademik.prestasi', [
            'title' => 'Prestasi Siswa',
            'prestasi' => [
                'Juara 1 Lomba Mewarnai Tingkat Kota',
                'Juara 2 Lomba Menyanyi TK Se-Kecamatan',
                'Juara 3 Lomba Cerita Bergambar'
            ]
        ]);
    }

    public function ekstrakurikuler()
    {
        return view('akademik.ekstrakurikuler', [
            'title' => 'Ekstrakurikuler',
            'ekskul' => [
                'Tari Tradisional',
                'Menggambar & Mewarnai',
                'Bermain Musik',
                'Bercerita (Story Telling)'
            ]
        ]);
    }

  
     public function bahanAjar()
    {
        $kurikulum = [
            'aspek_perkembangan' => [
                [
                    'nama' => 'Nilai Agama & Moral',
                    'icon' => 'fas fa-hands-praying',
                    'gradient' => 'from-blue-500 to-cyan-500',
                    'deskripsi' => 'Pengenalan nilai agama dan budi pekerti'
                ],
                [
                    'nama' => 'Fisik Motorik',
                    'icon' => 'fas fa-running',
                    'gradient' => 'from-green-500 to-emerald-500',
                    'deskripsi' => 'Perkembangan motorik kasar dan halus'
                ],
                [
                    'nama' => 'Kognitif',
                    'icon' => 'fas fa-brain',
                    'gradient' => 'from-yellow-500 to-orange-500',
                    'deskripsi' => 'Berpikir, logika, dan problem solving'
                ],
                [
                    'nama' => 'Bahasa',
                    'icon' => 'fas fa-language',
                    'gradient' => 'from-red-500 to-pink-500',
                    'deskripsi' => 'Komunikasi verbal dan nonverbal'
                ],
                [
                    'nama' => 'Sosial Emosional',
                    'icon' => 'fas fa-users',
                    'gradient' => 'from-purple-500 to-violet-500',
                    'deskripsi' => 'Interaksi sosial dan pengelolaan emosi'
                ],
                [
                    'nama' => 'Seni',
                    'icon' => 'fas fa-palette',
                    'gradient' => 'from-indigo-500 to-blue-500',
                    'deskripsi' => 'Kreativitas dan apresiasi seni'
                ]
            ],
            
            'prinsip' => [
                [
                    'nama' => 'Bermain Sambil Belajar',
                    'icon' => 'fas fa-gamepad',
                    'color' => 'bg-blue-600',
                    'deskripsi' => 'Pembelajaran melalui permainan yang menyenangkan'
                ],
                [
                    'nama' => 'Berpusat pada Anak',
                    'icon' => 'fas fa-child',
                    'color' => 'bg-green-600',
                    'deskripsi' => 'Mengikuti minat dan kebutuhan individual anak'
                ],
                [
                    'nama' => 'Lingkungan yang Stimulatif',
                    'icon' => 'fas fa-gamepad',
                    'color' => 'bg-yellow-600',
                    'deskripsi' => 'Lingkungan yang mendukung eksplorasi dan kreativitas'
                ],
                [
                    'nama' => 'Holistik & Terpadu',
                    'icon' => 'fas fa-puzzle-piece',
                    'color' => 'bg-purple-600',
                    'deskripsi' => 'Pengembangan semua aspek secara terintegrasi'
                ]
            ],
            
            'program' => [
                'kelompok-bermain' => [
                    'nama' => 'Kelompok Bermain (3-4 Tahun)',
                    'deskripsi' => 'Program pengenalan lingkungan sekolah dan dasar-dasar sosialisasi',
                    'jadwal' => [
                        ['waktu' => '07:30 - 08:00', 'kegiatan' => 'Penyambutan & Doa'],
                        ['waktu' => '08:00 - 09:00', 'kegiatan' => 'Circle Time & Morning Activity'],
                        ['waktu' => '09:00 - 09:30', 'kegiatan' => 'Snack Time'],
                        ['waktu' => '09:30 - 10:30', 'kegiatan' => 'Learning Centers'],
                        ['waktu' => '10:30 - 11:00', 'kegiatan' => 'Outdoor Play'],
                        ['waktu' => '11:00 - 11:30', 'kegiatan' => 'Story Time & Penutupan']
                    ],
                    'kompetensi' => [
                        'Pengenalan diri dan lingkungan',
                        'Dasar-dasar sosialisasi',
                        'Motorik kasar dan halus',
                        'Bahasa sederhana',
                        'Kemandirian dasar'
                    ]
                ],
                'tk-a' => [
                    'nama' => 'TK A (4-5 Tahun)',
                    'deskripsi' => 'Program persiapan membaca, menulis, dan berhitung dengan pendekatan bermain',
                    'jadwal' => [
                        ['waktu' => '07:30 - 08:00', 'kegiatan' => 'Morning Routine'],
                        ['waktu' => '08:00 - 09:00', 'kegiatan' => 'Literacy & Numeracy'],
                        ['waktu' => '09:00 - 09:30', 'kegiatan' => 'Snack & Free Play'],
                        ['waktu' => '09:30 - 10:30', 'kegiatan' => 'Theme Learning'],
                        ['waktu' => '10:30 - 11:30', 'kegiatan' => 'Art & Creativity'],
                        ['waktu' => '11:30 - 12:00', 'kegiatan' => 'Reflection & Closing']
                    ],
                    'kompetensi' => [
                        'Pengenalan huruf dan angka',
                        'Konsep dasar berhitung',
                        'Motorik halus untuk menulis',
                        'Bahasa yang lebih kompleks',
                        'Kerjasama dalam kelompok'
                    ]
                ],
                'tk-b' => [
                    'nama' => 'TK B (5-6 Tahun)',
                    'deskripsi' => 'Program persiapan masuk SD dengan penguatan akademik dan karakter',
                    'jadwal' => [
                        ['waktu' => '07:30 - 08:00', 'kegiatan' => 'Morning Assembly'],
                        ['waktu' => '08:00 - 09:30', 'kegiatan' => 'Academic Preparation'],
                        ['waktu' => '09:30 - 10:00', 'kegiatan' => 'Healthy Snack'],
                        ['waktu' => '10:00 - 11:00', 'kegiatan' => 'Project Based Learning'],
                        ['waktu' => '11:00 - 12:00', 'kegiatan' => 'Character Building'],
                        ['waktu' => '12:00 - 12:30', 'kegiatan' => 'Review & Planning']
                    ],
                    'kompetensi' => [
                        'Membaca dan menulis dasar',
                        'Operasi matematika sederhana',
                        'Problem solving',
                        'Leadership skills',
                        'Kemandirian lengkap'
                    ]
                ]
            ],
            
            'bahan_ajar' => [
                [
                    'kelompok' => 'Kelompok Bermain',
                    'usia' => 'Usia 3-4 Tahun',
                    'gradient' => 'from-blue-400 to-cyan-400',
                    'icon_color' => 'text-blue-500',
                    'badge_color' => 'bg-blue-100 text-blue-800',
                    'tema' => ['Diri Sendiri', 'Keluarga', 'Binatang', 'Alam Sekitar'],
                    'materi' => [
                        'Pengenalan warna dasar',
                        'Bentuk geometri sederhana',
                        'Angka 1-10',
                        'Huruf A-Z (pengenalan)',
                        'Kosa kata sehari-hari'
                    ],
                    'metode' => ['Bermain', 'Bernyanyi', 'Bercerita', 'Praktek Langsung']
                ],
                [
                    'kelompok' => 'TK A',
                    'usia' => 'Usia 4-5 Tahun',
                    'gradient' => 'from-green-400 to-emerald-400',
                    'icon_color' => 'text-green-500',
                    'badge_color' => 'bg-green-100 text-green-800',
                    'tema' => ['Profesi', 'Transportasi', 'Tanaman', 'Musim'],
                    'materi' => [
                        'Membaca suku kata',
                        'Menulis huruf dan angka',
                        'Penjumlahan & pengurangan 1-20',
                        'Konsep waktu',
                        'Sains sederhana'
                    ],
                    'metode' => ['Eksperimen', 'Diskusi', 'Proyek', 'Observasi']
                ],
                [
                    'kelompok' => 'TK B',
                    'usia' => 'Usia 5-6 Tahun',
                    'gradient' => 'from-purple-400 to-violet-400',
                    'icon_color' => 'text-purple-500',
                    'badge_color' => 'bg-purple-100 text-purple-800',
                    'tema' => ['Negara', 'Teknologi', 'Kesehatan', 'Lingkungan'],
                    'materi' => [
                        'Membaca kalimat sederhana',
                        'Menulis cerita pendek',
                        'Matematika operasi campuran',
                        'IPS & IPA dasar',
                        'Bahasa Inggris dasar'
                    ],
                    'metode' => ['Presentasi', 'Research', 'Debat', 'Simulasi']
                ]
            ],
            
            'media' => [
                [
                    'nama' => 'Worksheet',
                    'icon' => 'fas fa-file-alt',
                    'bg_color' => 'bg-blue-600',
                    'count_color' => 'text-blue-600',
                    'deskripsi' => 'Lembar kerja harian yang menarik',
                    'jumlah' => '300+ Variasi'
                ],
                [
                    'nama' => 'Flash Card',
                    'icon' => 'fas fa-images',
                    'bg_color' => 'bg-green-600',
                    'count_color' => 'text-green-600',
                    'deskripsi' => 'Kartu pembelajaran visual',
                    'jumlah' => '500+ Kartu'
                ],
                [
                    'nama' => 'Buku Cerita',
                    'icon' => 'fas fa-book-open',
                    'bg_color' => 'bg-yellow-600',
                    'count_color' => 'text-yellow-600',
                    'deskripsi' => 'Koleksi cerita bergambar',
                    'jumlah' => '150+ Judul'
                ],
                [
                    'nama' => 'Modul Digital',
                    'icon' => 'fas fa-laptop',
                    'bg_color' => 'bg-purple-600',
                    'count_color' => 'text-purple-600',
                    'deskripsi' => 'Bahan ajar dalam format digital',
                    'jumlah' => '50+ Modul'
                ]
            ],
            
            'penilaian' => [
                [
                    'nama' => 'Observasi Harian',
                    'border_color' => 'border-blue-500',
                    'deskripsi' => 'Pengamatan langsung terhadap perkembangan anak dalam kegiatan sehari-hari',
                    'frekuensi' => 'Setiap Hari'
                ],
                [
                    'nama' => 'Portofolio',
                    'border_color' => 'border-green-500',
                    'deskripsi' => 'Kumpulan karya anak selama satu periode pembelajaran',
                    'frekuensi' => 'Bulanan'
                ],
                [
                    'nama' => 'Checklist Perkembangan',
                    'border_color' => 'border-yellow-500',
                    'deskripsi' => 'Daftar pencapaian perkembangan berdasarkan indikator',
                    'frekuensi' => 'Triwulan'
                ],
                [
                    'nama' => 'Laporan Naratif',
                    'border_color' => 'border-purple-500',
                    'deskripsi' => 'Deskripsi naratif tentang perkembangan anak secara menyeluruh',
                    'frekuensi' => 'Semester'
                ]
            ],
            
            'laporan' => [
                [
                    'nama' => 'Laporan Harian',
                    'icon' => 'fas fa-calendar-day',
                    'color' => 'text-blue-600',
                    'deskripsi' => 'Update kegiatan dan perkembangan anak hari ini',
                    'format' => 'Digital via Parent Portal'
                ],
                [
                    'nama' => 'Laporan Bulanan',
                    'icon' => 'fas fa-calendar-alt',
                    'color' => 'text-green-600',
                    'deskripsi' => 'Ringkasan perkembangan anak selama satu bulan',
                    'format' => 'PDF & Print'
                ],
                [
                    'nama' => 'Rapor Semester',
                    'icon' => 'fas fa-file-lines',
                    'color' => 'text-yellow-600',
                    'deskripsi' => 'Evaluasi menyeluruh perkembangan 6 aspek',
                    'format' => 'Hard Copy & Digital'
                ]
            ]
        ];

        return view('akademik.bahan-ajar', [
            'title' => 'Bahan Ajar & Kurikulum',
            'kurikulum' => $kurikulum
        ]);
    }
}
    