<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard Karyawan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                @foreach ($ringkasan as $judul => $jumlah)
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <p class="text-gray-500">{{ $judul }}</p>
                        <p class="text-3xl font-semibold">{{ $jumlah }}</p>
                    </div>
                @endforeach
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6">
                Selamat datang, {{ auth()->user()->name }}.
                <a href="{{ route('karyawan.cuti.index') }}" class="block mt-4 underline">Pengajuan Cuti</a>
            </div>
        </div>
    </div>
</x-app-layout>