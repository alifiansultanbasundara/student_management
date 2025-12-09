@extends('layouts.app')

@section('title', 'Panduan Administrator - Student Management System')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Panduan Administrator</h1>
                    <p class="text-gray-600">Panduan lengkap untuk mengelola sistem manajemen mahasiswa</p>
                </div>
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-crown text-2xl text-indigo-500"></i>
                </div>
            </div>
        </div>

        <!-- Table of Contents -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Daftar Isi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="#dashboard-overview" class="flex items-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                    <i class="fas fa-tachometer-alt text-indigo-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Dashboard Overview</span>
                </a>
                <a href="#student-management" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-users text-blue-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Manajemen Mahasiswa</span>
                </a>
                <a href="#bulk-import" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-file-excel text-green-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Import Massal</span>
                </a>
                <a href="#user-management" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-user-shield text-purple-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Manajemen Pengguna</span>
                </a>
                <a href="#reports-analytics" class="flex items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                    <i class="fas fa-chart-bar text-orange-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Laporan & Analitik</span>
                </a>
                <a href="#system-settings" class="flex items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-cogs text-red-500 mr-3"></i>
                    <span class="font-medium text-gray-800">Pengaturan Sistem</span>
                </a>
            </div>
        </div>

        <!-- Guide Content -->
        <div class="space-y-8">
            <!-- Dashboard Overview -->
            <div id="dashboard-overview" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-6">
                    <h2 class="text-2xl font-bold">1. Dashboard Overview</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Statistik Utama</h3>
                            <p class="text-gray-600 mb-3">Dashboard menampilkan statistik real-time:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li><strong>Total Mahasiswa:</strong> Jumlah keseluruhan mahasiswa terdaftar</li>
                                <li><strong>Jurusan Aktif:</strong> Jumlah program studi yang memiliki mahasiswa</li>
                                <li><strong>Angkatan Terbaru:</strong> Tahun angkatan mahasiswa terakhir</li>
                                <li><strong>Total Pengguna:</strong> Jumlah user sistem (admin, user, mahasiswa)</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Aksi Cepat</h3>
                            <p class="text-gray-600 mb-3">Tombol-tombol untuk operasi umum:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <i class="fas fa-plus text-green-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Tambah Mahasiswa</p>
                                    <p class="text-sm text-gray-600">Input data mahasiswa baru</p>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <i class="fas fa-file-excel text-blue-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Import Excel</p>
                                    <p class="text-sm text-gray-600">Upload data massal</p>
                                </div>
                                <div class="bg-purple-50 p-4 rounded-lg">
                                    <i class="fas fa-users-cog text-purple-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Kelola Mahasiswa</p>
                                    <p class="text-sm text-gray-600">Edit dan hapus data</p>
                                </div>
                                <div class="bg-orange-50 p-4 rounded-lg">
                                    <i class="fas fa-chart-bar text-orange-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Laporan</p>
                                    <p class="text-sm text-gray-600">Analisis dan statistik</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Management -->
            <div id="student-management" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
                    <h2 class="text-2xl font-bold">2. Manajemen Mahasiswa</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Menambah Mahasiswa Baru</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Klik "Tambah Mahasiswa" di dashboard</li>
                                <li>Isi form dengan data lengkap (nama, NIM, jurusan, angkatan)</li>
                                <li>Upload foto profil (opsional)</li>
                                <li>Klik "Simpan" untuk menyimpan data</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Mengedit Data Mahasiswa</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Buka halaman "Kelola Mahasiswa"</li>
                                <li>Cari mahasiswa yang ingin diedit</li>
                                <li>Klik tombol "Edit" pada baris mahasiswa</li>
                                <li>Lakukan perubahan pada form edit</li>
                                <li>Klik "Simpan Perubahan"</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Menghapus Data Mahasiswa</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Buka halaman "Kelola Mahasiswa"</li>
                                <li>Cari mahasiswa yang ingin dihapus</li>
                                <li>Klik tombol "Hapus" pada baris mahasiswa</li>
                                <li>Konfirmasi penghapusan pada dialog popup</li>
                                <li>Data akan dihapus secara permanen</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk Import -->
            <div id="bulk-import" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6">
                    <h2 class="text-2xl font-bold">3. Import Massal</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Persiapan File Excel</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Unduh template Excel dari halaman import</li>
                                <li>Isi template dengan data mahasiswa</li>
                                <li>Pastikan format data sesuai (NIM unik, format tanggal benar)</li>
                                <li>Simpan file dalam format .xlsx</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Proses Import</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Klik "Import Excel" di dashboard</li>
                                <li>Pilih file Excel yang sudah disiapkan</li>
                                <li>Klik "Upload dan Import"</li>
                                <li>Sistem akan memproses data dan menampilkan hasil</li>
                                <li>Periksa laporan import untuk data yang gagal diimpor</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Validasi Data</h3>
                            <p class="text-gray-600 mb-3">Sistem akan memvalidasi:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Kesamaan NIM (harus unik)</li>
                                <li>Format data (nama, jurusan, angkatan)</li>
                                <li>Kelengkapan data wajib</li>
                                <li>Ukuran file maksimal 10MB</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Management -->
            <div id="user-management" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
                    <h2 class="text-2xl font-bold">4. Manajemen Pengguna</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Role Pengguna</h3>
                            <p class="text-gray-600 mb-3">Sistem memiliki 3 role pengguna:</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-red-50 p-4 rounded-lg">
                                    <i class="fas fa-crown text-red-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Administrator</p>
                                    <p class="text-sm text-gray-600">Akses penuh ke semua fitur</p>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <i class="fas fa-user text-blue-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">User</p>
                                    <p class="text-sm text-gray-600">Akses terbatas untuk melihat data</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <i class="fas fa-user-graduate text-green-500 mb-2"></i>
                                    <p class="font-medium text-gray-800">Mahasiswa</p>
                                    <p class="text-sm text-gray-600">Akses untuk data pribadi</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Mengelola Akun Pengguna</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Akses menu "Kelola Pengguna"</li>
                                <li>Klik "Tambah Pengguna" untuk user baru</li>
                                <li>Isi data lengkap dan tentukan role</li>
                                <li>Gunakan "Edit" untuk mengubah data</li>
                                <li>Gunakan "Nonaktifkan" untuk menonaktifkan akun</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reports & Analytics -->
            <div id="reports-analytics" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6">
                    <h2 class="text-2xl font-bold">5. Laporan & Analitik</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Jenis Laporan</h3>
                            <p class="text-gray-600 mb-3">Sistem menyediakan berbagai laporan:</p>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li><strong>Laporan Mahasiswa:</strong> Data lengkap semua mahasiswa</li>
                                <li><strong>Laporan per Jurusan:</strong> Analisis berdasarkan program studi</li>
                                <li><strong>Laporan per Angkatan:</strong> Statistik berdasarkan tahun masuk</li>
                                <li><strong>Laporan Pengguna:</strong> Daftar semua pengguna sistem</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Export Data</h3>
                            <ol class="list-decimal list-inside space-y-2 text-gray-600">
                                <li>Buka halaman "Laporan & Statistik"</li>
                                <li>Pilih jenis laporan yang diinginkan</li>
                                <li>Klik tombol "Export Excel" atau "Export PDF"</li>
                                <li>File akan terunduh secara otomatis</li>
                            </ol>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Grafik dan Chart</h3>
                            <p class="text-gray-600">Dashboard laporan menampilkan visualisasi data dalam bentuk grafik untuk memudahkan analisis.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings -->
            <div id="system-settings" class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6">
                    <h2 class="text-2xl font-bold">6. Pengaturan Sistem</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Konfigurasi Umum</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li><strong>Informasi Kampus:</strong> Nama, alamat, kontak</li>
                                <li><strong>Pengaturan Email:</strong> SMTP untuk notifikasi</li>
                                <li><strong>Backup Database:</strong> Jadwal backup otomatis</li>
                                <li><strong>Log Aktivitas:</strong> Monitoring aktivitas pengguna</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Keamanan Sistem</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Policy password yang kuat</li>
                                <li>Session timeout otomatis</li>
                                <li>Two-factor authentication</li>
                                <li>IP whitelist untuk akses admin</li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-3">Maintenance</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-600">
                                <li>Regular backup database</li>
                                <li>Update sistem dan security patches</li>
                                <li>Monitoring performa sistem</li>
                                <li>Cleanup file temporary</li>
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
