@extends('layouts.app')

@section('title', "Arsip Aktif - Tahun $tahun")

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Daftar Berkas Tahun {{ $tahun }}</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Arsip aktif unit pengolah</p>
    </div>
    <a href="{{ route('arsip-aktif.create', $tahun) }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Berkas
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" style="font-size: 0.85rem;">
    {{ session('success') }}
    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Nomor Berkas</th>
                        <th>Kode Klasifikasi</th>
                        <th>Uraian Berkas</th>
                        <th>Unit Pengolah</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-center">Isi</th>
                        <th style="width: 100px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berkas as $i => $b)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $b->nomor_berkas }}</td>
                        <td>{{ $b->kode_klasifikasi }}</td>
                        <td>{{ Str::limit($b->uraian_berkas, 60) }}</td>
                        <td>{{ $b->unitKerja->nama ?? '-' }}</td>
                        <td class="text-center">{{ $b->jumlah_berkas }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $b->isi_berkas_count }} item</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('arsip-aktif.detail', $b->id) }}" class="btn btn-outline-success btn-sm" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 2rem; display: block; opacity: 0.3;"></i>
                            Belum ada data berkas untuk tahun {{ $tahun }}.
                            <br>
                            <a href="{{ route('arsip-aktif.create', $tahun) }}" class="btn btn-success btn-sm mt-2">
                                <i class="bi bi-plus-lg"></i> Tambah Berkas Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
