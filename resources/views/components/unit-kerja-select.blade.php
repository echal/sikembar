@props(['unitKerja', 'selected' => null, 'label' => 'Unit Pengolah', 'required' => true])

<div class="mb-3">
    <label class="form-label fw-semibold" style="font-size: 0.85rem;">{{ $label }} @if($required)<span class="text-danger">*</span>@endif</label>
    <select name="unit_kerja_id" class="form-select @error('unit_kerja_id') is-invalid @enderror" {{ $required ? 'required' : '' }}>
        <option value="">-- Pilih {{ $label }} --</option>
        @foreach($unitKerja as $unit)
            <option value="{{ $unit->id }}"
                {{ old('unit_kerja_id', $selected ?? auth()->user()->unit_kerja_id) == $unit->id ? 'selected' : '' }}>
                {{ $unit->kode }} — {{ $unit->nama }}
            </option>
        @endforeach
    </select>
    @error('unit_kerja_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
