@extends('layouts.app')

@section('title', 'Bantuan - Student Management System')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Bantuan & Dukungan</h1>
                    <p class="text-gray-600">Temukan jawaban atas pertanyaan umum dan panduan penggunaan sistem</p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-question-circle text-2xl text-blue-500"></i>
                </div>
            </div>
        </div>

        <!-- Table of Contents -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Isi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="#faq" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-question-circle text-blue-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Pertanyaan Umum (FAQ)</span>
                </a>
                <a href="#getting-started" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-play-circle text-green-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Memulai</span>
                </a>
                <a href="#dashboard" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-tachometer-alt text-purple-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Dashboard</span>
                </a>
                <a href="#viewing-students" class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                    <i class="fas fa-users text-orange-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Melihat Data Mahasiswa</span>
                </a>
                <a href="#profile-settings" class="flex items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-user-cog text-red-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Pengaturan Profil</span>
                </a>
                <a href="#troubleshooting" class="flex items-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                    <i class="fas fa-tools text-indigo-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Pemecahan Masalah</span>
                </a>
            </div>
        </div>

        <!-- FAQ Section -->
        <div id="faq" class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6">
                <h2 class="text-2xl font-bold">Pertanyaan Umum (FAQ)</h2>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Bagaimana cara melihat data mahasiswa?</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Anda dapat melihat data mahasiswa dengan mengklik menu "Daftar Mahasiswa" di sidebar atau tombol "Daftar Mahasiswa" di dashboard. Sistem akan menampilkan semua data mahasiswa yang telah diinput oleh administrator.
                        </p>
                    </div>

                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Apakah saya bisa mengedit data mahasiswa?</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Sebagai user biasa, Anda tidak memiliki akses untuk mengedit data mahasiswa. Fitur edit hanya tersedia untuk administrator. Jika ada data yang perlu diperbaiki, silakan hubungi administrator sistem.
                        </p>
                    </div>

                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Bagaimana cara mengubah kata sandi?</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Untuk mengubah kata sandi, klik menu "Kelola informasi akun" di sidebar atau akses melalui menu profil. Anda akan diarahkan ke halaman pengaturan kata sandi.
                        </p>
                    </div>

                    <div class="border-b border-gray-200 pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Apa yang harus dilakukan jika lupa kata sandi?</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Jika Anda lupa kata sandi, klik link "Lupa Kata Sandi" di halaman login. Sistem akan mengirimkan instruksi pemulihan ke email Anda.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Siapa yang dapat dihubungi untuk bantuan teknis?</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Untuk bantuan teknis atau pertanyaan lebih lanjut, silakan hubungi administrator sistem atau tim IT kampus Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide Content -->
        <div class="space-y-8">
            <!-- Getting Started -->
            <div id="getting-started" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
                    <h2 class="text-2xl font-bold">1. Memulai</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Login ke Sistem</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Buka halaman login sistem</li>
                                <li>Masukkan email dan kata sandi Anda</li>
                                <li>Klik tombol "Masuk"</li>
                                <li>Anda akan diarahkan ke dashboard sesuai role Anda</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Navigasi Sistem</h3>
                            <p class="text-gray-600 mb-3">Sistem menggunakan sidebar untuk navigasi utama:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li><strong>Dashboard:</strong> Ringkasan dan statistik</li>
                                <li><strong>Daftar Mahasiswa:</strong> Melihat semua data mahasiswa</li>
                                <li><strong>Profil Saya:</strong> Mengelola informasi akun</li>
                                <li><strong>Bantuan:</strong> FAQ dan panduan lengkap</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard -->
            <div id="dashboard" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6">
                    <h2 class="text-2xl font-bold">2. Dashboard</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Ringkasan Sistem</h3>
                            <p class="text-gray-600 mb-3">Dashboard menampilkan:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Total mahasiswa terdaftar</li>
                                <li>Jumlah jurusan aktif</li>
                                <li>Angkatan mahasiswa terbaru</li>
                                <li>Daftar mahasiswa terbaru</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Aksi Cepat</h3>
                            <p class="text-gray-600 mb-3">Tombol-tombol untuk akses cepat:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <i class="fas fa-users text-blue-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Daftar Mahasiswa</p>
                                    <p class="text-sm text-gray-600">Lihat semua data</p>
                                </div>
                                <div class="bg-cyan-50 p-4 rounded-lg">
                                    <i class="fas fa-question-circle text-cyan-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Bantuan</p>
                                    <p class="text-sm text-gray-600">FAQ & panduan lengkap</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Viewing Students -->
            <div id="viewing-students" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
                    <h2 class="text-2xl font-bold">3. Melihat Data Mahasiswa</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Daftar Mahasiswa</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Klik menu "Daftar Mahasiswa" di sidebar</li>
                                <li>Sistem akan menampilkan tabel data mahasiswa</li>
                                <li>Gunakan fitur pencarian untuk mencari mahasiswa tertentu</li>
                                <li>Klik "Lihat Detail" untuk informasi lengkap</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Detail Mahasiswa</h3>
                            <p class="text-gray-600 mb-3">Halaman detail menampilkan:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Informasi personal (nama, NIM)</li>
                                <li>Informasi akademik (jurusan, angkatan)</li>
                                <li>Tombol untuk mengedit data (khusus admin)</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Fitur Pencarian</h3>
                            <p class="text-gray-600">Gunakan kolom pencarian untuk mencari mahasiswa berdasarkan nama atau NIM.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Settings -->
            <div id="profile-settings" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6">
                    <h2 class="text-2xl font-bold">4. Pengaturan Profil</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Mengubah Informasi Profil</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Klik menu "Profil Saya" di sidebar</li>
                                <li>Isi form dengan informasi yang ingin diubah</li>
                                <li>Klik "Simpan Perubahan"</li>
                                <li>Sistem akan mengonfirmasi perubahan berhasil</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Mengubah Kata Sandi</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Klik menu "Kelola informasi akun" di sidebar</li>
                                <li>Masukkan kata sandi lama</li>
                                <li>Masukkan kata sandi baru (minimal 8 karakter)</li>
                                <li>Konfirmasi kata sandi baru</li>
                                <li>Klik "Update Password"</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div id="troubleshooting" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-6">
                    <h2 class="text-2xl font-bold">5. Pemecahan Masalah</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Masalah Login</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Pastikan email dan kata sandi benar</li>
                                <li>Periksa koneksi internet</li>
                                <li>Coba reset kata sandi jika lupa</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Halaman Tidak Ditemukan</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Refresh halaman</li>
                                <li>Periksa URL yang dimasukkan</li>
                                <li>Kembali ke dashboard dan navigasi ulang</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Data Tidak Muncul</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Refresh halaman</li>
                                <li>Periksa koneksi internet</li>
                                <li>Hubungi administrator jika masalah berlanjut</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<script>
// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
@endsection
