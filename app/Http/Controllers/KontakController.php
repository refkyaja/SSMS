<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KontakSekolahController extends Controller
{
    public function index()
    {
        return view('layanan.kontak-sekolah', [
            'title' => 'Kontak Sekolah',
            'kontak_info' => $this->getKontakInfo()
        ]);
    }

    public function kirimPesan(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'telepon' => 'required|string|max:20',
            'subjek' => 'required|string|max:200',
            'kategori' => 'required|in:informasi,ppdb,kerjasama,keluhan,lainnya',
            'pesan' => 'required|string|max:2000'
        ]);

        try {
            // Simpan data ke session untuk preview
            $kodePesan = 'PSN-' . date('YmdHis') . '-' . rand(1000, 9999);
            
            session()->flash('pesan_data', array_merge($validated, [
                'kode_pesan' => $kodePesan,
                'tanggal' => now()->format('d/m/Y H:i'),
                'nomor_referensi' => 'REF-' . strtoupper(uniqid())
            ]));

            return redirect()->route('layanan.kontak-sekolah.success')
                ->with('success', 'Pesan Anda telah berhasil dikirim!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function success()
    {
        if (!session('success')) {
            return redirect()->route('layanan.kontak-sekolah');
        }

        $pesanData = session('pesan_data');

        return view('layanan.kontak-success', [
            'title' => 'Pesan Terkirim',
            'pesan_data' => $pesanData,
            'kontak_info' => $this->getKontakInfo()
        ]);
    }

    public function panduanKunjungan()
    {
        return view('layanan.panduan-kunjungan', [
            'title' => 'Panduan Kunjungan ke Sekolah'
        ]);
    }

    private function getKontakInfo()
    {
        return [
            'alamat' => 'Jl. Pendidikan No. 123, Kelurahan Sukajadi, Kecamatan Bandung Wetan, Kota Bandung, Jawa Barat 40123',
            'telepon' => [
                'utama' => '(022) 1234-5678',
                'whatsapp' => '6281234567890',
                'darurat' => '081234567890'
            ],
            'email' => [
                'utama' => 'info@tkceriabangsa.sch.id',
                'ppdb' => 'ppdb@tkceriabangsa.sch.id',
                'admin' => 'admin@tkceriabangsa.sch.id'
            ],
            'jam_operasional' => [
                ['hari' => 'Senin - Jumat', 'jam' => '07:00 - 16:00 WIB'],
                ['hari' => 'Sabtu', 'jam' => '08:00 - 12:00 WIB'],
                ['hari' => 'Minggu & Libur Nasional', 'jam' => 'Libur']
            ],
            'staff_kontak' => [
                [
                    'nama' => 'Ibu Siti Nurhaliza',
                    'jabatan' => 'Kepala Sekolah',
                    'telepon' => '081234567891',
                    'email' => 'kepalasekolah@tkceriabangsa.sch.id'
                ],
                [
                    'nama' => 'Bapak Ahmad Rizki',
                    'jabatan' => 'Koordinator Administrasi',
                    'telepon' => '082345678901',
                    'email' => 'administrasi@tkceriabangsa.sch.id'
                ],
                [
                    'nama' => 'Ibu Maya Sari',
                    'jabatan' => 'Koordinator PPDB',
                    'telepon' => '083456789012',
                    'email' => 'ppdb@tkceriabangsa.sch.id'
                ]
            ],
            'sosial_media' => [
                ['platform' => 'Facebook', 'url' => '#', 'icon' => 'fab fa-facebook'],
                ['platform' => 'Instagram', 'url' => '#', 'icon' => 'fab fa-instagram'],
                ['platform' => 'YouTube', 'url' => '#', 'icon' => 'fab fa-youtube']
            ]
        ];
    }
}