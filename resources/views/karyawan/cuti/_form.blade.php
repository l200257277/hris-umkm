@csrf
<div>
    <x-input-label for="leave_type_id" value="Jenis Cuti" />
    <select id="leave_type_id" name="leave_type_id" class="block w-full mt-1 border-gray-300 rounded-md">
        @foreach ($jenisCuti as $jenis)
            <option value="{{ $jenis->id }}" @selected(old('leave_type_id', $leaveRequest->leave_type_id ?? '') == $jenis->id)>
                {{ $jenis->nama }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('leave_type_id')" class="mt-1" />
    <p id="info-kuota" class="mt-1 text-sm text-gray-500"></p>
    <script>
        fetch('{{ url('/api/jenis-cuti') }}')
            .then(response => response.json())
            .then(data => {
                const pilihan = document.getElementById('leave_type_id');
                const info = document.getElementById('info-kuota');

                function tampilkanKuota() {
                    const jenis = data.find(item => item.id == pilihan.value);
                    info.textContent = jenis ? 'Kuota: ' + jenis.kuota_hari + ' hari per tahun' : '';
                }

                pilihan.addEventListener('change', tampilkanKuota);
                tampilkanKuota();
            });
    </script>
</div>
@foreach (['tanggal_mulai' => 'Tanggal Mulai', 'tanggal_selesai' => 'Tanggal Selesai'] as $field => $label)
    <div>
        <x-input-label :for="$field" :value="$label" />
        <x-text-input :id="$field" :name="$field" type="date" class="block w-full mt-1"
            :value="old($field, isset($leaveRequest) ? $leaveRequest->$field->format('Y-m-d') : '')" />
        <x-input-error :messages="$errors->get($field)" class="mt-1" />
    </div>
@endforeach
<div>
    <x-input-label for="alasan" value="Alasan" />
    <textarea id="alasan" name="alasan" rows="3" class="block w-full mt-1 border-gray-300 rounded-md">{{ old('alasan', $leaveRequest->alasan ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('alasan')" class="mt-1" />
</div>
<x-primary-button>Kirim</x-primary-button>
<a href="{{ route('karyawan.cuti.index') }}" class="ml-3 underline">Batal</a>