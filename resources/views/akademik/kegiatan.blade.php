@extends('layouts.guest')

@section('title', 'Kegiatan Sekolah TK')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Kegiatan Sekolah TK</h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                Dokumentasi kegiatan harian siswa dalam belajar, bermain, dan bertumbuh bersama
            </p>
            <div class="w-24 h-1 bg-yellow-400 mx-auto"></div>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="bg-white shadow-sm sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex flex-wrap gap-2 justify-center">
                @php
                    $categories = ['Semua', 'Belajar', 'Bermain', 'Makan', 'Outdoor', 'Seni', 'Keagamaan'];
                    $kegiatan = [
                        ['kategori' => 'Belajar', 'judul' => 'Belajar Membaca Alfabet', 'deskripsi' => 'Siswa TK belajar mengenal huruf alfabet', 'tanggal' => '2024-03-15'],
                        ['kategori' => 'Makan', 'judul' => 'Makan Bersama di Sekolah', 'deskripsi' => 'Kegiatan makan bersama untuk melatih kemandirian', 'tanggal' => '2024-03-10'],
                        ['kategori' => 'Bermain', 'judul' => 'Bermain di Playground', 'deskripsi' => 'Bermain di playground untuk melatih motorik kasar', 'tanggal' => '2024-03-08'],
                        ['kategori' => 'Seni', 'judul' => 'Melukis dan Mewarnai', 'deskripsi' => 'Kegiatan seni untuk mengembangkan kreativitas', 'tanggal' => '2024-03-05'],
                        ['kategori' => 'Outdoor', 'judul' => 'Berenang di Kolam Renang', 'deskripsi' => 'Kegiatan berenang untuk melatih keberanian', 'tanggal' => '2024-03-01'],
                        ['kategori' => 'Belajar', 'judul' => 'Story Telling', 'deskripsi' => 'Mengembangkan kemampuan bahasa dan imajinasi', 'tanggal' => '2024-02-25'],
                        ['kategori' => 'Keagamaan', 'judul' => 'Upacara Bendera', 'deskripsi' => 'Menumbuhkan rasa cinta tanah air', 'tanggal' => '2024-02-20']
                    ];
                @endphp
                
                @foreach($categories as $category)
                <button 
                    onclick="filterKegiatan('{{ $category }}')" 
                    class="category-btn px-4 py-2 rounded-full border transition duration-200 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-300 {{ $category === 'Semua' ? 'bg-blue-100 text-blue-600 border-blue-300' : 'bg-white text-gray-700 border-gray-300' }}">
                    {{ $category }}
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Daftar Kegiatan -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-blue-50 p-6 rounded-xl text-center shadow">
                <div class="text-3xl font-bold text-blue-600 mb-2">5+</div>
                <div class="text-gray-700">Kegiatan Belajar per Hari</div>
            </div>
            <div class="bg-green-50 p-6 rounded-xl text-center shadow">
                <div class="text-3xl font-bold text-green-600 mb-2">2</div>
                <div class="text-gray-700">Waktu Istirahat & Bermain</div>
            </div>
            <div class="bg-yellow-50 p-6 rounded-xl text-center shadow">
                <div class="text-3xl font-bold text-yellow-600 mb-2">3</div>
                <div class="text-gray-700">Kegiatan Outdoor per Minggu</div>
            </div>
            <div class="bg-purple-50 p-6 rounded-xl text-center shadow">
                <div class="text-3xl font-bold text-purple-600 mb-2">12</div>
                <div class="text-gray-700">Jenis Ekstrakurikuler</div>
            </div>
        </div>

        <!-- Grid Kegiatan -->
        <div id="kegiatan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($kegiatan as $item)
            <div class="kegiatan-item bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1" 
                 data-category="{{ $item['kategori'] }}">
                <!-- Gambar Kegiatan -->
                <div class="relative h-56 overflow-hidden">
                    <div class="bg-gray-200 w-full h-full flex items-center justify-center">
                        <i class="fas fa-images text-gray-400 text-4xl"></i>
                    </div>
                    
                    <!-- Badge Kategori -->
                    <div class="absolute top-4 left-4">
                        <span class="bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $item['kategori'] }}
                        </span>
                    </div>
                    
                    <!-- Overlay Tanggal -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-4">
                        <div class="text-white flex items-center">
                            <i class="far fa-calendar-alt mr-2"></i>
                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>
                
                <!-- Konten Kegiatan -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 hover:text-blue-600 transition-colors">
                        {{ $item['judul'] }}
                    </h3>
                    
                    <p class="text-gray-600 mb-4">
                        {{ $item['deskripsi'] }}
                    </p>
                    
                    <!-- Tombol Detail -->
                    <a href="#" 
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                        Lihat Detail
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Jadwal Harian -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Jadwal Harian TK</h2>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="divide-y">
                    @php
                        $jadwal_harian = [
                            ['waktu' => '07:00 - 07:30', 'kegiatan' => 'Pembiasaan Pagi (Doa, Salam, Absensi)', 'icon' => 'fas fa-sun'],
                            ['waktu' => '07:30 - 08:30', 'kegiatan' => 'Belajar Inti (Calistung, Bahasa, Konsep Dasar)', 'icon' => 'fas fa-book'],
                            ['waktu' => '08:30 - 09:00', 'kegiatan' => 'Makan Pagi Bersama', 'icon' => 'fas fa-utensils'],
                            ['waktu' => '09:00 - 10:00', 'kegiatan' => 'Kegiatan Sentra (Bermain Konstruktif)', 'icon' => 'fas fa-puzzle-piece'],
                            ['waktu' => '10:00 - 10:30', 'kegiatan' => 'Istirahat & Bermain Bebas', 'icon' => 'fas fa-gamepad'],
                            ['waktu' => '10:30 - 11:30', 'kegiatan' => 'Pengembangan Seni & Kreativitas', 'icon' => 'fas fa-paint-brush'],
                            ['waktu' => '11:30 - 12:00', 'kegiatan' => 'Penutupan & Persiapan Pulang', 'icon' => 'fas fa-home']
                        ];
                    @endphp
                    
                    @foreach($jadwal_harian as $jadwal)
                    <div class="p-6 flex items-start hover:bg-blue-50 transition-colors">
                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                            <i class="{{ $jadwal['icon'] }} text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="font-bold text-gray-900">{{ $jadwal['waktu'] }}</div>
                            <div class="text-gray-700">{{ $jadwal['kegiatan'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterKegiatan(category) {
    const items = document.querySelectorAll('.kegiatan-item');
    const buttons = document.querySelectorAll('.category-btn');
    
    // Update active button
    buttons.forEach(btn => {
        if (btn.textContent.trim() === category) {
            btn.classList.add('bg-blue-100', 'text-blue-600', 'border-blue-300');
            btn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
        } else {
            btn.classList.remove('bg-blue-100', 'text-blue-600', 'border-blue-300');
            btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
        }
    });
    
    // Filter items
    items.forEach(item => {
        if (category === 'Semua' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endsection