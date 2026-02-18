@extends('layouts.guest')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<!-- Header dengan logo dan nama sekolah -->
 
<header class="bg-gradient-to-r from-blue-500 to-purple-600 p-4 md:p-6 flex items-center text-white shadow-lg rounded-b-xl">
  <!-- Logo -->
  <div class="mr-4 bg-white w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center flex-shrink-0">
    <span class="text-blue-600 font-bold text-2xl md:text-3xl">H</span>
  </div>
  
  <!-- Nama Sekolah dan Tagline -->
    <div>
        <div class="inline-block bg-blue-900/80 px-8 py-5 rounded-xl shadow-md"></div>

        <h1 class="text-2xl md:text-4xl font-bold mb-1">TK Harapan Bangsa</h1>
        <p class="text-sm md:text-base opacity-90">Mendidik dengan Cinta, Bertumbuh dengan Ceria</p>
    </div>
</header>

<!-- Content -->
<section class="py-16 bg-blue-50">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Program Unggulan -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-green-500 to-teal-500 rounded-full mb-4">
                    <i class="fas fa-star text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Program Unggulan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Program utama yang menjadi fokus pembelajaran di TK Ceria Bangsa</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Kelompok Bermain -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-6 text-white">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-child text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Kelompok Bermain</h3>
                        </div>
                        <p class="opacity-90">Usia 3-4 tahun</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pengenalan lingkungan sekolah</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Stimulasi motorik halus dan kasar</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pengembangan sosial-emosional</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Aktivitas bermain edukatif</span>
                            </li>
                        </ul>
                        <div class="bg-blue-50 rounded-lg p-4">
                            <p class="text-blue-800 font-semibold">⏰ Jadwal: Senin-Jumat, 08:00-10:00</p>
                        </div>
                    </div>
                </div>

                <!-- TK A -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-green-500 to-teal-500 p-6 text-white">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-user-graduate text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">TK A</h3>
                        </div>
                        <p class="opacity-90">Usia 4-5 tahun</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pengenalan huruf dan angka dasar</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pengembangan bahasa dan komunikasi</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Aktivitas seni dan kreativitas</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pembentukan karakter dasar</span>
                            </li>
                        </ul>
                        <div class="bg-green-50 rounded-lg p-4">
                            <p class="text-green-800 font-semibold">⏰ Jadwal: Senin-Jumat, 07:30-10:30</p>
                        </div>
                    </div>
                </div>

                <!-- TK B -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-orange-500 to-red-500 p-6 text-white">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-graduation-cap text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">TK B</h3>
                        </div>
                        <p class="opacity-90">Usia 5-6 tahun (Persiapan SD)</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Membaca dan menulis dasar</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Konsep matematika sederhana</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Pengembangan logika berpikir</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Persiapan mental masuk SD</span>
                            </li>
                        </ul>
                        <div class="bg-orange-50 rounded-lg p-4">
                            <p class="text-orange-800 font-semibold">⏰ Jadwal: Senin-Jumat, 07:30-11:00</p>
                        </div>
                    </div>
                </div>

                <!-- Program Full Day -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-6 text-white">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-sun text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold">Program Full Day</h3>
                        </div>
                        <p class="opacity-90">Untuk orang tua bekerja</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Program reguler + tambahan</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Makan siang dan snack sehat</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Istirahat siang terpantau</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                                <span class="text-gray-700">Aktivitas tambahan edukatif</span>
                            </li>
                        </ul>
                        <div class="bg-purple-50 rounded-lg p-4">
                            <p class="text-purple-800 font-semibold">⏰ Jadwal: Senin-Jumat, 07:30-16:00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ekstrakurikuler -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full mb-4">
                    <i class="fas fa-palette text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Ekstrakurikuler Pilihan</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Mengembangkan bakat dan minat anak di luar jam pelajaran</p>
            </div>

            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-music text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Seni Musik</h3>
                    <p class="text-gray-600 text-sm">Pengenalan alat musik dan bernyanyi</p>
                    <div class="mt-4 text-xs text-gray-500">Rabu, 13:00-14:00</div>
                </div>

                <div class="bg-white rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-paint-brush text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Menggambar</h3>
                    <p class="text-gray-600 text-sm">Mengembangkan kreativitas visual</p>
                    <div class="mt-4 text-xs text-gray-500">Kamis, 13:00-14:00</div>
                </div>

                <div class="bg-white rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-drum text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Tari Tradisional</h3>
                    <p class="text-gray-600 text-sm">Melestarikan budaya melalui tarian</p>
                    <div class="mt-4 text-xs text-gray-500">Selasa, 13:00-14:00</div>
                </div>

                <div class="bg-white rounded-xl p-6 text-center border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book-open text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Story Telling</h3>
                    <p class="text-gray-600 text-sm">Mengembangkan imajinasi dan bahasa</p>
                    <div class="mt-4 text-xs text-gray-500">Jumat, 13:00-14:00</div>
                </div>
            </div>
        </div>

        <!-- Program Khusus -->
        <div class="mb-16">
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-pink-500 to-rose-500 rounded-full mb-4">
                    <i class="fas fa-hands-helping text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Program Khusus</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Program tambahan untuk pengembangan karakter dan skill</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-8 border border-blue-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Parenting Class</h3>
                    </div>
                    <p class="text-gray-700 mb-4">Workshop untuk orang tua tentang pengasuhan anak</p>
                    <div class="text-sm text-blue-600 font-semibold">📅 1x per bulan</div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-2xl p-8 border border-green-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-tree text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Outdoor Learning</h3>
                    </div>
                    <p class="text-gray-700 mb-4">Belajar di alam untuk pengalaman langsung</p>
                    <div class="text-sm text-green-600 font-semibold">📅 1x per semester</div>
                </div>

                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl p-8 border border-yellow-100">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-heart text-yellow-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Character Building</h3>
                    </div>
                    <p class="text-gray-700 mb-4">Program pengembangan karakter dan akhlak</p>
                    <div class="text-sm text-yellow-600 font-semibold">📅 Setiap hari Jumat</div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-2xl p-8 md:p-12 text-white text-center">
            <h3 class="text-2xl md:text-3xl font-bold mb-4">Tertarik dengan Program Kami?</h3>
            <p class="text-green-100 mb-8 max-w-2xl mx-auto">Daftarkan putra/putri Anda sekarang untuk mendapatkan pendidikan terbaik sejak dini</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('ppdb.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </a>
                <a href="{{ route('layanan.kontak') }}" 
                   class="bg-white text-green-600 hover:bg-gray-100 font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-phone mr-2"></i> Konsultasi
                </a>
            </div>
        </div>

        <!-- Navigation -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ route('profil.visimisi') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-2"></i> Visi & Misi
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center text-gray-600 hover:text-gray-800">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                </div>
                
                <a href="{{ route('profil.lokasi') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    Lokasi Sekolah <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection