<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Persetujuan Cuti</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow-sm rounded-lg p-6 overflow-x-auto">
                @if (session('sukses'))
                    <p class="mb-4 text-green-600">{{ session('sukses') }}</p>
                @endif
                @if (session('gagal'))
                    <p class="mb-4 text-red-600">{{ session('gagal') }}</p>
                @endif
                <x-input-error :messages="$errors->get('catatan_admin')" class="mb-4" />

                <form method="GET" class="mb-4 flex gap-2">
                    <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama" class="border-gray-300 rounded-md">
                    <select name="status" class="border-gray-300 rounded-md">
                        <option value="">Semua status</option>
                        @foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $pilihan)
                            <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Cari</button>
                </form>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Nama</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Sisa</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Tindakan / Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->user->name }}</td>
                                <td>{{ $item->leaveType->nama }}</td>
                                <td>{{ $item->tanggal_mulai->format('d-m-Y') }} s.d. {{ $item->tanggal_selesai->format('d-m-Y') }}</td>
                                <td>{{ $item->jumlah_hari }}</td>
                                <td>{{ $item->user->sisaCuti($item->leaveType, $item->tanggal_mulai->year) }}</td>
                                <td>{{ $item->alasan }}</td>
                                <td>{{ $item->status }}</td>
                                <td class="py-2">
                                    @if ($item->status === 'Menunggu')
                                        <form method="POST" action="{{ route('admin.cuti.setujui', $item) }}" class="flex gap-2 items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_admin" placeholder="Catatan" class="border-gray-300 rounded-md">
                                            <button class="underline text-green-600">Setujui</button>
                                            <button formaction="{{ route('admin.cuti.tolak', $item) }}" class="underline text-red-600">Tolak</button>
                                        </form>
                                    @else
                                        {{ $item->catatan_admin ?? '-' }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-4">Tidak ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $pengajuan->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>