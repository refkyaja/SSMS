@extends('layouts.guest')

@section('title', 'TK Ceria Bangsa - Pendidikan Anak Usia Dini')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="absolute inset-0">
        <img src="{{ asset('images/hero-bg.jpg') }}" 
             alt="Anak-anak bermain"
             class="w-full h-full object-cover opacity-20">
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">
            TK Ceria Bangsa
        </h1>
        <p class="text-xl mb-8 max-w-3xl mx-auto">
            Membentuk generasi cerdas, kreatif, dan berakhlak mulia
        </p>
        <a href="{{ route('ppdb.index') }}" 
           class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg">
            Daftar Sekarang
        </a>
    </div>
</section>

<!-- Sambutan Kepala Sekolah -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="md:w-1/3">
                <img src="{{ asset('images/kepala-sekolah.jpg') }}" 
                     alt="Kepala Sekolah"
                     class="rounded-lg w-full h-64 object-cover">
            </div>
            <div class="md:w-2/3">
                <h2 class="text-3xl font-bold mb-4">Sambutan Kepala Sekolah</h2>
                <p class="text-gray-700 mb-4">
                    "Selamat datang di TK Ceria Bangsa. Kami berkomitmen memberikan pendidikan terbaik 
                    untuk anak usia dini dengan pendekatan yang menyenangkan."
                </p>
                <p class="font-bold text-lg">Ibu Siti Nurhaliza, S.Pd</p>
                <p class="text-gray-600">Kepala TK Ceria Bangsa</p>
            </div>
        </div>
    </div>
</section>

<!-- Guru yang Mengajar -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-12 text-center">Guru yang Mengajar</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Guru 1 -->
            <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition duration-300">
                <div class="p-6">
                    <div class="flex flex-col items-center text-center">
                        <!-- Gambar Guru -->
                        <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-blue-100">
                            <img src="{{ asset('images/kepala-sekolah.jpg') }}"
                                 alt="Guru Andi Wijaya"
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Informasi Guru -->
                        <h3 class="font-bold text-xl mb-2">Andi Wijaya, S.Pd</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-chalkboard-teacher mr-2 text-green-600"></i>
                            Guru Kelas A (4-5 Tahun)
                        </p>
                        <p class="text-gray-600 mb-3">
                            <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                            S1 Pendidikan Guru PAUD
                        </p>
                        <p class="text-gray-700 text-sm">
                            5 tahun pengalaman mengajar anak usia dini
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Guru 2 -->
            <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition duration-300">
                <div class="p-6">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-green-100">
                            <img src="{{ asset('images/kepala-sekolah.jpg') }}"
                                 alt="Guru Maya Sari"
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <h3 class="font-bold text-xl mb-2">Maya Sari, S.Pd</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-chalkboard-teacher mr-2 text-green-600"></i>
                            Guru Kelas B (5-6 Tahun)
                        </p>
                        <p class="text-gray-600 mb-3">
                            <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                            S1 Psikologi Pendidikan
                        </p>
                        <p class="text-gray-700 text-sm">
                            Spesialis perkembangan anak usia dini
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Guru 3 -->
            <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-lg transition duration-300">
                <div class="p-6">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-purple-100">
                            <img src="{{ asset('images/kepala-sekolah.jpg') }}"
                                 alt="Guru Rina Wati"
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <h3 class="font-bold text-xl mb-2">Rina Wati, S.Pd.AUD</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-chalkboard-teacher mr-2 text-green-600"></i>
                            Guru Pendamping
                        </p>
                        <p class="text-gray-600 mb-3">
                            <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>
                            D3 Pendidikan Anak Usia Dini
                        </p>
                        <p class="text-gray-700 text-sm">
                            Penuh kesabaran dan perhatian
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kegiatan -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8 text-center">Kegiatan Sekolah</h2>
        
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition duration-300">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('images/kegiatan1.jpg') }}" 
                         alt="Field Trip"
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2">Field Trip</h3>
                    <p class="text-gray-700 mb-3">Belajar langsung di kebun binatang untuk mengenal berbagai jenis hewan.</p>
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>15 Maret 2024</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition duration-300">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('images/kegiatan2.jpg') }}" 
                         alt="Pentas Seni"
                         class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-2">Pentas Seni</h3>
                    <p class="text-gray-700 mb-3">Menampilkan bakat dan kreativitas anak-anak dalam pertunjukan seni tahunan.</p>
                    <div class="flex items-center text-gray-600 text-sm">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>20 Juni 2024</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terbaru -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <h2 class="text-3xl font-bold">Berita Terbaru</h2>
            @if(Route::has('berita.index'))
                <a href="{{ route('berita.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium flex items-center">
                    Lihat Semua Berita
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            @endif
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @if(isset($berita) && count($berita) > 0)
                @foreach($berita as $index => $item)
                <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                    <!-- Gambar Berita -->
                    <div class="relative">
                        <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                            <i class="fas fa-newspaper text-gray-400 text-5xl"></i>
                        </div>
                        <div class="absolute top-4 left-4 {{ $index == 0 ? 'bg-blue-600' : ($index == 1 ? 'bg-green-600' : 'bg-purple-600') }} text-white px-3 py-1 rounded text-sm">
                            {{ isset($item['tanggal']) ? $item['tanggal'] : 'Terbaru' }}
                        </div>
                    </div>
                    
                    <!-- Konten Berita -->
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-3">
                            {{ isset($item['judul']) ? $item['judul'] : 'Berita Sekolah' }}
                        </h3>
                        <p class="text-gray-600 mb-4">
                            {{ isset($item['deskripsi']) ? $item['deskripsi'] : 'Informasi dan pengumuman terbaru dari sekolah.' }}
                        </p>
                        
                        <!-- TOMBOL BACA SELENGKAPNYA - PERBAIKAN DISINI -->
                        <a href="{{ isset($item['link']) ? $item['link'] : route('berita.index') }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                            Baca Selengkapnya
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            @else
                <!-- Fallback jika tidak ada data berita -->
                <div class="col-span-3 text-center py-8">
                    <div class="bg-gray-50 rounded-lg p-8">
                        <i class="fas fa-newspaper text-gray-400 text-5xl mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada berita terbaru</h3>
                        <p class="text-gray-600">Berita dan pengumuman akan segera ditambahkan.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Kontak -->
<section class="py-16 bg-blue-50">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Hubungi Kami</h2>
        <div class="max-w-md mx-auto">
            <p class="mb-4 text-gray-700">
                <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>
                Jl. Pendidikan No. 123, Bandung
            </p>
            <p class="mb-8 text-gray-700">
                <i class="fas fa-phone mr-2 text-green-600"></i>
                (022) 1234567
            </p>
            <a href="https://wa.me/6281234567890" target="_blank"
               class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg">
                <i class="fab fa-whatsapp mr-2"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* Custom scrollbar untuk guru */
#guru-scroll {
    scrollbar-width: thin;
    scrollbar-color: #4f46e5 #e5e7eb;
}

#guru-scroll::-webkit-scrollbar {
    height: 8px;
}

#guru-scroll::-webkit-scrollbar-track {
    background: #e5e7eb;
    border-radius: 4px;
}

#guru-scroll::-webkit-scrollbar-thumb {
    background: #4f46e5;
    border-radius: 4px;
}

#guru-scroll::-webkit-scrollbar-thumb:hover {
    background: #4338ca;
}

/* Responsive design */
@media (max-width: 768px) {
    .guru-card {
        width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
// JavaScript untuk scroll horizontal guru
document.addEventListener('DOMContentLoaded', function() {
    const guruScroll = document.getElementById('guru-scroll');
    if (guruScroll) {
        let isDown = false;
        let startX;
        let scrollLeft;
        
        guruScroll.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - guruScroll.offsetLeft;
            scrollLeft = guruScroll.scrollLeft;
        });
        
        guruScroll.addEventListener('mouseleave', () => {
            isDown = false;
        });
        
        guruScroll.addEventListener('mouseup', () => {
            isDown = false;
        });
        
        guruScroll.addEventListener('mousemove', (e) => {
            if(!isDown) return;
            e.preventDefault();
            const x = e.pageX - guruScroll.offsetLeft;
            const walk = (x - startX) * 2;
            guruScroll.scrollLeft = scrollLeft - walk;
        });
    }
});
</script>
@endpush    