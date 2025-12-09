@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Daftar Mahasiswa</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">{{ Auth::user()->role === 'admin' ? 'Kelola data mahasiswa dengan mudah dan efisien' : 'Lihat data mahasiswa yang dikelola oleh admin' }}</p>
            </div>
            <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white p-4 rounded-xl shadow-lg">
                <div class="text-2xl font-bold">{{ $students->total() }}</div>
                <div class="text-sm opacity-90">Total Mahasiswa</div>
            </div>
        </div>
    </div>

    <!-- Search and Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
            <form method="GET" action="{{ Auth::user()->role === 'admin' ? route('admin.students.index') : route('user.students.index') }}" class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari berdasarkan nama, NIM, jurusan..."
                    value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:outline-none transition-colors"
                />
            </form>
            <div class="flex gap-3">
                @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.students.create') }}"
                   class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-3 rounded-xl transition-colors duration-200 flex items-center gap-2 shadow-sm">
                    <i class="fas fa-plus w-4 h-4"></i>
                    Tambah Mahasiswa
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 bg-gradient-to-r from-primary-500 to-secondary-500 text-white">
            <h2 class="text-xl font-bold">Data Mahasiswa</h2>
            <p class="opacity-90 mt-1 text-sm">
                {{ $students->count() }} dari {{ $students->total() }} mahasiswa
            </p>
        </div>

        @if($students->count() === 0)
            <div class="p-12 text-center">
                <i class="fas fa-users text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400 text-lg">Tidak ada data mahasiswa ditemukan</p>
                <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">Coba ubah kata kunci pencarian atau tambah mahasiswa baru</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">NIM</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Jurusan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Angkatan</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($students as $index => $student)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $students->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-gray-100">{{ $student->nama }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-700 dark:text-gray-300 font-mono text-sm">{{ $student->nim }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-secondary-100 dark:bg-secondary-900 text-secondary-800 dark:text-secondary-200">
                                    {{ $student->jurusan }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-accent-100 dark:bg-accent-900 text-accent-800 dark:text-accent-200">
                                    {{ $student->angkatan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.show', $student) : route('user.students.show', $student) }}"
                                       class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm"
                                       title="Lihat detail">
                                        <i class="fas fa-eye"></i>
                                        <span class="hidden sm:inline">Lihat</span>
                                    </a>
                                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.students.edit', $student) : route('user.students.edit', $student) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm"
                                       title="Edit mahasiswa">
                                        <i class="fas fa-edit"></i>
                                        <span class="hidden sm:inline">Edit</span>
                                    </a>
                                    @if(Auth::user()->role === 'admin')
                                    <button onclick="confirmDelete({{ $student->id }})"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2 text-sm"
                                            title="Hapus mahasiswa">
                                        <i class="fas fa-trash"></i>
                                        <span class="hidden sm:inline">Hapus</span>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                {{ $students->links() }}
            </div>
        @endif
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
        cancelButtonText: 'Batal',
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
        color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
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
                showConfirmButton: false,
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message,
                icon: 'error',
                background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan saat menghapus data',
            icon: 'error',
            background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
            color: document.documentElement.classList.contains('dark') ? '#f9fafb' : '#111827'
        });
    });
}

// Show success message if exists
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
