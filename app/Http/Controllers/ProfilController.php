<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;

    class ProfilController extends Controller
    {
        public function sejarah()

        {
            return view('profil.sejarah', [
                'title' => 'Sejarah Singkat TK Ceria Bangsa',
                'sejarah_pendirian' => [
                    'tahun' => 2010,
                    'pendiri' => 'Ibu Siti Nurhaliza, S.Pd',
                    'lokasi_awal' => 'Jl. Melati No. 10, Bandung',
                    'jumlah_siswa_awal' => 25,
                    'jumlah_guru_awal' => 3
                ],
                'kepala_sekolah_masa_ke_masa' => [
                    [
                        'periode' => '2010 - 2015',
                        'nama' => 'Ibu Siti Nurhaliza, S.Pd',
                        'pendidikan' => 'S1 Pendidikan Anak Usia Dini - Universitas Pendidikan Indonesia',
                        'foto' => asset('images/kepala-sekolah/kepala-2010.jpg')
                    ],
                    [
                        'periode' => '2015 - 2018',
                        'nama' => 'Ibu Maya Sari, M.Pd',
                        'pendidikan' => 'S2 Manajemen Pendidikan - Universitas Padjadjaran',
                        'foto' => asset('images/kepala-sekolah/kepala-2015.jpg')
                    ],
                    [
                        'periode' => '2018 - 2021',
                        'nama' => 'Ibu Rina Wati, S.Pd, M.Si',
                        'pendidikan' => 'S2 Psikologi Perkembangan Anak - Universitas Indonesia',
                        'foto' => asset('images/kepala-sekolah/kepala-2018.jpg')
                    ],
                    [
                        'periode' => '2021 - Sekarang',
                        'nama' => 'Ibu Dr. Siti Nurhaliza, M.Pd',
                        'pendidikan' => 'S3 Pendidikan Anak Usia Dini - Universitas Negeri Jakarta',
                        'foto' => asset('images/kepala-sekolah/kepala-2021.jpg')
                    ]
                ],
                'timeline_perkembangan' => [
                    [
                        'tahun' => 2010,
                        'peristiwa' => 'Pendirian TK Ceria Bangsa',
                        'detail' => 'Dibuka dengan 3 ruang kelas, 25 siswa, dan 3 guru'
                    ],
                    [
                        'tahun' => 2012,
                        'peristiwa' => 'Akreditasi Pertama',
                        'detail' => 'Mendapatkan akreditasi B dari Dinas Pendidikan Kota Bandung'
                    ],
                    [
                        'tahun' => 2015,
                        'peristiwa' => 'Kepemimpinan Periode Kedua',
                        'detail' => 'Ibu Maya Sari, M.Pd menjadi kepala sekolah'
                    ],
                    [
                        'tahun' => 2016,
                        'peristiwa' => 'Renovasi Gedung',
                        'detail' => 'Pembangunan gedung baru 2 lantai dengan playground'
                    ],
                    [
                        'tahun' => 2018,
                        'peristiwa' => 'Kepemimpinan Periode Ketiga',
                        'detail' => 'Ibu Rina Wati, S.Pd, M.Si menjadi kepala sekolah'
                    ],
                    [
                        'tahun' => 2020,
                        'peristiwa' => 'Adaptasi Digital',
                        'detail' => 'Mengimplementasikan pembelajaran hybrid selama pandemi'
                    ],
                    [
                        'tahun' => 2021,
                        'peristiwa' => 'Kepemimpinan Kembali ke Pendiri',
                        'detail' => 'Ibu Dr. Siti Nurhaliza, M.Pd kembali memimpin dengan gelar doktor'
                    ],
                    [
                        'tahun' => 2024,
                        'peristiwa' => 'Masa Kini',
                        'detail' => '150+ siswa aktif, 15 guru profesional, fasilitas lengkap'
                    ]
                ]
            ]);
        }
    public function sambutan()
    {
        return view('profil.sambutan', [
            'title' => 'Sambutan Kepala Sekolah TK Ceria Bangsa',
            'kepala_sekolah' => [
                'nama' => 'Ibu Dr. Siti Nurhaliza, M.Pd',
                'jabatan' => 'Kepala TK Ceria Bangsa',
                'foto' => asset('images/kepala-sekolah.jpg'),
                'pendidikan' => [
                    'S3 Pendidikan Anak Usia Dini - Universitas Negeri Jakarta',
                    'S2 Manajemen Pendidikan - Universitas Padjadjaran', 
                    'S1 Pendidikan Anak Usia Dini - Universitas Pendidikan Indonesia'
                ],
                'pengalaman' => [
                    '15+ Tahun Pengalaman Mengajar Anak Usia Dini',
                    'Pendiri dan Kepala TK Ceria Bangsa (2010-Sekarang)',
                    'Ketua Asosiasi Guru TK Kota Bandung (2018-2022)',
                    'Pembicara Seminar Pendidikan Anak Usia Dini Nasional'
                ],
                'prestasi' => [
                    'Penghargaan Guru Berprestasi Tingkat Kota 2019',
                    'Penulis Buku "Pendidikan Karakter untuk Anak Usia Dini"',
                    'Pengembang Kurikulum PAUD Berbasis Karakter'
                ],
                'sambutan' => [
                    'Assalamualaikum Warahmatullahi Wabarakatuh',
                    'Selamat datang di website resmi TK Ceria Bangsa. Sebagai Kepala Sekolah, saya dengan bangga mempersembahkan lembaga pendidikan yang telah berkomitmen memberikan pendidikan terbaik untuk anak-anak usia dini sejak tahun 2010.',
                    'Di TK Ceria Bangsa, kami percaya bahwa setiap anak memiliki potensi unik yang perlu dikembangkan secara optimal. Kami tidak hanya fokus pada aspek akademik, tetapi juga pada pembentukan karakter, kreativitas, dan kemandirian anak.',
                    'Kami mengimplementasikan pendekatan belajar sambil bermain yang menyenangkan, dengan kurikulum yang disesuaikan dengan perkembangan anak. Setiap kegiatan dirancang untuk menstimulasi perkembangan kognitif, afektif, dan psikomotorik anak.',
                    'Saya mengucapkan terima kasih kepada seluruh orang tua yang telah mempercayakan pendidikan putra-putrinya kepada kami. Mari bersama-sama kita wujudkan generasi penerus bangsa yang cerdas, kreatif, dan berakhlak mulia.',
                    'Wassalamualaikum Warahmatullahi Wabarakatuh'
                ],
                'visi_pribadi' => 'Mewujudkan TK sebagai rumah kedua bagi anak-anak, tempat mereka merasa nyaman belajar, bermain, dan tumbuh kembang dengan optimal.',
                'kontak' => [
                    'email' => 'kepalasekolah@tkceriabangsa.sch.id',
                    'telepon' => '(022) 1234-5678',
                    'jam_konsultasi' => 'Senin - Kamis, 10:00 - 12:00 WIB'
                ]
            ]
        ]);
    }

 public function visimisi()
{
    return view('profil.visimisi', [
        'title' => 'Visi & Misi TK Ceria Bangsa',
        'visi' => 'Menjadi lembaga pendidikan anak usia dini terdepan yang menghasilkan generasi cerdas, kreatif, berakhlak mulia, berwawasan global, dan mampu beradaptasi dengan perkembangan zaman.',
        'misi' => [
            'Menyelenggarakan pendidikan anak usia dini yang berkualitas dengan metode pembelajaran yang menyenangkan dan sesuai perkembangan anak',
            'Mengembangkan potensi anak secara optimal baik secara intelektual, emosional, sosial, dan fisik melalui berbagai kegiatan yang kreatif',
            'Membentuk karakter anak yang berakhlak mulia, mandiri, dan bertanggung jawab melalui pembiasaan dan keteladanan',
            'Melibatkan orang tua dan masyarakat dalam proses pendidikan untuk menciptakan lingkungan belajar yang sinergis',
            'Meningkatkan kompetensi guru dan staf melalui pelatihan berkelanjutan untuk memberikan pelayanan pendidikan terbaik',
            'Menyediakan sarana dan prasarana pendidikan yang aman, nyaman, dan kondusif untuk mendukung proses pembelajaran'
        ]
    ]);
}

        public function program()
    {
        return view('profil.program', [
            'title' => 'Program Sekolah TK Ceria Bangsa',
            'programs' => [
                'Kelompok Bermain (Play Group) untuk usia 3-4 tahun',
                'TK A untuk usia 4-5 tahun dengan fokus pengembangan dasar',
                'TK B untuk usia 5-6 tahun sebagai persiapan masuk SD',
                'Program Full Day untuk orang tua bekerja',
                'Ekstrakurikuler: Seni Musik, Menggambar, Tari Tradisional, Story Telling',
                'Program Khusus: Parenting Class, Outdoor Learning, Character Building'
            ]
        ]);
    }

public function lokasi()
{
    return view('profil.lokasi', [
        'title' => 'Lokasi TK Ceria Bangsa',
        'alamat' => 'Jl. Pendidikan No. 123, Kelurahan Sukajadi, Kecamatan Bandung Wetan, Kota Bandung, Jawa Barat 40123',
        'maps_url' => 'https://goo.gl/maps/example123'
    ]);

}
}