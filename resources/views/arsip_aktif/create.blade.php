@extends('layouts.app')

@section('title', "Tambah Berkas - Tahun $tahun")

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Tambah Daftar Berkas</h4>
    <p class="text-muted mb-0" style="font-size: 0.85rem;">Tahun {{ $tahun }} &mdash; Isi data berkas sesuai format kearsipan</p>
</div>

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body">
        <form action="{{ route('arsip-aktif.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tahun" value="{{ $tahun }}">

            <div class="row g-3">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tahun</label>
                        <input type="text" class="form-control" value="{{ $tahun }}" readonly style="background: #f0f0f0;">
                    </div>
                    <x-unit-kerja-select :unitKerja="$unitKerja" />
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="kode_klasifikasi" class="form-control @error('kode_klasifikasi') is-invalid @enderror"
                               value="{{ old('kode_klasifikasi') }}" placeholder="Contoh: KS.00" required>
                        @error('kode_klasifikasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nomor Berkas <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_berkas" class="form-control @error('nomor_berkas') is-invalid @enderror"
                               value="{{ old('nomor_berkas') }}" placeholder="Contoh: 1" required>
                        @error('nomor_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Uraian Berkas <span class="text-danger">*</span></label>
                        <textarea name="uraian_berkas" class="form-control @error('uraian_berkas') is-invalid @enderror"
                                  rows="3" placeholder="Uraian singkat isi berkas" required>{{ old('uraian_berkas') }}</textarea>
                        @error('uraian_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kurun Waktu</label>
                        <input type="text" name="kurun_waktu" class="form-control @error('kurun_waktu') is-invalid @enderror"
                               value="{{ old('kurun_waktu') }}" placeholder="Contoh: Januari - Desember {{ $tahun }}">
                        @error('kurun_waktu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jumlah Berkas <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_berkas" class="form-control @error('jumlah_berkas') is-invalid @enderror"
                               value="{{ old('jumlah_berkas', 1) }}" min="1" required>
                        @error('jumlah_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Keterangan</label>
                        <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                                  rows="2" placeholder="Opsional">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('arsip-aktif', $tahun) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Simpan &amp; Lanjut Isi Berkas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
