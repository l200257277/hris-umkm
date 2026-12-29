@csrf
<div>
    <x-input-label for="nama" value="Nama" />
    <x-text-input id="nama" name="nama" class="block w-full mt-1" :value="old('nama', $leaveType->nama ?? '')" />
    <x-input-error :messages="$errors->get('nama')" class="mt-1" />
</div>
<div>
    <x-input-label for="kuota_hari" value="Kuota (hari)" />
    <x-text-input id="kuota_hari" name="kuota_hari" type="number" class="block w-full mt-1"
        :value="old('kuota_hari', $leaveType->kuota_hari ?? '')" />
    <x-input-error :messages="$errors->get('kuota_hari')" class="mt-1" />
</div>
<x-primary-button>Simpan</x-primary-button>
<a href="{{ route('admin.jenis-cuti.index') }}" class="ml-3 underline">Batal</a>