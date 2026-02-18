@extends('layouts.guest')

@section('title', $title)

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $title }}</h1>
        <p class="text-xl opacity-90 mb-2">Temukan Lokasi TK Ceria Bangsa dengan Mudah</p>
        <div class="w-24 h-1.5 bg-yellow-400 mx-auto mt-6 rounded-full"></div>
    </div>
</section>

<!-- Content -->
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <!-- OpenStreetMap Container -->
        <div class="mb-12">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Lokasi di Peta Digital</h2>
                <p class="text-gray-600">Lihat lokasi kami menggunakan OpenStreetMap</p>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <!-- OpenStreetMap Container -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                <!-- OpenStreetMap Embed -->
                <div class="relative h-96 overflow-hidden">
                    <!-- OpenStreetMap Iframe -->
                    <iframe 
                        src="https://www.openstreetmap.org/export/embed.html?bbox=107.618417%2C-6.891782%2C107.628417%2C-6.881782&amp;layer=mapnik&amp;marker=-6.891782%2C107.618417"
                        width="100%" 
                        height="100%" 
                        style="border: none;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi TK Ceria Bangsa di OpenStreetMap"
                        class="map-iframe">
                    </iframe>
                    
                    <!-- Overlay dengan informasi -->
                    <div class="absolute top-4 left-4 bg-white rounded-lg shadow-lg p-4 max-w-xs">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center mr-2 marker-pulse">
                                <i class="fas fa-school text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">TK Ceria Bangsa</p>
                                <p class="text-sm text-gray-600">📍 Lokasi Sekolah</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Interaktif -->
                    <div class="absolute bottom-4 right-4 flex flex-col sm:flex-row gap-2">
                        <a href="https://www.openstreetmap.org/?mlat=-6.891782&amp;mlon=107.618417#map=17/-6.891782/107.618417"
                           target="_blank"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-external-link-alt mr-2"></i> Buka di OSM
                        </a>
                        <a href="https://www.google.com/maps/dir//Jl.+Pendidikan+No.+123,+Bandung/@-6.8917824,107.6184174,17z/data=!4m6!4m5!1m0!1m3!2m2!1d107.6184174!2d-6.8917824?entry=ttu"
                           target="_blank"
                           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center shadow-lg">
                            <i class="fas fa-directions mr-2"></i> Petunjuk Arah
                        </a>
                    </div>
                </div>
                
                <!-- Panel Informasi di Bawah Peta -->
                <div class="p-6 bg-gray-50 border-t border-gray-200">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-map-marked-alt text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">OpenStreetMap</p>
                                <p class="text-gray-600 text-sm">Peta terbuka & gratis</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-sync-alt text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Real-time</p>
                                <p class="text-gray-600 text-sm">Update berkala</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-mobile-alt text-purple-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Responsif</p>
                                <p class="text-gray-600 text-sm">Mobile-friendly</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Keterangan OpenStreetMap -->
            <div class="mt-6 bg-blue-50 rounded-xl p-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 text-xl mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-2">Tentang OpenStreetMap</h4>
                        <p class="text-gray-700 text-sm">
                            OpenStreetMap adalah proyek peta dunia yang bebas dan terbuka, dibuat oleh komunitas sukarelawan. 
                            Anda dapat memperbesar/memperkecil peta, melihat lokasi dengan detail, dan mendapatkan petunjuk arah.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaflet JS Version (Alternatif lebih interaktif) -->
        <div class="mb-12">
        
                    <div class="bg-white rounded-xl p-6">
                        <h4 class="font-bold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-ruler-combined text-green-500 mr-2"></i> Jarak dari Pusat Kota
                        </h4>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Alun-alun Bandung:</span>
                                <span class="font-semibold text-gray-900">3.2 km</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Stasiun Bandung:</span>
                                <span class="font-semibold text-gray-900">2.8 km</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Terminal Leuwipanjang:</span>
                                <span class="font-semibold text-gray-900">4.5 km</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alamat Lengkap -->
        <div class="mb-12">
            <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-6 mb-4 md:mb-0">
                        <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900">Alamat Lengkap</h2>
                        <p class="text-gray-600">Lokasi strategis di pusat pendidikan Bandung</p>
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Detail Alamat</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <i class="fas fa-school text-blue-500 mt-1 mr-3"></i>
                                    <div>
                                        <p class="font-semibold text-gray-900">TK Ceria Bangsa</p>
                                        <p class="text-gray-700">Jl. Pendidikan No. 123, Kelurahan Sukajadi</p>
                                        <p class="text-gray-700">Kecamatan Bandung Wetan</p>
                                        <p class="text-gray-700">Kota Bandung, Jawa Barat 40123</p>
                                        <p class="text-gray-700 text-sm mt-2">📍 Koordinat: -6.891782, 107.618417</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Kontak & Akses</h3>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-phone text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Telepon</p>
                                        <p class="text-gray-700">(022) 1234-5678</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fab fa-whatsapp text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">WhatsApp</p>
                                        <p class="text-gray-700">0812-3456-7890</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-envelope text-red-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Email</p>
                                        <p class="text-gray-700">info@tkceriabangsa.sch.id</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Akses Transportasi -->
        <div class="mb-12">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Akses Transportasi</h2>
                <p class="text-gray-600">Beberapa pilihan transportasi menuju sekolah</p>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-bus text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Angkutan Umum</h3>
                    </div>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Angkot: 05, 10, 14</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Trans Metro Bandung: Koridor 1</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Halte: Pendidikan 100m</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-car text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Kendaraan Pribadi</h3>
                    </div>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Parkir luas tersedia</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Akses dari Jl. Sudirman & Jl. Asia Afrika</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Parkir khusus orang tua</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-bicycle text-yellow-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Akses Lainnya</h3>
                    </div>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Jalan kaki dari kompleks perumahan</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Area pejalan kaki yang aman</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2 text-sm"></i>
                            <span>Trotoar khusus sekolah</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="mb-12">
            <div class="bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl p-8 text-white text-center">
                <h3 class="text-2xl md:text-3xl font-bold mb-4">Butuh Bantuan Menemukan Lokasi?</h3>
                <p class="text-green-100 mb-6 max-w-2xl mx-auto">Kami siap membantu dengan petunjuk arah dan informasi detail</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://wa.me/6281234567890?text=Halo%20TK%20Ceria%20Bangsa,%20saya%20ingin%20bertanya%20tentang%20lokasi%20dan%20petunjuk%20arah"
                       target="_blank"
                       class="bg-white text-green-600 hover:bg-gray-100 font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                        <i class="fab fa-whatsapp mr-2"></i> Chat WhatsApp
                    </a>
                    <a href="tel:+622212345678"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                        <i class="fas fa-phone mr-2"></i> Telepon Sekarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="pt-8 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <a href="{{ route('profil.program') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left mr-2"></i> Program Sekolah
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center text-gray-600 hover:text-gray-800">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                </div>
                
                <a href="{{ route('layanan.kontak') }}" 
                   class="inline-flex items-center text-blue-600 hover:text-blue-800">
                    Hubungi Kami <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
      crossorigin=""/>

<style>
/* Styling untuk map */
.map-iframe {
    filter: grayscale(20%) contrast(110%);
}

.marker-pulse {
    animation: pulse 2s infinite;
}

#leaflet-map {
    z-index: 1;
}

/* Leaflet customizations */
.leaflet-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.leaflet-popup-content {
    font-size: 14px;
}

.leaflet-control-zoom {
    border: none !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}
</style>
@endpush

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>

<script>
// Inisialisasi Leaflet Map
let map;
let marker;
let currentZoom = 15;

function initLeafletMap() {
    // Koordinat TK Ceria Bangsa (Bandung)
    const tkLat = -6.891782;
    const tkLng = 107.618417;
    
    // Inisialisasi map
    map = L.map('leaflet-map').setView([tkLat, tkLng], currentZoom);
    
    // Tambahkan tile layer dari OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);
    
    // Tambahkan marker sekolah
    const schoolIcon = L.divIcon({
        html: '<div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center shadow-lg"><i class="fas fa-school text-white"></i></div>',
        iconSize: [40, 40],
        className: 'marker-pulse'
    });
    
    marker = L.marker([tkLat, tkLng], { icon: schoolIcon }).addTo(map);
    
    // Tambahkan popup info
    marker.bindPopup(`
        <div class="font-bold text-gray-900">TK Ceria Bangsa</div>
        <div class="text-sm text-gray-600">Jl. Pendidikan No. 123, Bandung</div>
        <div class="mt-2">
            <a href="https://www.openstreetmap.org/directions?engine=graphhopper_car&route=${tkLat}%2C${tkLng}" 
               target="_blank" 
               class="text-blue-600 hover:text-blue-800 text-sm">
                <i class="fas fa-directions mr-1"></i> Petunjuk Arah
            </a>
        </div>
    `);
    
    // Update zoom level display
    map.on('zoom', function() {
        currentZoom = map.getZoom();
        document.getElementById('zoom-level').textContent = currentZoom;
    });
    
    // Update initial zoom level
    document.getElementById('zoom-level').textContent = currentZoom;
}

// Fungsi kontrol map
function zoomIn() {
    map.zoomIn();
}

function zoomOut() {
    map.zoomOut();
}

function resetMap() {
    map.setView([-6.891782, 107.618417], 15);
}

function showSatellite() {
    // Ganti ke layer satelit (OpenStreetMap tidak punya, jadi pakai alternatif)
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community',
        maxZoom: 19,
    }).addTo(map);
    
    // Tampilkan alert info
    alert('Berubah ke tampilan satelit. Tampilan ini mungkin kurang detail untuk area tertentu.');
}

// Inisialisasi map ketika halaman siap
document.addEventListener('DOMContentLoaded', function() {
    initLeafletMap();
    
    // Tambahkan event listener untuk tombol navigasi
    const navButtons = document.querySelectorAll('button[onclick^="show"]');
    navButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const func = this.getAttribute('onclick');
            eval(func);
        });
    });
    
    // Copy coordinates
    const coords = document.querySelectorAll('.font-mono');
    coords.forEach(coord => {
        coord.addEventListener('click', function() {
            navigator.clipboard.writeText(this.textContent);
            const originalText = this.textContent;
            this.textContent = 'Copied!';
            setTimeout(() => {
                this.textContent = originalText;
            }, 2000);
        });
        coord.style.cursor = 'pointer';
        coord.title = 'Click to copy';
    });
});
</script>
@endpush    