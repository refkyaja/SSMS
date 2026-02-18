@extends('layouts.guest')

@section('title', 'Kontak Sekolah')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Kontak TK Ceria Bangsa</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Hubungi kami untuk informasi lebih lanjut tentang program pendidikan dan pendaftaran siswa baru</p>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4"></div>
        </div>

        <!-- Info Kontak Utama -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Alamat -->
                <div class="flex flex-col items-center text-center">
                    <div class="bg-blue-100 p-4 rounded-full mb-4">
                        <i class="fas fa-map-marker-alt text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl mb-3">Alamat Sekolah</h3>
                    <p class="text-gray-700">
                        Jl. Pendidikan No. 123<br>
                        Kelurahan Sukajadi<br>
                        Kota Bandung, Jawa Barat 40123
                    </p>
                    <a href="https://maps.google.com/?q=Jl.+Pendidikan+No.+123+Bandung" 
                       target="_blank"
                       class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-directions mr-2"></i> Buka di Google Maps
                    </a>
                </div>

                <!-- Telepon & WhatsApp -->
                <div class="flex flex-col items-center text-center">
                    <div class="bg-green-100 p-4 rounded-full mb-4">
                        <i class="fas fa-phone text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl mb-3">Telepon & WhatsApp</h3>
                    <p class="text-gray-700 text-2xl font-bold mb-2">(022) 1234-5678</p>
                    <div class="space-y-3">
                        <a href="tel:+622212345678" 
                           class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                            <i class="fas fa-phone-alt mr-2"></i> Telepon Sekolah
                        </a>
                        <br>
                        <a href="https://wa.me/6281234567890?text=Halo%20TK%20Ceria%20Bangsa,%20saya%20ingin%20bertanya%20tentang:" 
                           target="_blank"
                           class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                            <i class="fab fa-whatsapp mr-2"></i> Chat via WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Email -->
                <div class="flex flex-col items-center text-center">
                    <div class="bg-yellow-100 p-4 rounded-full mb-4">
                        <i class="fas fa-envelope text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl mb-3">Email</h3>
                    <p class="text-gray-700 text-xl font-medium mb-2">info@tkceriabangsa.sch.id</p>
                    <a href="mailto:info@tkceriabangsa.sch.id" 
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Email
                    </a>
                </div>

                <!-- Jam Operasional -->
                <div class="flex flex-col items-center text-center">
                    <div class="bg-purple-100 p-4 rounded-full mb-4">
                        <i class="fas fa-clock text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-xl mb-3">Jam Operasional</h3>
                    <div class="space-y-2">
                        <p class="text-gray-700">
                            <span class="font-medium">Senin - Jumat:</span><br>
                            07:00 - 16:00 WIB
                        </p>
                        <p class="text-gray-700">
                            <span class="font-medium">Sabtu:</span><br>
                            08:00 - 12:00 WIB
                        </p>
                        <p class="text-gray-700">
                            <span class="font-medium">Minggu:</span><br>
                            Libur
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Kontak -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Staff yang Dapat Dihubungi</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Kepala Sekolah -->
                <div class="bg-blue-50 rounded-xl p-6 text-center">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-tie text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Ibu Siti Nurhaliza</h3>
                    <p class="text-gray-600 text-sm mb-4">Kepala Sekolah</p>
                    <div class="space-y-2">
                        <a href="tel:081234567891" 
                           class="block text-gray-700 hover:text-blue-600">
                            <i class="fas fa-phone mr-2"></i> 0812-3456-7891
                        </a>
                        <a href="mailto:kepalasekolah@tkceriabangsa.sch.id" 
                           class="block text-gray-700 hover:text-blue-600">
                            <i class="fas fa-envelope mr-2"></i> kepalasekolah@tkceriabangsa.sch.id
                        </a>
                    </div>
                </div>

                <!-- Administrasi -->
                <div class="bg-green-50 rounded-xl p-6 text-center">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-cog text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Bapak Ahmad Rizki</h3>
                    <p class="text-gray-600 text-sm mb-4">Koordinator Administrasi</p>
                    <div class="space-y-2">
                        <a href="tel:082345678901" 
                           class="block text-gray-700 hover:text-green-600">
                            <i class="fas fa-phone mr-2"></i> 0823-4567-8901
                        </a>
                        <a href="mailto:administrasi@tkceriabangsa.sch.id" 
                           class="block text-gray-700 hover:text-green-600">
                            <i class="fas fa-envelope mr-2"></i> administrasi@tkceriabangsa.sch.id
                        </a>
                    </div>
                </div>

                <!-- PPDB -->
                <div class="bg-yellow-50 rounded-xl p-6 text-center">
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-plus text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Ibu Maya Sari</h3>
                    <p class="text-gray-600 text-sm mb-4">Koordinator PPDB</p>
                    <div class="space-y-2">
                        <a href="tel:083456789012" 
                           class="block text-gray-700 hover:text-yellow-600">
                            <i class="fas fa-phone mr-2"></i> 0834-5678-9012
                        </a>
                        <a href="mailto:ppdb@tkceriabangsa.sch.id" 
                           class="block text-gray-700 hover:text-yellow-600">
                            <i class="fas fa-envelope mr-2"></i> ppdb@tkceriabangsa.sch.id
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <!-- <div class="text-center"> -->
            <!-- <h3 class="text-xl font-bold text-gray-900 mb-6">Ingin Berkunjung atau Mendaftar?</h3> -->
            <!-- <div class="flex flex-col sm:flex-row gap-4 justify-center"> -->
                
                   <!-- class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center"> -->
                    <!-- <i class="fas fa-calendar-check mr-2"></i> Reservasi Kunjungan -->
                <!-- </a> -->
                
                <a href="{{ route('ppdb.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </a>
                
                <a href="https://wa.me/6281234567890" target="_blank"
                   class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 inline-flex items-center justify-center">
                    <i class="fab fa-whatsapp mr-2"></i> Chat WhatsApp
                </a>
            </div>
            
            <p class="text-gray-600 mt-6">
                <i class="fas fa-info-circle mr-2"></i>
                Respons cepat via WhatsApp dalam jam operasional
            </p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .contact-icon {
        transition: transform 0.3s ease;
    }
    .contact-icon:hover {
        transform: scale(1.1);
    }
</style>
@endpush