@extends('layouts.guest')

@section('title', 'Bahan Ajar & Kurikulum TK')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Bahan Ajar & Kurikulum</h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                Kurikulum terpadu dan bahan ajar komprehensif untuk perkembangan optimal anak usia dini
            </p>
            <div class="w-24 h-1 bg-yellow-400 mx-auto"></div>
        </div>
    </div>

    <!-- Kurikulum Overview -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Kurikulum TK Ceria Bangsa</h2>
                <p class="text-gray-600 max-w-3xl mx-auto">
                    Menggunakan Kurikulum Merdeka Belajar yang disesuaikan dengan kebutuhan anak usia dini, 
                    berfokus pada pengembangan 6 aspek perkembangan anak
                </p>
            </div>

            <!-- Aspek Perkembangan -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-12">
                @foreach($kurikulum['aspek_perkembangan'] as $aspek)
                <div class="bg-gradient-to-br {{ $aspek['gradient'] }} text-white rounded-xl p-6 text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="{{ $aspek['icon'] }} text-xl"></i>
                    </div>
                    <h3 class="font-bold mb-2">{{ $aspek['nama'] }}</h3>
                    <p class="text-sm opacity-90">{{ $aspek['deskripsi'] }}</p>
                </div>
                @endforeach
            </div>

            <!-- Prinsip Pembelajaran -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Prinsip Pembelajaran</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($kurikulum['prinsip'] as $prinsip)
                    <div class="bg-gray-50 rounded-xl p-6 text-center hover:shadow-md transition">
                        <div class="w-12 h-12 {{ $prinsip['color'] }} rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="{{ $prinsip['icon'] }} text-white text-xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">{{ $prinsip['nama'] }}</h4>
                        <p class="text-gray-700 text-sm">{{ $prinsip['deskripsi'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Struktur Program -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-sitemap text-blue-600 mr-3"></i>
                Struktur Program Pembelajaran
            </h2>
            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Tabs -->
                <div class="border-b">
                    <nav class="flex overflow-x-auto">
                        @foreach($kurikulum['program'] as $key => $program)
                        <button onclick="changeTab('{{ $key }}')" 
                                id="tab-{{ $key }}"
                                class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            {{ $program['nama'] }}
                        </button>
                        @endforeach
                    </nav>
                </div>
                
                <!-- Tab Content -->
                <div class="p-6">
                    @foreach($kurikulum['program'] as $key => $program)
                    <div id="content-{{ $key }}" class="tab-content hidden">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $program['nama'] }}</h3>
                            <p class="text-gray-700">{{ $program['deskripsi'] }}</p>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Jadwal -->
                            <div class="bg-blue-50 rounded-xl p-6">
                                <h4 class="font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-clock text-blue-600 mr-2"></i>
                                    Jadwal Kegiatan
                                </h4>
                                <div class="space-y-3">
                                    @foreach($program['jadwal'] as $jadwal)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-700">{{ $jadwal['waktu'] }}</span>
                                        <span class="font-medium text-gray-900">{{ $jadwal['kegiatan'] }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Kompetensi -->
                            <div class="bg-green-50 rounded-xl p-6">
                                <h4 class="font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-bullseye text-green-600 mr-2"></i>
                                    Kompetensi yang Dikembangkan
                                </h4>
                                <div class="space-y-2">
                                    @foreach($program['kompetensi'] as $kompetensi)
                                    <div class="flex items-start">
                                        <i class="fas fa-check-circle text-green-500 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-700">{{ $kompetensi }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bahan Ajar per Kelompok -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-book-open text-purple-600 mr-3"></i>
                Bahan Ajar per Kelompok Usia
            </h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($kurikulum['bahan_ajar'] as $bahan)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <!-- Header -->
                    <div class="bg-gradient-to-r {{ $bahan['gradient'] }} text-white p-6">
                        <h3 class="text-xl font-bold">{{ $bahan['kelompok'] }}</h3>
                        <p class="text-sm opacity-90">{{ $bahan['usia'] }}</p>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Tema Pembelajaran -->
                        <div class="mb-6">
                            <h4 class="font-bold text-gray-900 mb-3">Tema Pembelajaran:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($bahan['tema'] as $tema)
                                <span class="bg-gray-100 text-gray-800 text-xs px-3 py-1 rounded-full">
                                    {{ $tema }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Materi Utama -->
                        <div class="mb-6">
                            <h4 class="font-bold text-gray-900 mb-3">Materi Utama:</h4>
                            <div class="space-y-2">
                                @foreach($bahan['materi'] as $materi)
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-bookmark {{ $bahan['icon_color'] }} mr-2"></i>
                                    <span class="text-gray-700">{{ $materi }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Metode Pembelajaran -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-3">Metode:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($bahan['metode'] as $metode)
                                <span class="{{ $bahan['badge_color'] }} text-xs px-3 py-1 rounded-full">
                                    {{ $metode }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Media Pembelajaran -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-photo-video text-yellow-600 mr-3"></i>
                Media Pembelajaran yang Digunakan
            </h2>
            
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($kurikulum['media'] as $media)
                    <div class="text-center p-6 border rounded-xl hover:shadow-md transition duration-300">
                        <div class="w-16 h-16 {{ $media['bg_color'] }} rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="{{ $media['icon'] }} text-white text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ $media['nama'] }}</h3>
                        <p class="text-gray-700 text-sm">{{ $media['deskripsi'] }}</p>
                        <div class="mt-3">
                            <span class="text-xs font-medium {{ $media['count_color'] }}">
                                {{ $media['jumlah'] }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sistem Penilaian -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-chart-line text-green-600 mr-3"></i>
                Sistem Penilaian & Evaluasi
            </h2>
            
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Jenis Penilaian -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Jenis Penilaian</h3>
                        <div class="space-y-6">
                            @foreach($kurikulum['penilaian'] as $jenis)
                            <div class="border-l-4 {{ $jenis['border_color'] }} pl-4">
                                <h4 class="font-bold text-gray-900 mb-2">{{ $jenis['nama'] }}</h4>
                                <p class="text-gray-700 text-sm mb-2">{{ $jenis['deskripsi'] }}</p>
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $jenis['frekuensi'] }}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Laporan Perkembangan -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Laporan Perkembangan</h3>
                        <div class="space-y-4">
                            @foreach($kurikulum['laporan'] as $laporan)
                            <div class="flex items-start p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                                <div class="bg-white p-2 rounded-lg mr-4">
                                    <i class="{{ $laporan['icon'] }} {{ $laporan['color'] }}"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $laporan['nama'] }}</h4>
                                    <p class="text-gray-700 text-sm">{{ $laporan['deskripsi'] }}</p>
                                    <div class="flex items-center mt-2 text-sm text-gray-600">
                                        <i class="fas fa-file-pdf mr-1"></i>
                                        <span>Format: {{ $laporan['format'] }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery Bahan Ajar -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Contoh Bahan Ajar</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Worksheet -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="w-full h-40 bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center">
                        <i class="fas fa-file-alt text-blue-400 text-5xl"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Worksheet Harian</p>
                    </div>
                </div>

                <!-- Flash Card -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="w-full h-40 bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center">
                        <i class="fas fa-images text-green-400 text-5xl"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Flash Card</p>
                    </div>
                </div>

                <!-- Buku Cerita -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="w-full h-40 bg-gradient-to-br from-yellow-100 to-yellow-200 flex items-center justify-center">
                        <i class="fas fa-book-open text-yellow-400 text-5xl"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Buku Cerita Bergambar</p>
                    </div>
                </div>

                <!-- Modul Pembelajaran -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <div class="w-full h-40 bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center">
                        <i class="fas fa-book text-purple-400 text-5xl"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Modul Pembelajaran</p>
                    </div>
                </div>
            </div>
            
            <!-- Caption -->
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-info-circle mr-1"></i>
                    Bahan ajar kami dirancang khusus untuk merangsang minat belajar dan sesuai dengan tahap perkembangan anak
                </p>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-8 text-white text-center">
            <h3 class="text-2xl font-bold mb-4">Ingin Tahu Lebih Detail?</h3>
            <p class="mb-6 max-w-2xl mx-auto">
                Dapatkan informasi lengkap tentang kurikulum dan dapatkan preview bahan ajar kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('layanan.kontak') }}" 
                   class="bg-white text-indigo-600 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-file-alt mr-2"></i> Request Kurikulum
                </a>
                <a href="{{ route('ppdb.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-graduation-cap mr-2"></i> Daftar Sekarang
                </a>
                <a href="{{ route('sarana.pembelajaran') }}" 
                   class="bg-transparent border-2 border-white hover:bg-white/10 font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-tools mr-2"></i> Lihat Sarana
                </a>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Tabs -->
<script>
// Inisialisasi tab pertama
document.addEventListener('DOMContentLoaded', function() {
    const firstKey = Object.keys(@json($kurikulum['program']))[0];
    changeTab(firstKey);
});

// Fungsi untuk mengganti tab
function changeTab(tabKey) {
    // Sembunyikan semua konten tab
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Hapus active state dari semua tab
    document.querySelectorAll('[id^="tab-"]').forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Tampilkan konten tab yang dipilih
    const contentElement = document.getElementById('content-' + tabKey);
    if (contentElement) {
        contentElement.classList.remove('hidden');
    }
    
    // Tambahkan active state ke tab yang dipilih
    const tabElement = document.getElementById('tab-' + tabKey);
    if (tabElement) {
        tabElement.classList.remove('border-transparent', 'text-gray-500');
        tabElement.classList.add('border-blue-500', 'text-blue-600');
    }
}
</script>
@endsection