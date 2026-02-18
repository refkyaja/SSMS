@extends('layouts.guest')

@section('title', 'Sarana Infrastruktur TK')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Sarana Infrastruktur</h1>
            <p class="text-xl mb-8 max-w-3xl mx-auto">
                Fasilitas lengkap dan nyaman untuk mendukung proses belajar mengajar
            </p>
            <div class="w-24 h-1 bg-yellow-400 mx-auto"></div>
        </div>
    </div>

    <!-- Overview -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Fasilitas TK Ceria Bangsa</h2>
                <p class="text-gray-600 max-w-3xl mx-auto">
                    Kami menyediakan infrastruktur yang aman, nyaman, dan mendukung perkembangan optimal anak
                </p>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2">6</div>
                    <div class="text-gray-700">Ruang Kelas</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2">300 m²</div>
                    <div class="text-gray-700">Area Bermain</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-yellow-600 mb-2">10+</div>
                    <div class="text-gray-700">Jenis Permainan</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-2">24/7</div>
                    <div class="text-gray-700">Keamanan</div>
                </div>
            </div>
        </div>

        <!-- Bangunan & Ruang Kelas -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-building text-blue-600 mr-3"></i>
                Bangunan & Ruang Kelas
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($fasilitas['bangunan'] as $bangunan)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
                        <h3 class="text-xl font-bold">{{ $bangunan['nama'] }}</h3>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <p class="text-gray-700 mb-4">{{ $bangunan['deskripsi'] }}</p>
                        
                        <!-- Spesifikasi -->
                        <div class="mb-4">
                            <h4 class="font-bold text-gray-900 mb-2">Spesifikasi:</h4>
                            <div class="space-y-2">
                                @foreach($bangunan['spesifikasi'] as $key => $value)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">{{ $key }}:</span>
                                    <span class="font-semibold text-gray-900">{{ $value }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Fasilitas -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-2">Fasilitas:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($bangunan['fasilitas'] as $item)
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

        <!-- Area Bermain -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-gamepad text-green-600 mr-3"></i>
                Area Bermain & Rekreasi
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($fasilitas['area_bermain'] as $area)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6">
                        <h3 class="text-xl font-bold">{{ $area['nama'] }}</h3>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <p class="text-gray-700 mb-4">{{ $area['deskripsi'] }}</p>
                        
                        <!-- Spesifikasi -->
                        <div class="mb-4">
                            <h4 class="font-bold text-gray-900 mb-2">Spesifikasi:</h4>
                            <div class="space-y-2">
                                @foreach($area['spesifikasi'] as $key => $value)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">{{ $key }}:</span>
                                    <span class="font-semibold text-gray-900">{{ $value }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Fasilitas -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-2">Permainan:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($area['fasilitas'] as $item)
                                <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full">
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

        <!-- Fasilitas Penunjang -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-concierge-bell text-purple-600 mr-3"></i>
                Fasilitas Penunjang
            </h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($fasilitas['fasilitas_penunjang'] as $fasilitasItem)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
                        <h3 class="text-xl font-bold">{{ $fasilitasItem['nama'] }}</h3>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <p class="text-gray-700 mb-4 text-sm">{{ $fasilitasItem['deskripsi'] }}</p>
                        
                        <!-- Spesifikasi -->
                        <div class="space-y-2 mb-4">
                            @foreach($fasilitasItem['spesifikasi'] as $key => $value)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">{{ $key }}:</span>
                                <span class="font-semibold text-gray-900">{{ $value }}</span>
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Fasilitas -->
                        <div>
                            <h4 class="font-bold text-gray-900 mb-2 text-sm">Fasilitas:</h4>
                            <div class="space-y-1">
                                @foreach($fasilitasItem['fasilitas'] as $item)
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i>
                                    {{ $item }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Keamanan & Sanitasi -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-shield-alt text-red-600 mr-3"></i>
                Keamanan & Sanitasi
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8">
                @foreach($fasilitas['keamanan'] as $keamanan)
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $keamanan['nama'] }}</h3>
                    <p class="text-gray-700 mb-6">{{ $keamanan['deskripsi'] }}</p>
                    
                    <div class="space-y-4">
                        @foreach($keamanan['item'] as $key => $value)
                        <div class="flex items-start">
                            <div class="bg-red-100 p-2 rounded-lg mr-4">
                                <i class="fas fa-check text-red-600"></i>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $key }}</div>
                                <div class="text-gray-700">{{ $value }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Gallery dengan Gambar -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-images text-yellow-600 mr-3"></i>
                Galeri Fasilitas
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Ruang Kelas -->
                    <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <img src="{{ asset('storage/images/fasilitas/kelas.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <p class="text-sm font-semibold">Ruang Kelas</p>
                        </div>
                    </div>

                <!-- Playground -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/playground.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Playground</p>
                    </div>
                </div>

                <!-- Perpustakaan -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/tanaman.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Tanaman</p>
                    </div>
                </div>

                <!-- Lab Komputer -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/ruang-tamu.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Ruang Tamu</p>
                    </div>
                </div>

                <!-- Kantin -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/kamar-mandi.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Kamar Mandi</p>
                    </div>
                </div>

                <!-- UKS -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/rak-buku.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"
                         class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Rak Buku</p>
                    </div>
                </div>

                <!-- Masjid -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('storage/images/fasilitas/kursi.jpg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                            class="w-full h-40 object-cover cursor-pointer
                                    group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Kursi</p>
                    </div>
                </div>

                <!-- Lapangan -->
                <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                     <img src="{{ asset('storage/images/fasilitas/dpn.jpeg') }}"
                            alt="Ruang Kelas TK"
                            onclick="openModal(this.src)"
                            style="position:relative; z-index:50"

                         class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-3 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-sm font-semibold">Lapangan Olahraga</p>
                    </div>
                </div>
            </div>
<!-- Modal Preview Gambar -->
 
<!-- MODAL PREVIEW -->
<div id="imageModal"
     class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[9999]">
    
    <button onclick="closeModal()"
            class="absolute top-5 right-6 text-white text-4xl font-bold">
        &times;
    </button>

    <img id="modalImage"
         class="max-w-[90%] max-h-[90%] rounded-xl shadow-2xl">
</div>

            <!-- Caption Gallery -->
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    <i class="fas fa-info-circle mr-1"></i>
                    Klik gambar untuk melihat detail fasilitas kami
                </p>
            </div>
        </div>

  
@push('scripts')
<script>
    function openModal(src) {
        console.log('clicked', src); // DEBUG
        document.getElementById('modalImage').src = src;
        document.getElementById('imageModal').classList.remove('hidden');
        document.getElementById('imageModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.getElementById('imageModal').classList.remove('flex');
    }
</script>
@endpush

      <!-- CTA Section -->
        <div class="mt-12 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-8 text-white text-center">
            <h3 class="text-2xl font-bold mb-4">Ingin Melihat Langsung Fasilitas Kami?</h3>
            <p class="mb-6 max-w-2xl mx-auto">
                Jadwalkan kunjungan ke TK Ceria Bangsa untuk melihat langsung fasilitas dan metode pembelajaran kami
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('layanan.kontak') }}" 
                   class="bg-white text-blue-600 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-calendar-alt mr-2"></i> Jadwalkan Kunjungan
                </a>
                <a href="{{ route('ppdb.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

@endsection