<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Jenis Cuti</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-xl mx-auto px-6">
            <form method="POST" action="{{ route('admin.jenis-cuti.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                @include('admin.jenis-cuti._form')
            </form>
        </div>
    </div>
</x-app-layout>