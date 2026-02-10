@extends('layouts.app')

@section('title', 'Tambah Arsip Usul Musnah')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Tambah Arsip Inaktif Usul Musnah</h4>
    <p class="text-muted mb-0" style="font-size: 0.85rem;">Isi data arsip yang diusulkan untuk dimusnahkan</p>
</div>

@if($errors->any())
<div class="alert alert-danger" style="font-size: 0.85rem;">
    <strong>Periksa kembali isian Anda:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body">
        <form action="{{ route('arsip-usul-musnah.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <x-unit-kerja-select :unitKerja="$unitKerja" />

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nomor Arsip <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_arsip" class="form-control @error('nomor_arsip') is-invalid @enderror"
                                       value="{{ old('nomor_arsip') }}" placeholder="Contoh: 001/2024" required>
                                @error('nomor_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kode Klasifikasi <span class="text-danger">*</span></label>
                                <input type="text" name="kode_klasifikasi" class="form-control @error('kode_klasifikasi') is-invalid @enderror"
                                       value="{{ old('kode_klasifikasi') }}" placeholder="Contoh: KP.04.02" required>
                                @error('kode_klasifikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Uraian Informasi Arsip <span class="text-danger">*</span></label>
                        <textarea name="uraian_informasi_arsip" class="form-control @error('uraian_informasi_arsip') is-invalid @enderror"
                                  rows="3" placeholder="Uraian lengkap informasi arsip" required>{{ old('uraian_informasi_arsip') }}</textarea>
                        @error('uraian_informasi_arsip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kurun Waktu</label>
                                <input type="text" name="kurun_waktu" class="form-control @error('kurun_waktu') is-invalid @enderror"
                                       value="{{ old('kurun_waktu') }}" placeholder="Contoh: 2020 - 2023">
                                @error('kurun_waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                                       value="{{ old('jumlah', 1) }}" min="1" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Dasar Pertimbangan Pemusnahan</label>
                        <textarea name="dasar_pertimbangan_pemusnahan" class="form-control @error('dasar_pertimbangan_pemusnahan') is-invalid @enderror"
                                  rows="3" placeholder="Dasar pertimbangan mengapa arsip diusulkan musnah">{{ old('dasar_pertimbangan_pemusnahan') }}</textarea>
                        @error('dasar_pertimbangan_pemusnahan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tingkat Perkembangan <span class="text-danger">*</span></label>
                                <select name="tingkat_perkembangan" class="form-select @error('tingkat_perkembangan') is-invalid @enderror" required>
                                    <option value="Asli" {{ old('tingkat_perkembangan', 'Asli') == 'Asli' ? 'selected' : '' }}>Asli</option>
                                    <option value="Copy" {{ old('tingkat_perkembangan') == 'Copy' ? 'selected' : '' }}>Copy</option>
                                </select>
                                @error('tingkat_perkembangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kondisi Berkas <span class="text-danger">*</span></label>
                                <select name="kondisi_berkas" class="form-select @error('kondisi_berkas') is-invalid @enderror" required>
                                    <option value="Baik" {{ old('kondisi_berkas', 'Baik') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="Rusak Ringan" {{ old('kondisi_berkas') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="Rusak Berat" {{ old('kondisi_berkas') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                                @error('kondisi_berkas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nomor Definitif Boks</label>
                        <input type="text" name="nomor_definitif_boks" class="form-control @error('nomor_definitif_boks') is-invalid @enderror"
                               value="{{ old('nomor_definitif_boks') }}" placeholder="Contoh: B-001">
                        @error('nomor_definitif_boks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Lokasi Simpan</label>
                        <input type="text" name="lokasi_simpan" class="form-control @error('lokasi_simpan') is-invalid @enderror"
                               value="{{ old('lokasi_simpan') }}" placeholder="Contoh: Rak A, Ruang Arsip Lt. 2">
                        @error('lokasi_simpan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jangka Simpan</label>
                        <input type="text" name="jangka_simpan" class="form-control @error('jangka_simpan') is-invalid @enderror"
                               value="{{ old('jangka_simpan') }}" placeholder="Contoh: 5 Tahun">
                        @error('jangka_simpan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kategori Arsip</label>
                        <input type="text" name="kategori_arsip" class="form-control @error('kategori_arsip') is-invalid @enderror"
                               value="{{ old('kategori_arsip') }}" placeholder="Contoh: Fasilitatif / Substantif">
                        @error('kategori_arsip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Status Usulan <span class="text-danger">*</span></label>
                        <select name="status_usulan" class="form-select @error('status_usulan') is-invalid @enderror" required>
                            <option value="Draft" {{ old('status_usulan', 'Draft') == 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Diusulkan" {{ old('status_usulan') == 'Diusulkan' ? 'selected' : '' }}>Diusulkan</option>
                            <option value="Disetujui" {{ old('status_usulan') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        </select>
                        @error('status_usulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('arsip-usul-musnah.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Simpan Usul Musnah
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
