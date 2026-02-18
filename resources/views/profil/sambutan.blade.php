@extends('layouts.guest')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $title }}</h1>
        <p class="text-xl opacity-90 mb-2">TK Ceria Bangsa</p>
        <div class="w-24 h-1.5 bg-yellow-400 mx-auto rounded-full"></div>
    </div>
</section>

<!-- Content -->
<section class="py-12 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Foto & Biodata (Sidebar) -->
            <div class="lg:w-1/3">
                <!-- Foto Kepala Sekolah -->
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-6 mb-6 shadow-lg">
                    <div class="mb-6">
                        <div class="w-48 h-48 mx-auto rounded-full overflow-hidden border-4 border-white shadow-lg">
                            <img src="{{ $kepala_sekolah['foto'] }}" 
                                 alt="{{ $kepala_sekolah['nama'] }}"
                                 class="w-full h-full object-cover">
                        </div>
                    </div>
                    
                    <!-- Nama & Jabatan -->
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">{{ $kepala_sekolah['nama'] }}</h2>
                        <p class="text-blue-600 font-semibold">{{ $kepala_sekolah['jabatan'] }}</p>
                    </div>
                    
                    <!-- Kontak -->
                    <div class="space-y-4">
                        <div class="flex items-center text-gray-700">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="font-medium">{{ $kepala_sekolah['kontak']['email'] }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center text-gray-700">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                <i class="fas fa-phone text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Telepon</p>
                                <p class="font-medium">{{ $kepala_sekolah['kontak']['telepon'] }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center text-gray-700">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Jam Konsultasi</p>
                                <p class="font-medium">{{ $kepala_sekolah['kontak']['jam_konsultasi'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pendidikan -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <div class="bg-blue-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-graduation-cap text-blue-600"></i>
                        </div>
                        Pendidikan
                    </h3>
                    <ul class="space-y-3">
                        @foreach($kepala_sekolah['pendidikan'] as $pendidikan)
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            <span class="text-gray-700">{{ $pendidikan }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Prestasi -->
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                        <div class="bg-yellow-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-trophy text-yellow-600"></i>
                        </div>
                        Prestasi
                    </h3>
                    <ul class="space-y-3">
                        @foreach($kepala_sekolah['prestasi'] as $prestasi)
                        <li class="flex items-start">
                            <i class="fas fa-award text-yellow-500 mt-1 mr-2"></i>
                            <span class="text-gray-700">{{ $prestasi }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Sambutan Utama -->
            <div class="lg:w-2/3">
                <!-- Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Salam Hangat untuk Keluarga Besar TK Ceria Bangsa</h2>
                    <div class="w-32 h-1 bg-blue-600 rounded-full"></div>
                </div>

                <!-- Isi Sambutan -->
                <div class="space-y-6 mb-10">
                    @foreach($kepala_sekolah['sambutan'] as $paragraf)
                    <div class="text-gray-700 leading-relaxed text-lg">
                        @if($loop->first)
                            <p class="font-semibold text-blue-800 mb-4">{{ $paragraf }}</p>
                        @elseif($loop->last)
                            <p class="font-semibold text-blue-800 mt-6">{{ $paragraf }}</p>
                        @else
                            <p>{{ $paragraf }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Visi Pribadi -->
                <div class="mb-10">
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8 border-l-4 border-blue-600">
                        <div class="flex items-start">
                            <i class="fas fa-quote-left text-blue-500 text-3xl mr-4 mt-1"></i>
                            <div>
                                <p class="text-xl italic text-gray-800 mb-4">
                                    "{{ $kepala_sekolah['visi_pribadi'] }}"
                                </p>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                                        {{ substr($kepala_sekolah['nama'], 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $kepala_sekolah['nama'] }}</p>
                                        <p class="text-sm text-gray-600">{{ $kepala_sekolah['jabatan'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengalaman -->
                <div class="mb-10">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="bg-green-100 p-2 rounded-lg mr-3">
                            <i class="fas fa-briefcase text-green-600"></i>
                        </div>
                        Pengalaman & Dedikasi
                    </h3>
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($kepala_sekolah['pengalaman'] as $pengalaman)
                        <div class="flex items-start bg-gray-50 p-4 rounded-lg">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">{{ $pengalaman }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold mb-3">Mari Bergabung Bersama Kami</h3>
                        <p class="opacity-90 mb-6">Bersama membangun generasi penerus yang cerdas dan berakhlak mulia</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('ppdb.index') }}" 
                           class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300 inline-flex items-center justify-center">
                            <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                        </a>
                        <a href="{{ route('profil.sejarah') }}" 
                           class="bg-white text-blue-600 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition duration-300 inline-flex items-center justify-center">
                            <i class="fas fa-history mr-2"></i> Kenali Sekolah Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Navigation -->
<div class="bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="{{ route('profil.sejarah') }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Sejarah
            </a>
            
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Bagikan:</span>
                <a href="#" class="text-blue-600 hover:text-blue-800">
                    <i class="fab fa-facebook text-xl"></i>
                </a>
                <a href="#" class="text-pink-600 hover:text-pink-800">
                    <i class="fab fa-instagram text-xl"></i>
                </a>
                <a href="#" class="text-blue-400 hover:text-blue-600">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
            </div>
            
            <a href="{{ route('profil.visimisi') }}" 
               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                Visi & Misi <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>
@endsection