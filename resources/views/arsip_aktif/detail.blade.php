@extends('layouts.app')

@section('title', "Detail Berkas #$berkas->nomor_berkas")

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Daftar Isi Berkas</h4>
    <p class="text-muted mb-0" style="font-size: 0.85rem;">Tahun {{ $berkas->tahun }} &mdash; {{ $berkas->unitKerja->nama ?? '-' }}</p>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" style="font-size: 0.85rem;">
    {{ session('success') }}
    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Info Header Berkas --}}
<div class="card border-0 rounded-3 shadow-sm mb-4">
    <div class="card-body" style="font-size: 0.85rem;">
        <div class="row g-2">
            <div class="col-sm-6 col-lg-3">
                <span class="text-muted d-block">Nomor Berkas</span>
                <span class="fw-semibold">{{ $berkas->nomor_berkas }}</span>
            </div>
            <div class="col-sm-6 col-lg-3">
                <span class="text-muted d-block">Kode Klasifikasi</span>
                <span class="fw-semibold">{{ $berkas->kode_klasifikasi }}</span>
            </div>
            <div class="col-sm-6 col-lg-3">
                <span class="text-muted d-block">Kurun Waktu</span>
                <span class="fw-semibold">{{ $berkas->kurun_waktu ?? '-' }}</span>
            </div>
            <div class="col-sm-6 col-lg-3">
                <span class="text-muted d-block">Jumlah Berkas</span>
                <span class="fw-semibold">{{ $berkas->jumlah_berkas }}</span>
            </div>
            <div class="col-12 mt-2">
                <span class="text-muted d-block">Uraian Berkas</span>
                <span class="fw-semibold">{{ $berkas->uraian_berkas }}</span>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Daftar Isi Berkas --}}
<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold" style="font-size: 0.9rem;">
            <i class="bi bi-list-ul text-muted"></i> Daftar Isi Berkas
        </span>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahIsi">
            <i class="bi bi-plus-lg"></i> Tambah Isi Berkas
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.83rem;">
                <thead class="table-light text-center">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th style="width: 90px;">Nomor Berkas</th>
                        <th style="width: 90px;">Nomor Item Berkas</th>
                        <th style="width: 100px;">Kode Klasifikasi</th>
                        <th>Uraian Informasi Arsip</th>
                        <th style="width: 120px;">Tanggal</th>
                        <th style="width: 70px;">Jumlah</th>
                        <th style="width: 160px;">Ket. Klasifikasi Keamanan &amp; Akses Arsip</th>
                    </tr>
                    <tr class="text-muted" style="font-size: 0.75rem;">
                        <th class="text-center">(1)</th>
                        <th class="text-center">(2)</th>
                        <th class="text-center">(3)</th>
                        <th class="text-center">(4)</th>
                        <th class="text-center">(5)</th>
                        <th class="text-center">(6)</th>
                        <th class="text-center">(7)</th>
                        <th class="text-center">(8)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berkas->isiBerkas as $i => $isi)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="text-center">{{ $berkas->nomor_berkas }}</td>
                        <td class="text-center">{{ $isi->nomor_item }}</td>
                        <td class="text-center">{{ $isi->kode_klasifikasi }}</td>
                        <td>{{ $isi->uraian_informasi_arsip }}</td>
                        <td class="text-center">{{ $isi->tanggal ? $isi->tanggal->translatedFormat('d F Y') : '-' }}</td>
                        <td class="text-center">{{ $isi->jumlah }}</td>
                        <td class="text-center">
                            @php
                                $badgeClass = match($isi->klasifikasi_keamanan) {
                                    'Terbuka'  => 'bg-success',
                                    'Terbatas' => 'bg-warning text-dark',
                                    'Rahasia'  => 'bg-danger',
                                    default    => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $isi->klasifikasi_keamanan }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-folder2-open" style="font-size: 1.8rem; display: block; opacity: 0.3;"></i>
                            Belum ada isi berkas. Klik tombol <strong>"+ Tambah Isi Berkas"</strong> untuk menambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('arsip-aktif', $berkas->tahun) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berkas
    </a>
</div>

{{-- Modal Tambah Isi Berkas --}}
<div class="modal fade" id="modalTambahIsi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('arsip-aktif.store-isi', $berkas->id) }}" method="POST">
                @csrf
                <div class="modal-header" style="background: #1b7f3b;">
                    <h6 class="modal-title text-white"><i class="bi bi-plus-circle"></i> Tambah Isi Berkas</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Kode Klasifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="kode_klasifikasi" class="form-control"
                               value="{{ old('kode_klasifikasi', $berkas->kode_klasifikasi) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Uraian Informasi Arsip <span class="text-danger">*</span></label>
                        <textarea name="uraian_informasi_arsip" class="form-control" rows="3"
                                  placeholder="Uraian lengkap informasi arsip" required>{{ old('uraian_informasi_arsip') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem;">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', 1) }}" min="1" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold" style="font-size: 0.85rem;">Klasifikasi Keamanan &amp; Akses <span class="text-danger">*</span></label>
                        <select name="klasifikasi_keamanan" class="form-select" required>
                            <option value="Terbuka" {{ old('klasifikasi_keamanan') == 'Terbuka' ? 'selected' : '' }}>Terbuka</option>
                            <option value="Terbatas" {{ old('klasifikasi_keamanan') == 'Terbatas' ? 'selected' : '' }}>Terbatas</option>
                            <option value="Rahasia" {{ old('klasifikasi_keamanan') == 'Rahasia' ? 'selected' : '' }}>Rahasia</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
@push('scripts')
<script>
    var modal = new bootstrap.Modal(document.getElementById('modalTambahIsi'));
    modal.show();
</script>
@endpush
@endif
@endsection
