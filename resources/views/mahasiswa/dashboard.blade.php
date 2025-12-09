@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Dashboard Mahasiswa</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Selamat datang, {{ Auth::user()->name }}</p>
            </div>
            <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white p-4 rounded-xl shadow-lg">
                <div class="text-sm opacity-90">Mahasiswa</div>
                <div class="text-lg font-bold">{{ Auth::user()->email }}</div>
            </div>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white p-8 rounded-xl shadow-lg mb-8">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang di Sistem Akademik</h2>
        <p class="text-lg opacity-90">Kelola data akademik Anda dengan mudah dan efisien</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-primary-500 text-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-user text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Profil Saya</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Lihat dan edit profil Anda</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-accent-500 text-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Mata Kuliah</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Lihat jadwal dan nilai</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-secondary-500 text-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Nilai Akademik</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Pantau performa akademik</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Announcements or News -->
    <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-4">Pengumuman</h2>
        <div class="space-y-4">
            <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border-l-4 border-blue-500">
                <h3 class="font-medium text-blue-900 dark:text-blue-100">Pendaftaran Semester Baru</h3>
                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">Pendaftaran semester baru telah dibuka. Segera lakukan pendaftaran untuk menghindari keterlambatan.</p>
            </div>
            <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border-l-4 border-green-500">
                <h3 class="font-medium text-green-900 dark:text-green-100">Update Sistem</h3>
                <p class="text-sm text-green-700 dark:text-green-300 mt-1">Sistem akademik telah diperbarui dengan fitur-fitur terbaru untuk memudahkan akses data Anda.</p>
            </div>
        </div>
    </div>
</div>
@endsection
