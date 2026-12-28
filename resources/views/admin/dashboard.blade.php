<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard Admin</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                Selamat datang, {{ auth()->user()->name }}.
                <a href="{{ route('admin.karyawan.index') }}" class="block mt-4 underline">Kelola Karyawan</a>
                <a href="{{ route('admin.jenis-cuti.index') }}" class="block mt-2 underline">Kelola Jenis Cuti</a>
                <a href="{{ route('admin.cuti.index') }}" class="block mt-2 underline">Persetujuan Cuti</a>
            </div>
        </div>
    </div>
</x-app-layout>