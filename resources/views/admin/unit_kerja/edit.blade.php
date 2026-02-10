@extends('layouts.app')

@section('title', 'Edit Unit Kerja')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Edit Unit Kerja</h4>
</div>

@if($errors->any())
<div class="alert alert-danger" style="font-size: 0.85rem;">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.unit-kerja.update', $unit_kerja) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                               value="{{ old('kode', $unit_kerja->kode) }}" placeholder="Contoh: TU" required>
                        @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nama Unit Kerja <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $unit_kerja->nama) }}" placeholder="Contoh: Bagian Tata Usaha" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Alamat</label>
                        <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                               value="{{ old('alamat', $unit_kerja->alamat) }}" placeholder="Alamat kantor (opsional)">
                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Status <span class="text-danger">*</span></label>
                        <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                            <option value="1" {{ old('aktif', $unit_kerja->aktif) == true ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('aktif', $unit_kerja->aktif) == false && old('aktif', $unit_kerja->aktif) !== null ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.unit-kerja.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
