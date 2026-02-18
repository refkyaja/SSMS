@extends('layouts.guest')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $title }}</h1>
        <p class="text-xl opacity-90">Pedoman dan Arah Pendidikan TK Ceria Bangsa</p>
        <div class="w-24 h-1.5 bg-yellow-400 mx-auto mt-6 rounded-full"></div>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Visi -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full mb-4">
                    <i class="fas fa-eye text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Visi Sekolah</h2>
                <p class="text-gray-600 mt-2">Arah dan tujuan jangka panjang TK Ceria Bangsa</p>
            </div>
            
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8 border-l-4 border-blue-600">
                <div class="flex items-start">
                    <i class="fas fa-quote-left text-blue-500 text-3xl mr-4 mt-1"></i>
                    <div>
                        <p class="text-xl md:text-2xl text-gray-800 leading-relaxed">
                            {{ $visi }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Misi -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full mb-4">
                    <i class="fas fa-bullseye text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Misi Sekolah</h2>
                <p class="text-gray-600 mt-2">Langkah-langkah strategis untuk mencapai visi</p>
            </div>
            
            <div class="space-y-6">
                <!-- Misi 1 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-green-500 to-blue-500 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Penyelenggaraan Pendidikan Berkualitas</h3>
                        <p class="text-gray-700">Menyelenggarakan pendidikan anak usia dini yang berkualitas dengan metode pembelajaran yang menyenangkan dan sesuai perkembangan anak</p>
                    </div>
                </div>
                
                <!-- Misi 2 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-brain text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Pengembangan Potensi Optimal</h3>
                        <p class="text-gray-700">Mengembangkan potensi anak secara optimal baik secara intelektual, emosional, sosial, dan fisik melalui berbagai kegiatan yang kreatif</p>
                    </div>
                </div>
                
                <!-- Misi 3 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-lg flex items-center justify-center mr-4">
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Pembentukan Karakter Mulia</h3>
                        <p class="text-gray-700">Membentuk karakter anak yang berakhlak mulia, mandiri, dan bertanggung jawab melalui pembiasaan dan keteladanan</p>
                    </div>
                </div>
                
                <!-- Misi 4 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-hands-helping text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Kemitraan dengan Orang Tua</h3>
                        <p class="text-gray-700">Melibatkan orang tua dan masyarakat dalam proses pendidikan untuk menciptakan lingkungan belajar yang sinergis</p>
                    </div>
                </div>
                
                <!-- Misi 5 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-teal-500 to-cyan-500 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-chalkboard-teacher text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Pengembangan Kompetensi Guru</h3>
                        <p class="text-gray-700">Meningkatkan kompetensi guru dan staf melalui pelatihan berkelanjutan untuk memberikan pelayanan pendidikan terbaik</p>
                    </div>
                </div>
                
                <!-- Misi 6 dengan Icon -->
                <div class="flex items-start bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-leaf text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Lingkungan Belajar Kondusif</h3>
                        <p class="text-gray-700">Menyediakan sarana dan prasarana pendidikan yang aman, nyaman, dan kondusif untuk mendukung proses pembelajaran</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tujuan Pendidikan -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mb-4">
                    <i class="fas fa-flag-checkered text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Tujuan Pendidikan</h2>
                <p class="text-gray-600 mt-2">Hasil yang ingin dicapai dalam pendidikan anak usia dini</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="flex items-start bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-child text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Perkembangan Fisik</h3>
                        <p class="text-gray-700 text-sm">Mengembangkan kemampuan motorik kasar dan halus anak melalui aktivitas fisik yang terstruktur</p>
                    </div>
                </div>
                
                <div class="flex items-start bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-brain text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Perkembangan Kognitif</h3>
                        <p class="text-gray-700 text-sm">Mengembangkan kemampuan berpikir, logika, dan pemecahan masalah sesuai usia anak</p>
                    </div>
                </div>
                
                <div class="flex items-start bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-heart text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Perkembangan Sosial-Emosional</h3>
                        <p class="text-gray-700 text-sm">Membantu anak mengelola emosi dan berinteraksi positif dengan orang lain</p>
                    </div>
                </div>
                
                <div class="flex items-start bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-6">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-comments text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-2">Perkembangan Bahasa</h3>
                        <p class="text-gray-700 text-sm">Mengembangkan kemampuan berkomunikasi dan berbahasa yang efektif</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nilai-Nilai -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full mb-4">
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Nilai-Nilai</h2>
                <p class="text-gray-600 mt-2">Prinsip dasar yang kami pegang teguh</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-hands-helping text-yellow-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Kasih Sayang</h3>
                    </div>
                    <p class="text-gray-700">Setiap anak diperlakukan dengan penuh kasih sayang dan perhatian</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-6 border-l-4 border-green-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-shield-alt text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Kejujuran</h3>
                    </div>
                    <p class="text-gray-700">Mengajarkan nilai kejujuran sejak dini dalam setiap aktivitas</p>
                </div>
                
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 border-l-4 border-blue-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-lightbulb text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Kreativitas</h3>
                    </div>
                    <p class="text-gray-700">Mendorong kreativitas dan inovasi dalam pembelajaran</p>
                </div>
                
                <div class="bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-6 border-l-4 border-red-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-users text-red-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Kerjasama</h3>
                    </div>
                    <p class="text-gray-700">Membangun kemampuan kerjasama dan sosialisasi anak</p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-6 border-l-4 border-purple-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-hand-peace text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Kedisiplinan</h3>
                    </div>
                    <p class="text-gray-700">Membiasakan anak dengan kedisiplinan positif sejak dini</p>
                </div>
                
                <div class="bg-gradient-to-br from-teal-50 to-cyan-50 rounded-xl p-6 border-l-4 border-teal-500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-hand-holding-heart text-teal-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Tanggung Jawab</h3>
                    </div>
                    <p class="text-gray-700">Mengajarkan tanggung jawab terhadap diri sendiri dan orang lain</p>
                </div>
            </div>
        </div>

        <!-- Komitmen Sekolah -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8 mb-16">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full mb-4">
                </div>

        <!-- Navigation -->
        <div class="pt-8 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ route('profil.sambutan') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-2"></i> Sambutan Kepala Sekolah
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center text-gray-600 hover:text-gray-800">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                </div>
                
                <a href="{{ route('profil.program') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    Program Sekolah <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-green-600 to-teal-600 text-white py-12">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h3 class="text-2xl font-bold mb-4">Ingin Tahu Lebih Lanjut?</h3>
        <p class="text-green-100 mb-6">Kunjungi halaman program sekolah atau hubungi kami untuk informasi detail</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('profil.program') }}" 
               class="bg-white text-green-600 hover:bg-gray-100 font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                <i class="fas fa-book-open mr-2"></i> Lihat Program
            </a>
            <a href="{{ route('layanan.kontak') }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                <i class="fas fa-phone mr-2"></i> Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Animasi untuk icon */
.icon-rotate:hover i {
    transform: rotate(15deg);
    transition: transform 0.3s ease;
}

/* Custom shadow untuk card */
.custom-shadow {
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
</style>
@endpush