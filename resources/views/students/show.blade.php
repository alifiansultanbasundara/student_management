@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Detail Mahasiswa</h1>
                    <p class="text-gray-600">Informasi lengkap data mahasiswa</p>
                </div>
                <div class="flex gap-3">
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.students.edit', $student) }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600 transition-colors flex items-center gap-2">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    @endif
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.index') : route('user.students.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded-xl hover:bg-gray-600 transition-colors flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Student Details -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6">
                <div class="flex items-center gap-4">
                    @if($student->profile_image)
                        <img src="{{ asset('storage/' . $student->profile_image) }}" alt="Profile Image" class="w-20 h-20 rounded-full object-cover border-2 border-white">
                    @else
                        <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-3xl"></i>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold">{{ $student->nama }}</h2>
                        <p class="text-blue-100">{{ $student->nim }}</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">
                            <i class="fas fa-user-circle mr-2 text-blue-500"></i>
                            Informasi Personal
                        </h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-blue-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                                    <p class="font-semibold text-gray-800">{{ $student->nama }}</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-hashtag text-green-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">NIM</p>
                                    <p class="font-semibold text-gray-800 font-mono">{{ $student->nim }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">
                            <i class="fas fa-graduation-cap mr-2 text-purple-500"></i>
                            Informasi Akademik
                        </h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-book text-purple-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Jurusan</p>
                                    <p class="font-semibold text-gray-800">{{ $student->jurusan }}</p>
                                </div>
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-calendar text-orange-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Angkatan</p>
                                    <p class="font-semibold text-gray-800">{{ $student->angkatan }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.edit', $student) : route('user.students.edit', $student) }}"
                           class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition-colors flex items-center gap-2">
                            <i class="fas fa-edit"></i>
                            Edit Data
                        </a>

                        @if(Auth::user()->role === 'admin')
                        <button onclick="confirmDelete({{ $student->id }})"
                                class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition-colors flex items-center gap-2">
                            <i class="fas fa-trash"></i>
                            Hapus Data
                        </button>
                        @endif

                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.index') : route('user.students.index') }}"
                           class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors flex items-center gap-2">
                            <i class="fas fa-list"></i>
                            Daftar Mahasiswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(studentId) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data mahasiswa akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteStudent(studentId);
        }
    });
}

function deleteStudent(studentId) {
    fetch(`/admin/students/${studentId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: data.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '{{ Auth::user()->role === 'admin' ? route('admin.students.index') : route('user.students.index') }}';
            });
        }
    });
}
</script>
@endpush
@endsection