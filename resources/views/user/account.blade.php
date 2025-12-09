@extends('layouts.app')

@section('title', 'Kelola Informasi Akun - Student Management System')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Kelola Informasi Akun</h1>
                    <p class="text-gray-600">Kelola keamanan dan pengaturan akun Anda</p>
                </div>
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-cog text-2xl text-green-500"></i>
                </div>
            </div>
        </div>



        <!-- Password Change -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6">
                <h2 class="text-2xl font-bold">Ubah Kata Sandi</h2>
            </div>

            <div class="p-8">
                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Kata Sandi Saat Ini
                        </label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-green-500 focus:outline-none transition-colors"
                            placeholder="Masukkan kata sandi saat ini"
                            required
                        />
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Kata Sandi Baru
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-green-500 focus:outline-none transition-colors"
                            placeholder="Masukkan kata sandi baru"
                            required
                        />
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Kata sandi harus minimal 8 karakter dan mengandung kombinasi huruf, angka, dan simbol.
                        </p>
                    </div>

                    <!-- Confirm New Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-green-500 focus:outline-none transition-colors"
                            placeholder="Konfirmasi kata sandi baru"
                            required
                        />
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button
                            type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm"
                        >
                            <i class="fas fa-key"></i>
                            Ubah Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Settings -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
                <h2 class="text-2xl font-bold">Pengaturan Keamanan</h2>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <!-- Two-Factor Authentication -->
                    <div class="flex items-center justify-between p-6 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-shield-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Autentikasi Dua Faktor (2FA)</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">Tambahkan lapisan keamanan ekstra untuk akun Anda</p>
                            </div>
                        </div>
                        <a href="{{ route('two-factor.show') }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 text-sm font-medium">
                            Kelola 2FA
                        </a>
                    </div>

                    <!-- Login Sessions -->
                    <div class="flex items-center justify-between p-6 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-desktop text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Sesi Login</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">Kelola perangkat yang sedang login ke akun Anda</p>
                            </div>
                        </div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">1 perangkat aktif</span>
                    </div>

                    <!-- Login History -->
                    <div class="flex items-center justify-between p-6 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-history text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Riwayat Login</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">Lihat aktivitas login terbaru akun Anda</p>
                            </div>
                        </div>
                        <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 text-sm font-medium">
                            Lihat Riwayat
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Preferences -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6">
                <h2 class="text-2xl font-bold">Preferensi Akun</h2>
            </div>

            <div class="p-8">
                <div class="space-y-6">
                    <!-- Email Notifications -->
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Notifikasi Email</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">Terima notifikasi penting via email</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 dark:peer-focus:ring-purple-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-purple-600"></div>
                        </label>
                    </div>

                    <!-- Language -->
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Bahasa</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">Pilih bahasa yang digunakan dalam aplikasi</p>
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:outline-none">
                            <option value="id">Bahasa Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </div>

                    <!-- Timezone -->
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Zona Waktu</h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">Sesuaikan zona waktu untuk tampilan tanggal</p>
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:outline-none">
                            <option value="Asia/Jakarta">WIB (UTC+7)</option>
                            <option value="Asia/Makassar">WITA (UTC+8)</option>
                            <option value="Asia/Jayapura">WIT (UTC+9)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Statistics -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-6">
                <h2 class="text-2xl font-bold">Statistik Akun</h2>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-100 dark:bg-indigo-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-alt text-2xl text-indigo-500"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ Auth::user()->created_at->diffInDays() }}</h3>
                        <p class="text-gray-600 dark:text-gray-300">Hari Bergabung</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-clock text-2xl text-green-500"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ Auth::user()->updated_at->diffForHumans() }}</h3>
                        <p class="text-gray-600 dark:text-gray-300">Terakhir Aktif</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-shield-alt text-2xl text-blue-500"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'User' }}</h3>
                        <p class="text-gray-600 dark:text-gray-300">Level Akses</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
@if(session('status') === 'password-updated')
    Swal.fire({
        title: 'Berhasil!',
        text: 'Kata sandi Anda telah diperbarui.',
        icon: 'success',
        timer: 3000,
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
        color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
    });
@endif

@if(session('success'))
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        timer: 3000,
        showConfirmButton: false,
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
        color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
    });
@endif
</script>
@endpush
@endsection
