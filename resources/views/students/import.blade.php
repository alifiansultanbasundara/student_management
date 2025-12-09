@extends('layouts.app')

@section('title', 'Import Mahasiswa')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Import Data Mahasiswa</h1>
            <p class="text-gray-600">Upload file Excel untuk menambahkan data mahasiswa secara massal</p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- File Upload Area -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-file-excel mr-2 text-green-600"></i>File Excel
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors"
                         ondragover="event.preventDefault();"
                         ondrop="handleDrop(event)">
                        <div class="mb-4">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                        </div>
                        <p class="text-gray-600 mb-2">Drag & drop file Excel di sini atau klik untuk memilih</p>
                        <input type="file" name="file" id="file" accept=".xlsx,.xls"
                               class="hidden" onchange="handleFileSelect(event)">
                        <label for="file" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 cursor-pointer inline-block">
                            <i class="fas fa-folder-open mr-2"></i>Pilih File
                        </label>
                        <p class="text-sm text-gray-500 mt-2" id="file-name">Belum ada file dipilih</p>
                    </div>
                </div>

                <!-- Template Download -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-download text-blue-600 mr-3"></i>
                        <div>
                            <p class="font-medium text-blue-800">Template Excel</p>
                            <p class="text-sm text-blue-600">Download template untuk format yang benar</p>
                        </div>
                        <a href="{{ asset('template/students_template.xlsx') }}" download
                           class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                            <i class="fas fa-download mr-2"></i>Download
                        </a>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                    <h4 class="font-medium text-yellow-800 mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Persyaratan File Excel:
                    </h4>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• File harus berformat .xlsx atau .xls</li>
                        <li>• Baris pertama harus berisi header: nama, nim, jurusan, angkatan</li>
                        <li>• NIM harus unik, data duplikat akan dilewati</li>
                        <li>• Maksimal ukuran file 2MB</li>
                    </ul>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-8 py-3 rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-200 flex items-center gap-2">
                        <i class="fas fa-upload"></i>
                        Import Data
                    </button>
                    <a href="{{ route('admin.students.index') }}"
                       class="bg-gray-500 text-white px-8 py-3 rounded-xl hover:bg-gray-600 transition-colors flex items-center gap-2">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function handleDrop(event) {
    event.preventDefault();
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        const input = document.getElementById('file');
        input.files = files;
        updateFileName(file);
    }
}

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        updateFileName(file);
    }
}

function updateFileName(file) {
    const fileNameElement = document.getElementById('file-name');
    fileNameElement.textContent = file.name;
    fileNameElement.classList.add('text-green-600', 'font-medium');
}

// Show success message if exists
@if(session('success'))
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        timer: 5000,
        showConfirmButton: false
    });
@endif
</script>
@endpush
@endsection
