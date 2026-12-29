<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Jenis Cuti</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                @if (session('sukses'))
                    <p class="mb-4 text-green-600">{{ session('sukses') }}</p>
                @endif
                @if (session('gagal'))
                    <p class="mb-4 text-red-600">{{ session('gagal') }}</p>
                @endif
                <a href="{{ route('admin.jenis-cuti.create') }}" class="inline-block mb-4 underline">+ Tambah Jenis Cuti</a>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">ID</th>
                            <th>Nama</th>
                            <th>Kuota (hari)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jenisCuti as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->id }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kuota_hari }}</td>
                                <td class="flex gap-3 py-2">
                                    <a href="{{ route('admin.jenis-cuti.edit', $item) }}" class="underline">Ubah</a>
                                    <form method="POST" action="{{ route('admin.jenis-cuti.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus jenis cuti ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="underline text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $jenisCuti->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>