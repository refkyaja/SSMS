@extends('layouts.guest')

@section('title', 'Sarana Pembelajaran TK')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-green-600 to-teal-600 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Sarana Pembelajaran</h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                Media dan alat pembelajaran modern untuk mendukung perkembangan anak secara optimal
            </p>
            <div class="w-24 h-1 bg-yellow-400 mx-auto"></div>
        </div>
    </div>

    <!-- Overview -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Media Pembelajaran Modern</h2>
                <p class="text-gray-600 max-w-3xl mx-auto">
                    TK Ceria Bangsa menggunakan berbagai media pembelajaran yang menarik, interaktif, 
                    dan sesuai dengan perkembangan anak usia dini
                </p>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2">50+</div>
                    <div class="text-gray-700">Media Pembelajaran</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2">15</div>
                    <div class="text-gray-700">Kit Edukatif</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-2">100%</div>
                    <div class="text-gray-700">Digital Ready</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-yellow-600 mb-2">24</div>
                    <div class="text-gray-700">Guru Terlatih</div>
                </div>
            </div>
        </div>

        <!-- Media Visual & Audio -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-tv text-blue-600 mr-3"></i>
                Media Visual & Audio
            </h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($pembelajaran['media_visual'] as $media)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <!-- Header dengan gradient -->
                    <div class="bg-gradient-to-r {{ $media['gradient'] }} text-white p-6">
                        <div class="flex items-center">
                            <i class="{{ $media['icon'] }} text-2xl mr-3"></i>
                            <h3 class="text-xl font-bold">{{ $media['nama'] }}</h3>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <p class="text-gray-700 mb-4">{{ $media['deskripsi'] }}</p>
                        
                        <!-- Spesifikasi -->
                        <div class="mb-4">
                            <h4 class="font-bold text-gray-900 mb-2">Spesifikasi:</h4>
                            <div class="space-y-2">
                                @foreach($media['spesifikasi'] as $spec)
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i>
                                    <span class="text-gray-700">{{ $spec }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Keggunaan -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-2">Digunakan Untuk:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($media['kegunaan'] as $item)
                                <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">
                                    {{ $item }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Kit & Alat Peraga -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-puzzle-piece text-purple-600 mr-3"></i>
                Kit & Alat Peraga Edukatif
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($pembelajaran['kit_edukatif'] as $kit)
                <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition-shadow duration-300">
                    <!-- Icon -->
                    <div class="w-16 h-16 rounded-full {{ $kit['bg_color'] }} flex items-center justify-center mx-auto mb-4">
                        <i class="{{ $kit['icon'] }} text-white text-2xl"></i>
                    </div>
                    
                    <!-- Content -->
                    <h3 class="font-bold text-gray-900 mb-3">{{ $kit['nama'] }}</h3>
                    <p class="text-gray-700 text-sm mb-4">{{ $kit['deskripsi'] }}</p>
                    
                    <!-- Jumlah -->
                    <div class="text-center">
                        <div class="text-2xl font-bold {{ $kit['text_color'] }} mb-1">{{ $kit['jumlah'] }}</div>
                        <div class="text-gray-600 text-sm">Set Tersedia</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Teknologi Digital -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-laptop-code text-green-600 mr-3"></i>
                Teknologi Pembelajaran Digital
            </h2>
            
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Software Edukasi -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-desktop text-blue-500 mr-2"></i>
                            Software Edukasi
                        </h3>
                        <div class="space-y-4">
                            @foreach($pembelajaran['software'] as $software)
                            <div class="flex items-start p-4 bg-blue-50 rounded-lg">
                                <div class="bg-blue-100 p-2 rounded-lg mr-4">
                                    <i class="fas fa-check text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $software['nama'] }}</h4>
                                    <p class="text-gray-700 text-sm">{{ $software['deskripsi'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Platform Digital -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-cloud text-green-500 mr-2"></i>
                            Platform Digital
                        </h3>
                        <div class="space-y-4">
                            @foreach($pembelajaran['platform'] as $platform)
                            <div class="flex items-start p-4 bg-green-50 rounded-lg">
                                <div class="bg-green-100 p-2 rounded-lg mr-4">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $platform['nama'] }}</h4>
                                    <p class="text-gray-700 text-sm">{{ $platform['deskripsi'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bahan Ajar & Modul -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-book-open text-yellow-600 mr-3"></i>
                Bahan Ajar & Modul Pembelajaran
            </h2>
            
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left p-4 text-gray-700 font-bold">Kategori</th>
                                <th class="text-left p-4 text-gray-700 font-bold">Jumlah</th>
                                <th class="text-left p-4 text-gray-700 font-bold">Tingkat</th>
                                <th class="text-left p-4 text-gray-700 font-bold">Update Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembelajaran['bahan_ajar'] as $bahan)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="flex items-center">
                                        <i class="{{ $bahan['icon'] }} mr-3 {{ $bahan['color'] }}"></i>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $bahan['nama'] }}</div>
                                            <div class="text-sm text-gray-600">{{ $bahan['deskripsi'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="font-bold {{ $bahan['color'] }}">{{ $bahan['jumlah'] }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $bahan['badge_color'] }}">
                                        {{ $bahan['tingkat'] }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600">{{ $bahan['update'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Gallery Media Pembelajaran -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Galeri Media Pembelajaran</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Smart TV -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('images/pembelajaran/smart-tv.jpg') }}" 
                         alt="Smart TV" 
                         class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Smart TV Interaktif</p>
                    </div>
                </div>

                <!-- Tablet Edukasi -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('images/pembelajaran/tablet-edukasi.jpg') }}" 
                         alt="Tablet Edukasi" 
                         class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Tablet Edukasi</p>
                    </div>
                </div>

                <!-- Kit Sains -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('images/pembelajaran/kit-sains.jpg') }}" 
                         alt="Kit Sains" 
                         class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Kit Sains Anak</p>
                    </div>
                </div>

                <!-- Puzzle -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('images/pembelajaran/puzzle.jpg') }}" 
                         alt="Puzzle Edukatif" 
                         class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Puzzle Edukatif</p>
                    </div>
                </div>
            </div>
            
            <!-- Caption -->
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-info-circle mr-1"></i>
                    Media pembelajaran kami dirancang khusus untuk merangsang perkembangan kognitif, motorik, dan sosial anak
                </p>
            </div>
        </div>

        <!-- Sistem Pembelajaran -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Sistem Pembelajaran</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($pembelajaran['sistem'] as $sistem)
                <div class="text-center p-6 border rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 rounded-full {{ $sistem['bg_color'] }} flex items-center justify-center mx-auto mb-4">
                        <i class="{{ $sistem['icon'] }} text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-3">{{ $sistem['nama'] }}</h3>
                    <p class="text-gray-700">{{ $sistem['deskripsi'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl shadow-lg p-8 text-white text-center">
            <h3 class="text-2xl font-bold mb-4">Tertarik dengan Metode Pembelajaran Kami?</h3>
            <p class="mb-6 max-w-2xl mx-auto">
                Dapatkan informasi lebih lengkap tentang kurikulum dan metode pembelajaran kami yang telah teruji efektif
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('akademik.bahan-ajar') }}" 
                   class="bg-white text-green-600 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-book-open mr-2"></i> Lihat Bahan Ajar
                </a>
                <a href="{{ route('ppdb.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-graduation-cap mr-2"></i> Daftar Sekarang
                </a>
                <a href="{{ route('layanan.kontak') }}" 
                   class="bg-transparent border-2 border-white hover:bg-white/10 font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-comments mr-2"></i> Konsultasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection