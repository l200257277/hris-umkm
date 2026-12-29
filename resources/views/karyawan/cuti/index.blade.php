<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Pengajuan Cuti Saya</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                @if (session('sukses'))
                    <p class="mb-4 text-green-600">{{ session('sukses') }}</p>
                @endif
                <p class="mb-4">
                    Sisa cuti {{ now()->year }}:
                    @foreach ($jenisCuti as $jenis)
                        <span class="mr-4">{{ $jenis->nama }}: <strong>{{ auth()->user()->sisaCuti($jenis, now()->year) }}</strong> hari</span>
                    @endforeach
                </p>
                <a href="{{ route('karyawan.cuti.create') }}" class="inline-block mb-4 underline">+ Ajukan Cuti</a>

                <form method="GET" class="mb-4 flex gap-2">
                    <select name="status" class="border-gray-300 rounded-md">
                        <option value="">Semua status</option>
                        @foreach (['Menunggu', 'Disetujui', 'Ditolak'] as $pilihan)
                            <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Filter</button>
                </form>

                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Jenis</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Hari</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->leaveType->nama }}</td>
                                <td>{{ $item->tanggal_mulai->format('d-m-Y') }}</td>
                                <td>{{ $item->tanggal_selesai->format('d-m-Y') }}</td>
                                <td>{{ $item->jumlah_hari }}</td>
                                <td>{{ $item->alasan }}</td>
                                <td>{{ $item->status }}</td>
                                <td>{{ $item->catatan_admin ?? '-' }}</td>
                                <td>
                                    @if ($item->status === 'Menunggu')
                                        <div class="flex gap-3">
                                            <a href="{{ route('karyawan.cuti.edit', $item) }}" class="underline">Ubah</a>
                                            <form method="POST" action="{{ route('karyawan.cuti.destroy', $item) }}"
                                                  onsubmit="return confirm('Batalkan pengajuan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="underline text-red-600">Batalkan</button>
                                            </form>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-4">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $pengajuan->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>