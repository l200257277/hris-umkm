<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Data Karyawan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                @if (session('sukses'))
                    <p class="mb-4 text-green-600">{{ session('sukses') }}</p>
                @endif

                @if (session('gagal'))
                    <p class="mb-4 text-red-600">{{ session('gagal') }}</p>
                @endif

                <a href="{{ route('admin.karyawan.create') }}" class="inline-block mb-4 underline">+ Tambah Karyawan</a>
                <form method="GET" class="mb-4 flex gap-2">
                    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email" class="border-gray-300 rounded-md">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Cari</button>
                </form>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Jabatan</th>
                            <th>Tanggal Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($karyawan as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ ucfirst($item->role) }}</td>
                                <td>{{ $item->jabatan }}</td>
                                <td>{{ $item->tanggal_masuk }}</td>
                                <td class="flex gap-3 py-2">
                                    <a href="{{ route('admin.karyawan.edit', $item) }}" class="underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.karyawan.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus karyawan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="underline text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-4">Data tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $karyawan->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>