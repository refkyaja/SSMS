@extends('layouts.guest')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16 relative overflow-hidden" data-aos="fade-in">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="container mx-auto px-4 text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-pulse">{{ $title }}</h1>
        <div class="w-24 h-1.5 bg-yellow-400 mx-auto rounded-full transition-all duration-500 hover:w-32"></div>
    </div>
</section>

<!-- Breadcrumb Navigation -->
<nav aria-label="Breadcrumb" class="bg-gray-100 py-4" data-aos="fade-down">
    <div class="container mx-auto px-4">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a></li>
            <li><i class="fas fa-chevron-right"></i></li>
            <li class="text-gray-900 font-semibold">Sejarah</li>
        </ol>
    </div>
</nav>

<!-- Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Awal Pendirian -->
        <div class="mb-12" data-aos="fade-up">
            <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-100 p-3 rounded-lg mr-4 transition-transform duration-300 hover:scale-110">
                        <i class="fas fa-landmark text-blue-600 text-2xl" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900">Awal Mula Pendirian</h2>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <p class="text-gray-700 text-lg mb-6 leading-relaxed">
                            TK Ceria Bangsa didirikan pada tahun <span class="font-bold text-blue-600">{{ $sejarah_pendirian['tahun'] }}</span> 
                            oleh <span class="font-semibold">{{ $sejarah_pendirian['pendiri'] }}</span> 
                            dengan lokasi awal di <span class="font-semibold">{{ $sejarah_pendirian['lokasi_awal'] }}</span>.
                        </p>
                        
                        <div class="bg-blue-50 rounded-lg p-6 border-l-4 border-blue-600">
                            <h3 class="font-bold text-gray-900 mb-4">Kondisi Awal:</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center hover:bg-blue-100 p-2 rounded transition">
                                    <i class="fas fa-check-circle text-green-500 mr-3" aria-hidden="true"></i>
                                    <span><span class="font-semibold">{{ $sejarah_pendirian['jumlah_siswa_awal'] }} siswa</span> pertama</span>
                                </li>
                                <li class="flex items-center hover:bg-blue-100 p-2 rounded transition">
                                    <i class="fas fa-check-circle text-green-500 mr-3" aria-hidden="true"></i>
                                    <span><span class="font-semibold">{{ $sejarah_pendirian['jumlah_guru_awal'] }} guru</span> pengajar</span>
                                </li>
                                <li class="flex items-center hover:bg-blue-100 p-2 rounded transition">
                                    <i class="fas fa-check-circle text-green-500 mr-3" aria-hidden="true"></i>
                                    <span><span class="font-semibold">3 ruang kelas</span> pembelajaran</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div>
                        <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl p-6 h-full flex items-center justify-center hover:scale-105 transition-transform duration-300" data-aos="zoom-in">
                            <div class="text-center">
                                <div class="text-6xl font-bold text-blue-600 mb-4 animate-bounce">{{ $sejarah_pendirian['tahun'] }}</div>
                                <p class="text-gray-700 font-semibold">Tahun Berdiri</p>
                                <p class="text-gray-600 mt-2">Awal Perjalanan TK Ceria Bangsa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kepala Sekolah Masa ke Masa -->
        <div class="mb-12" data-aos="fade-up">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Kepala Sekolah dari Masa ke Masa</h2>
                <p class="text-gray-600">Para pemimpin yang telah membimbing TK Ceria Bangsa</p>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 transition-all duration-500 hover:w-32"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($kepala_sekolah_masa_ke_masa as $kepala)
                <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl hover:scale-105 transition-all duration-300 border border-gray-100 group" data-aos="flip-left">
                    <!-- Foto dengan Loading Spinner -->
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center mx-auto mb-4 relative">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                        </div>
                        <i class="fas fa-user-tie text-blue-500 text-2xl opacity-0 group-hover:opacity-100 transition-opacity" aria-hidden="true"></i>
                    </div>
                    
                    <!-- Periode -->
                    <div class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold mb-3 inline-block hover:bg-blue-700 transition">
                        {{ $kepala['periode'] }}
                    </div>
                    
                    <!-- Nama -->
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $kepala['nama'] }}</h3>
                    
                    <!-- Pendidikan dengan Tooltip -->
                    <p class="text-sm text-gray-600 mb-4" title="Pendidikan: {{ $kepala['pendidikan'] }}">
                        {{ $kepala['pendidikan'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Navigation -->
        <div class="mt-12 pt-8 border-t border-gray-200" data-aos="fade-up">
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 hover:shadow-md transition-all duration-300 ripple">
                    <i class="fas fa-home mr-2" aria-hidden="true"></i> Kembali ke Beranda
                </a>
                
                <a href="{{ route('profil.sambutan') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 hover:shadow-md transition-all duration-300 ripple">
                    <i class="fas fa-user-tie mr-2" aria-hidden="true"></i> Sambutan Kepala Sekolah
                </a>
                
                <a href="{{ route('profil.visimisi') }}" 
                   class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 hover:shadow-md transition-all duration-300 ripple">
                    <i class="fas fa-bullseye mr-2" aria-hidden="true"></i> Visi & Misi
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-8" data-aos="fade-in">
    <div class="container mx-auto px-4 text-center">
        <p class="text-gray-400">&copy; 2023 TK Ceria Bangsa. Semua Hak Dilindungi.</p>
        <div class="mt-4 flex justify-center space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</footer>

<!-- CSS Tambahan untuk Ripple Effect -->
<style>
    .ripple {
        position: relative;
        overflow: hidden;
    }
    .ripple::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        transition: width 0.6s, height 0.6s;
        transform: translate(-50%, -50%);
    }
    .ripple:hover::before {
        width: 300px;
        height: 300px;
    }
</style>

<!-- JavaScript Satu Blok (Inisialisasi AOS dan Efek Kustom) -->
<script>
    // Inisialisasi AOS untuk animasi scroll
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true
        });
    }

    // Efek Ripple untuk tombol (jika diperlukan, tapi sudah ditangani via CSS)
    // Tambahan: Smooth scroll untuk anchor links jika ada
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Opsional: Auto-hide loading spinner setelah halaman load
    window.addEventListener('load', function() {
        const spinners = document.querySelectorAll('.animate-spin');
        spinners.forEach(spinner => {
            setTimeout(() => {
                spinner.style.display = 'none';
            }, 1000); // Sembunyikan setelah 1 detik
        });
    });
</script>
@endsection