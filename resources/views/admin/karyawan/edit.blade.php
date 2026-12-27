<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Karyawan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-xl mx-auto px-6">
            <form method="POST" action="{{ route('admin.karyawan.update', $karyawan) }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
                @csrf
                @method('PUT')

                @foreach ([
                    'name' => ['Nama', 'text'],
                    'email' => ['Email', 'email'],
                    'jabatan' => ['Jabatan', 'text'],
                    'tanggal_masuk' => ['Tanggal Masuk', 'date'],
                    'password' => ['Password Baru (kosongkan jika tidak diganti)', 'password'],
                    'password_confirmation' => ['Ulangi Password Baru', 'password'],
                ] as $field => [$label, $type])
                    <div>
                        <x-input-label :for="$field" :value="$label" />
                        <x-text-input :id="$field" :name="$field" :type="$type" class="block w-full mt-1"
                            :value="$type === 'password' ? '' : old($field, $karyawan->$field)" />
                        <x-input-error :messages="$errors->get($field)" class="mt-1" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="role" value="Peran" />
                    <select id="role" name="role" class="block w-full mt-1 border-gray-300 rounded-md">
                        <option value="karyawan" @selected(old('role', $karyawan->role) === 'karyawan')>Karyawan</option>
                        <option value="admin" @selected(old('role', $karyawan->role) === 'admin')>Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1" />
                </div>

                <x-primary-button>Simpan Perubahan</x-primary-button>
                <a href="{{ route('admin.karyawan.index') }}" class="ml-3 underline">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>