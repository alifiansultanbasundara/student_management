@extends('layouts.app')

@section('title', 'Riwayat Login - Student Management System')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Riwayat Login</h1>
                    <p class="text-gray-600">Lihat aktivitas login terbaru akun Anda</p>
                </div>
                <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-history text-2xl text-orange-500"></i>
                </div>
            </div>
        </div>

        <!-- Login History Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6">
                <h2 class="text-2xl font-bold">Aktivitas Login</h2>
            </div>

            <div class="p-8">
                @if(count($loginHistory) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="text-left border-b border-gray-200">
                                    <th class="pb-4 font-semibold text-gray-800">Tanggal & Waktu</th>
                                    <th class="pb-4 font-semibold text-gray-800">Alamat IP</th>
                                    <th class="pb-4 font-semibold text-gray-800">Perangkat</th>
                                    <th class="pb-4 font-semibold text-gray-800">Lokasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($loginHistory as $login)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 text-gray-900">{{ $login['date'] }}</td>
                                    <td class="py-4 text-gray-600">{{ $login['ip_address'] }}</td>
                                    <td class="py-4 text-gray-600 max-w-xs truncate" title="{{ $login['user_agent'] }}">
                                        {{ Str::limit($login['user_agent'], 50) }}
                                    </td>
                                    <td class="py-4 text-gray-600">{{ $login['location'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-history text-4xl text-gray-400"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Riwayat Login</h3>
                        <p class="text-gray-600">Riwayat login akan muncul setelah Anda login beberapa kali.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('user.account') }}"
               class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-xl transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Pengaturan Akun
            </a>
        </div>
    </div>
</div>
@endsection
