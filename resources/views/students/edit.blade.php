@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="p-6">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Edit Data Mahasiswa</h1>
            <p class="text-gray-600 dark:text-gray-400">Ubah data mahasiswa: <span class="font-semibold">{{ $student->nama }}</span></p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ Auth::user()->role === 'admin' ? route('admin.students.update', $student) : route('user.students.update', $student) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-user mr-2 text-primary-500"></i>Nama Lengkap
                        </label>
                        <input type="text" name="nama" value="{{ old('nama', $student->nama) }}"
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors"
                               placeholder="Masukkan nama lengkap" required>
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-hashtag mr-2 text-primary-500"></i>NIM
                        </label>
                        <input type="text" name="nim" value="{{ old('nim', $student->nim) }}"
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors"
                               placeholder="Masukkan NIM" required>
                        @error('nim')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-book mr-2 text-primary-500"></i>Jurusan
                        </label>
                        <select name="jurusan"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors" required>
                            <option value="">Pilih jurusan</option>
                            @foreach($jurusanOptions as $jurusan)
                                <option value="{{ $jurusan }}" {{ old('jurusan', $student->jurusan) == $jurusan ? 'selected' : '' }}>
                                    {{ $jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jurusan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-calendar mr-2 text-primary-500"></i>Angkatan
                        </label>
                        <select name="angkatan"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors" required>
                            <option value="">Pilih angkatan</option>
                            @foreach($angkatanOptions as $angkatan)
                                <option value="{{ $angkatan }}" {{ old('angkatan', $student->angkatan) == $angkatan ? 'selected' : '' }}>
                                    {{ $angkatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('angkatan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-image mr-2 text-primary-500"></i>Foto Profil
                        </label>
                        @if($student->profile_image)
                            <div class="mb-4">
                                <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Current Profile Image" class="w-20 h-20 rounded-full object-cover border-2 border-gray-300">
                                <p class="text-sm text-gray-500 mt-2">Gambar saat ini</p>
                            </div>
                        @endif
                        <input type="file" name="profile_image" accept="image/*"
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Format: JPG, PNG, GIF. Maksimal 2MB. Biarkan kosong jika tidak ingin mengubah.</p>
                        @error('profile_image')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <button type="submit"
                            class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white px-8 py-3 rounded-xl hover:from-primary-600 hover:to-secondary-600 transition-all duration-200 flex items-center gap-2 shadow-sm">
                        <i class="fas fa-save"></i>
                        Update Data
                    </button>
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.index') : route('user.students.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-xl transition-colors flex items-center gap-2">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
