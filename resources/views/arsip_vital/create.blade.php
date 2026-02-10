@extends('layouts.app')

@section('title', 'Tambah Arsip Vital')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Tambah Arsip Vital</h4>
    <p class="text-muted mb-0" style="font-size: 0.85rem;">Isi data digitalisasi arsip vital jenis arsip barang</p>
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
        <form action="{{ route('arsip-vital.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nama Instansi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_instansi" class="form-control @error('nama_instansi') is-invalid @enderror"
                               value="{{ old('nama_instansi', 'Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat') }}" required>
                        @error('nama_instansi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <x-unit-kerja-select :unitKerja="$unitKerja" label="Unit Kerja" />

                    <div class="row g-3">
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Nomor Arsip</label>
                                <input type="text" name="nomor_arsip" class="form-control @error('nomor_arsip') is-invalid @enderror"
                                       value="{{ old('nomor_arsip') }}" placeholder="Contoh: 001">
                                @error('nomor_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jenis Arsip</label>
                                <input type="text" name="jenis_arsip" class="form-control @error('jenis_arsip') is-invalid @enderror"
                                       value="{{ old('jenis_arsip') }}" placeholder="Contoh: Sertifikat">
                                @error('jenis_arsip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tahun</label>
                                <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                       value="{{ old('tahun') }}" placeholder="2024" min="1900" max="2099">
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Uraian</label>
                        <textarea name="uraian" class="form-control @error('uraian') is-invalid @enderror"
                                  rows="2" placeholder="Uraian singkat arsip untuk pencarian">{{ old('uraian') }}</textarea>
                        @error('uraian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jenis / Series Arsip & Uraian Item Series Arsip <span class="text-danger">*</span></label>
                        <textarea name="jenis_series_arsip" class="form-control @error('jenis_series_arsip') is-invalid @enderror"
                                  rows="3" placeholder="Contoh: 1 Sertifikat Tanah Gedung Kanwil / 22.217 M2 / 31.05.03.01.4.00.34" required>{{ old('jenis_series_arsip') }}</textarea>
                        @error('jenis_series_arsip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Media Simpan Rekam Arsip</label>
                                <select name="media_simpan_rekam" class="form-select @error('media_simpan_rekam') is-invalid @enderror">
                                    <option value="">-- Pilih --</option>
                                    <option value="Plastik/Kertas" {{ old('media_simpan_rekam') == 'Plastik/Kertas' ? 'selected' : '' }}>Plastik/Kertas</option>
                                    <option value="Kertas" {{ old('media_simpan_rekam') == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                                    <option value="Digital" {{ old('media_simpan_rekam') == 'Digital' ? 'selected' : '' }}>Digital</option>
                                    <option value="Mikrofilm" {{ old('media_simpan_rekam') == 'Mikrofilm' ? 'selected' : '' }}>Mikrofilm</option>
                                </select>
                                @error('media_simpan_rekam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Media Simpan</label>
                                <select name="media_simpan" class="form-select @error('media_simpan') is-invalid @enderror">
                                    <option value="">-- Pilih --</option>
                                    <option value="Plastik/Kertas" {{ old('media_simpan') == 'Plastik/Kertas' ? 'selected' : '' }}>Plastik/Kertas</option>
                                    <option value="Kertas" {{ old('media_simpan') == 'Kertas' ? 'selected' : '' }}>Kertas</option>
                                    <option value="Digital" {{ old('media_simpan') == 'Digital' ? 'selected' : '' }}>Digital</option>
                                    <option value="Mikrofilm" {{ old('media_simpan') == 'Mikrofilm' ? 'selected' : '' }}>Mikrofilm</option>
                                </select>
                                @error('media_simpan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Volume <span class="text-danger">*</span></label>
                                <input type="number" name="volume" class="form-control @error('volume') is-invalid @enderror"
                                       value="{{ old('volume', 1) }}" min="1" required>
                                @error('volume')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kurun Waktu</label>
                                <input type="text" name="kurun_waktu" class="form-control @error('kurun_waktu') is-invalid @enderror"
                                       value="{{ old('kurun_waktu') }}" placeholder="Contoh: 2016">
                                @error('kurun_waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jangka Simpan</label>
                        <input type="text" name="jangka_simpan" class="form-control @error('jangka_simpan') is-invalid @enderror"
                               value="{{ old('jangka_simpan') }}" placeholder="Contoh: Selama Masih Milik Kanwil">
                        @error('jangka_simpan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Status Hukum <span class="text-danger">*</span></label>
                        <select name="status_hukum" class="form-select @error('status_hukum') is-invalid @enderror" required>
                            <option value="Asli" {{ old('status_hukum', 'Asli') == 'Asli' ? 'selected' : '' }}>Asli</option>
                            <option value="Salinan" {{ old('status_hukum') == 'Salinan' ? 'selected' : '' }}>Salinan</option>
                        </select>
                        @error('status_hukum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Lokasi Simpan</label>
                        <input type="text" name="lokasi_simpan" class="form-control @error('lokasi_simpan') is-invalid @enderror"
                               value="{{ old('lokasi_simpan') }}" placeholder="Contoh: Bagian Tata Usaha">
                        @error('lokasi_simpan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Metode Pelindung</label>
                        <select name="metode_pelindung" class="form-select @error('metode_pelindung') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="Lemari Besi Tahan Api" {{ old('metode_pelindung') == 'Lemari Besi Tahan Api' ? 'selected' : '' }}>Lemari Besi Tahan Api</option>
                            <option value="Brankas" {{ old('metode_pelindung') == 'Brankas' ? 'selected' : '' }}>Brankas</option>
                            <option value="Digital" {{ old('metode_pelindung') == 'Digital' ? 'selected' : '' }}>Digital</option>
                        </select>
                        @error('metode_pelindung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                               value="{{ old('keterangan') }}" placeholder="Contoh: Tanah / IMB">
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Dokumen (URL Google Drive / PDF)</label>
                        <input type="url" name="dokumen_url" class="form-control @error('dokumen_url') is-invalid @enderror"
                               value="{{ old('dokumen_url') }}" placeholder="https://drive.google.com/open?id=...">
                        <small class="text-muted">Masukkan link Google Drive atau URL dokumen PDF</small>
                        @error('dokumen_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Link Dokumen Tambahan</label>
                        <input type="url" name="link_dokumen" class="form-control @error('link_dokumen') is-invalid @enderror"
                               value="{{ old('link_dokumen') }}" placeholder="URL dokumen tambahan (opsional)">
                        @error('link_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between">
                <a href="{{ route('arsip-vital.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Simpan Arsip Vital
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
