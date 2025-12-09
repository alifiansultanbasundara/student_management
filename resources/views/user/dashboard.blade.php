@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, #3b82f6 2px, transparent 2px), radial-gradient(circle at 75% 75%, #8b5cf6 2px, transparent 2px); background-size: 50px 50px;"></div>
    </div>

    <div class="container mx-auto px-6 py-8 relative z-10">
        <!-- Welcome Header -->
        <div class="mb-16">
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-r from-blue-500 via-purple-600 to-indigo-600 rounded-full mb-8 shadow-2xl relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full blur-lg opacity-50"></div>
                    <i class="fas fa-user-graduate text-4xl text-white relative z-10"></i>
                </div>
                <h1 class="text-5xl font-extrabold text-gray-900 dark:text-white mb-6 tracking-tight">
                    Selamat Datang, <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 animate-pulse">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed font-medium">
                    Akses informasi mahasiswa yang dikelola oleh administrator dengan mudah dan aman
                </p>
                <div class="mt-6 flex justify-center">
                    <div class="w-32 h-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full"></div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Total Mahasiswa</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $students->count() }}</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-chart-line text-green-500 mr-2"></i>
                        <span class="text-green-600 dark:text-green-400 font-medium">Data terupdate</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Jurusan Aktif</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $students->pluck('jurusan')->unique()->count() }}</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-graduation-cap text-2xl text-white"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-university text-blue-500 mr-2"></i>
                        <span class="text-blue-600 dark:text-blue-400 font-medium">Beragam program studi</span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 transform hover:scale-105 transition-all duration-300 border border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Angkatan Terbaru</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $students->max('angkatan') ?? 'N/A' }}</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-calendar-alt text-2xl text-white"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock text-orange-500 mr-2"></i>
                        <span class="text-orange-600 dark:text-orange-400 font-medium">Mahasiswa aktif</span>
                    </div>
                </div>
            </div>
        </div>



        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-10 mb-16 border border-gray-100 dark:border-gray-700 backdrop-blur-sm bg-opacity-95 dark:bg-opacity-95 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-transparent opacity-30 dark:from-gray-700 dark:to-transparent"></div>
            <div class="relative z-10">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
                    <p class="text-gray-600 dark:text-gray-300 text-lg">Akses fitur utama dengan satu klik</p>
                    <div class="mt-4 flex justify-center">
                        <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full"></div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <a href="{{ route('user.students.index') }}"
                       class="group bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:from-blue-600 hover:via-blue-700 hover:to-blue-800 text-white p-8 rounded-2xl transition-all duration-500 transform hover:scale-105 hover:-translate-y-1 hover:shadow-2xl relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white to-transparent opacity-0 group-hover:opacity-10 transition-opacity duration-500"></div>
                        <div class="relative z-10 flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold mb-3">Daftar Mahasiswa</h3>
                                <p class="text-blue-100 text-sm opacity-90">Lihat semua data mahasiswa</p>
                            </div>
                            <div class="w-14 h-14 bg-white bg-opacity-20 rounded-xl flex items-center justify-center group-hover:bg-opacity-30 group-hover:scale-110 transition-all duration-300">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('user.help') }}"
                       class="group bg-gradient-to-r from-cyan-100 to-blue-200 dark:from-cyan-700 dark:to-blue-600 text-cyan-700 dark:text-cyan-300 p-8 rounded-2xl hover:scale-105 hover:-translate-y-1 transition-all duration-500 border border-cyan-200 dark:border-cyan-600">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold mb-3">Bantuan</h3>
                                <p class="text-cyan-600 dark:text-cyan-400 text-sm opacity-90">Panduan penggunaan & Petunjuk lengkap aplikasi</p>
                            </div>
                            <div class="w-14 h-14 bg-cyan-300 dark:bg-cyan-500 rounded-xl flex items-center justify-center group-hover:bg-cyan-400 dark:group-hover:bg-cyan-400 group-hover:scale-110 transition-all duration-300">
                                <i class="fas fa-question-circle text-2xl"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Students -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-blue-800 text-white p-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold">Mahasiswa Terbaru</h2>
                        <p class="opacity-90 mt-2 text-lg">
                            {{ $students->count() }} mahasiswa terdaftar dalam sistem
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-chart-bar text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if($students->count() === 0)
                <div class="p-16 text-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-4xl text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Data Mahasiswa</h3>
                    <p class="text-gray-600 dark:text-gray-300 max-w-md mx-auto">
                        Administrator belum menambahkan data mahasiswa ke dalam sistem. Silakan hubungi admin untuk informasi lebih lanjut.
                    </p>
                </div>
            @else
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach($students->take(6) as $student)
                        <div class="bg-gradient-to-br from-white to-gray-50 dark:from-gray-700 dark:to-gray-600 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 border border-gray-100 dark:border-gray-600">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                    Aktif
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $student->nama }}</h3>
                            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                <div class="flex items-center">
                                    <i class="fas fa-hashtag w-4 h-4 mr-2 text-gray-400"></i>
                                    <span class="font-mono">{{ $student->nim }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-graduation-cap w-4 h-4 mr-2 text-gray-400"></i>
                                    <span>{{ $student->jurusan }}</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-calendar w-4 h-4 mr-2 text-gray-400"></i>
                                    <span>Angkatan {{ $student->angkatan }}</span>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-500">
                                <a href="{{ route('user.students.show', $student) }}"
                                   class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium transition-colors">
                                    <i class="fas fa-eye mr-2"></i>
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if($students->count() > 6)
                    <div class="text-center">
                        <a href="{{ route('user.students.index') }}"
                           class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                            <i class="fas fa-arrow-right mr-3"></i>
                            Lihat Semua Mahasiswa
                            <span class="ml-2 bg-white bg-opacity-20 px-2 py-1 rounded-lg text-sm">
                                {{ $students->count() }}
                            </span>
                        </a>
                    </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
