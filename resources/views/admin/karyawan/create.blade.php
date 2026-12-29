<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Karyawan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-xl mx-auto px-6">
            <form method="POST" action="{{ route('admin.karyawan.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                @csrf

                @foreach ([
                    'name' => ['Nama', 'text'],
                    'email' => ['Email', 'email'],
                    'jabatan' => ['Jabatan', 'text'],
                    'tanggal_masuk' => ['Tanggal Masuk', 'date'],
                    'password' => ['Password Awal', 'password'],
                    'password_confirmation' => ['Ulangi Password', 'password'],
                ] as $field => [$label, $type])
                    <div>
                        <x-input-label :for="$field" :value="$label" />
                        <x-text-input :id="$field" :name="$field" :type="$type" class="block w-full mt-1"
                            :value="$type === 'password' ? '' : old($field)" />
                        <x-input-error :messages="$errors->get($field)" class="mt-1" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="role" value="Peran" />
                    <select id="role" name="role" class="block w-full mt-1 border-gray-300 rounded-md">
                        <option value="karyawan" @selected(old('role') === 'karyawan')>Karyawan</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1" />
                </div>

                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('admin.karyawan.index') }}" class="ml-3 underline">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>