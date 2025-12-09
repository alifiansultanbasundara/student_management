@extends('layouts.app')

@section('title', 'Bantuan Administrator - Student Management System')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Bantuan Administrator</h1>
                    <p class="text-gray-600">Panduan dan FAQ untuk administrator sistem manajemen mahasiswa</p>
                </div>
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-crown text-2xl text-red-500"></i>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <div class="flex items-center">
                <i class="fas fa-search text-gray-400 mr-3"></i>
                <input type="text" id="searchInput" placeholder="Cari pertanyaan atau topik..."
                       class="flex-1 text-lg border-0 focus:ring-0 focus:outline-none">
            </div>
        </div>

        <!-- FAQ Categories -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-users text-blue-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Manajemen Mahasiswa</h3>
                <p class="text-gray-600 text-sm">Pertanyaan tentang mengelola data mahasiswa</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-file-excel text-green-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Import Data</h3>
                <p class="text-gray-600 text-sm">Panduan import massal data mahasiswa</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-user-shield text-purple-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Manajemen Pengguna</h3>
                <p class="text-gray-600 text-sm">Informasi tentang mengelola akun pengguna</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-chart-bar text-orange-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Laporan & Statistik</h3>
                <p class="text-gray-600 text-sm">Panduan mengakses laporan sistem</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-cogs text-red-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Pengaturan Sistem</h3>
                <p class="text-gray-600 text-sm">Konfigurasi dan maintenance sistem</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-indigo-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Keamanan</h3>
                <p class="text-gray-600 text-sm">Pertanyaan tentang keamanan sistem</p>
            </div>
        </div>

        <!-- FAQ Accordion -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6">
                <h2 class="text-2xl font-bold">Pertanyaan Umum (FAQ)</h2>
            </div>

            <div class="divide-y divide-gray-200">
                <!-- FAQ Item 1 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara menambah mahasiswa baru?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk menambah mahasiswa baru:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Klik "Tambah Mahasiswa" di dashboard</li>
                            <li>Isi form dengan data lengkap (nama, NIM, jurusan, angkatan)</li>
                            <li>Upload foto profil (opsional)</li>
                            <li>Klik "Simpan" untuk menyimpan data</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara import data mahasiswa massal?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk import data massal:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Unduh template Excel dari halaman import</li>
                            <li>Isi template dengan data mahasiswa</li>
                            <li>Pastikan NIM unik dan format data benar</li>
                            <li>Upload file dan klik "Import"</li>
                            <li>Periksa laporan hasil import</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara mengelola akun pengguna?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk mengelola pengguna:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Akses menu "Kelola Pengguna"</li>
                            <li>Klik "Tambah Pengguna" untuk user baru</li>
                            <li>Tentukan role: admin, user, atau mahasiswa</li>
                            <li>Gunakan "Edit" untuk mengubah data</li>
                            <li>Gunakan "Nonaktifkan" untuk menonaktifkan akun</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara mengakses laporan sistem?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk mengakses laporan:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Klik menu "Laporan & Statistik"</li>
                            <li>Pilih jenis laporan yang diinginkan</li>
                            <li>Klik "Export Excel" atau "Export PDF"</li>
                            <li>File akan terunduh secara otomatis</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Apa yang harus dilakukan jika import gagal?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Jika import gagal:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Periksa laporan error yang ditampilkan</li>
                            <li>Pastikan format file Excel benar</li>
                            <li>Periksa duplikasi NIM</li>
                            <li>Koreksi data di file Excel</li>
                            <li>Upload ulang file yang sudah diperbaiki</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara backup database?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk backup database:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Akses menu "Pengaturan Sistem"</li>
                            <li>Klik tab "Backup & Restore"</li>
                            <li>Klik "Buat Backup Sekarang"</li>
                            <li>Pilih lokasi penyimpanan</li>
                            <li>Backup akan tersimpan dalam format SQL</li>
                        </ol>
                        <p class="text-red-600 mt-2"><strong>Penting:</strong> Lakukan backup secara berkala untuk mencegah kehilangan data.</p>
                    </div>
                </div>

                <!-- FAQ Item 7 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Bagaimana cara mengubah password admin?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Untuk mengubah password admin:</p>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-gray-600">
                            <li>Klik menu "Pengaturan" di sidebar</li>
                            <li>Pilih "Password"</li>
                            <li>Masukkan password lama</li>
                            <li>Masukkan password baru (minimal 8 karakter)</li>
                            <li>Klik "Simpan Perubahan"</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 8 -->
                <div class="faq-item">
                    <button class="w-full px-8 py-6 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <span class="text-lg font-medium text-gray-800">Apa yang harus dilakukan jika sistem lambat?</span>
                        <i class="fas fa-chevron-down text-gray-400 transform transition-transform"></i>
                    </button>
                    <div class="faq-content hidden px-8 pb-6">
                        <p class="text-gray-600">Jika sistem terasa lambat:</p>
                        <ul class="list-disc list-inside mt-2 space-y-1 text-gray-600">
                            <li>Periksa koneksi internet</li>
                            <li>Tutup browser dan buka kembali</li>
                            <li>Clear cache browser</li>
                            <li>Periksa beban server</li>
                            <li>Kontak tim IT jika masalah berlanjut</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<script>
// FAQ Accordion functionality
document.querySelectorAll('.faq-item button').forEach(button => {
    button.addEventListener('click', () => {
        const content = button.nextElementSibling;
        const icon = button.querySelector('i');

        // Toggle content visibility
        content.classList.toggle('hidden');

        // Rotate icon
        icon.classList.toggle('rotate-180');

        // Close other open items
        document.querySelectorAll('.faq-item').forEach(item => {
            if (item !== button.parentElement) {
                item.querySelector('.faq-content').classList.add('hidden');
                item.querySelector('i').classList.remove('rotate-180');
            }
        });
    });
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('button span').textContent.toLowerCase();
        const content = item.querySelector('.faq-content').textContent.toLowerCase();

        if (question.includes(searchTerm) || content.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>
@endsection
