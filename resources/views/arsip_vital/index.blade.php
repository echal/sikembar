@extends('layouts.app')

@section('title', 'Arsip Vital - Jenis Arsip Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Daftar Digitalisasi Arsip Vital</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Jenis Arsip Barang — Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat</p>
    </div>
    <a href="{{ route('arsip-vital.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Data
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" style="font-size: 0.85rem;">
    {{ session('success') }}
    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Filter Pencarian --}}
<div class="card border-0 rounded-3 shadow-sm mb-3">
    <div class="card-body py-3">
        <form action="{{ route('arsip-vital.index') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold mb-1" style="font-size: 0.8rem;">
                        <i class="bi bi-search"></i> Kata Kunci
                    </label>
                    <input type="text" name="keyword" class="form-control form-control-sm"
                           value="{{ request('keyword') }}"
                           placeholder="Cari uraian, jenis arsip, nomor arsip...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1" style="font-size: 0.8rem;">
                        <i class="bi bi-building"></i> Unit Kerja
                    </label>
                    <select name="unit_kerja_id" class="form-select form-select-sm">
                        <option value="">-- Semua Unit Kerja --</option>
                        @foreach($unitKerjaList as $uk)
                            <option value="{{ $uk->id }}" {{ request('unit_kerja_id') == $uk->id ? 'selected' : '' }}>{{ $uk->kode }} — {{ $uk->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1" style="font-size: 0.8rem;">
                        <i class="bi bi-calendar3"></i> Tahun
                    </label>
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($tahunList as $t)
                            <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm w-100">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    @if(request()->hasAny(['keyword', 'unit_kerja_id', 'tahun']))
                        <a href="{{ route('arsip-vital.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-x-circle"></i> Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Info hasil pencarian --}}
@if(request()->hasAny(['keyword', 'unit_kerja_id', 'tahun']))
<div class="alert alert-info py-2 mb-3" style="font-size: 0.82rem;">
    <i class="bi bi-info-circle"></i>
    Menampilkan <strong>{{ $arsip->count() }}</strong> hasil
    @if(request('keyword'))
        untuk pencarian "<strong>{{ request('keyword') }}</strong>"
    @endif
    @if(request('unit_kerja_id'))
        di unit <strong>{{ $unitKerjaList->firstWhere('id', request('unit_kerja_id'))?->nama ?? '-' }}</strong>
    @endif
    @if(request('tahun'))
        tahun <strong>{{ request('tahun') }}</strong>
    @endif
</div>
@endif

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.82rem;">
                <thead>
                    <tr class="text-center text-white" style="background: #1b7f3b;">
                        <th style="width: 40px; vertical-align: middle;">No</th>
                        <th style="vertical-align: middle;">Jenis/Series Arsip dan Uraian Item Series Arsip</th>
                        <th style="width: 100px; vertical-align: middle;">Media Simpan Rekam Arsip</th>
                        <th style="width: 90px; vertical-align: middle;">Media Simpan</th>
                        <th style="width: 55px; vertical-align: middle;">Volume</th>
                        <th style="width: 80px; vertical-align: middle;">Kurun Waktu</th>
                        <th style="width: 100px; vertical-align: middle;">Jangka Simpan</th>
                        <th style="width: 70px; vertical-align: middle;">Status Hukum</th>
                        <th style="width: 100px; vertical-align: middle;">Lokasi Simpan</th>
                        <th style="width: 100px; vertical-align: middle;">Metode Pelindung</th>
                        <th style="width: 90px; vertical-align: middle;">Keterangan</th>
                        <th style="width: 80px; vertical-align: middle;">Dokumen</th>
                    </tr>
                    <tr class="text-center" style="background: #e8f5ed; color: #555; font-size: 0.72rem;">
                        <th>(1)</th>
                        <th>(2)</th>
                        <th>(3)</th>
                        <th>(4)</th>
                        <th>(5)</th>
                        <th>(6)</th>
                        <th>(7)</th>
                        <th>(8)</th>
                        <th>(9)</th>
                        <th>(10)</th>
                        <th>(11)</th>
                        <th>(12)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($arsip as $i => $a)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>
                            {{ $a->jenis_series_arsip }}
                            @if($a->nomor_arsip)
                                <br><small class="text-muted">No: {{ $a->nomor_arsip }}</small>
                            @endif
                            @if($a->uraian)
                                <br><small class="text-muted">{{ $a->uraian }}</small>
                            @endif
                        </td>
                        <td class="text-center">{{ $a->media_simpan_rekam ?? '-' }}</td>
                        <td class="text-center">{{ $a->media_simpan ?? '-' }}</td>
                        <td class="text-center">{{ $a->volume }}</td>
                        <td class="text-center">{{ $a->kurun_waktu ?? ($a->tahun ?? '-') }}</td>
                        <td class="text-center">{{ $a->jangka_simpan ?? '-' }}</td>
                        <td class="text-center">
                            @if($a->status_hukum === 'Asli')
                                <span class="badge bg-primary">Asli</span>
                            @else
                                <span class="badge bg-secondary">Salinan</span>
                            @endif
                        </td>
                        <td>{{ $a->lokasi_simpan ?? '-' }}</td>
                        <td class="text-center">
                            @php
                                $metodeBadge = match($a->metode_pelindung) {
                                    'Lemari Besi Tahan Api' => 'bg-danger',
                                    'Brankas'               => 'bg-warning text-dark',
                                    'Digital'               => 'bg-info text-dark',
                                    default                 => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $metodeBadge }}">{{ $a->metode_pelindung ?? '-' }}</span>
                        </td>
                        <td>{{ $a->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            @php
                                $docLink = $a->link_dokumen ?? $a->dokumen_url;
                            @endphp
                            @if($docLink)
                                <a href="{{ $docLink }}" target="_blank" class="btn btn-outline-success btn-sm" style="font-size: 0.75rem;">
                                    <i class="bi bi-link-45deg"></i> Buka
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">
                            @if(request()->hasAny(['keyword', 'unit_kerja_id', 'tahun']))
                                <i class="bi bi-search" style="font-size: 2rem; display: block; opacity: 0.3;"></i>
                                Tidak ditemukan data arsip vital yang sesuai filter.
                                <br>
                                <a href="{{ route('arsip-vital.index') }}" class="btn btn-outline-secondary btn-sm mt-2">
                                    <i class="bi bi-x-circle"></i> Reset Filter
                                </a>
                            @else
                                <i class="bi bi-inbox" style="font-size: 2rem; display: block; opacity: 0.3;"></i>
                                Belum ada data arsip vital.
                                <br>
                                <a href="{{ route('arsip-vital.create') }}" class="btn btn-success btn-sm mt-2">
                                    <i class="bi bi-plus-lg"></i> Tambah Data Pertama
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Jumlah data --}}
@if($arsip->count() > 0)
<div class="text-end mt-2" style="font-size: 0.78rem; color: #888;">
    Total: {{ $arsip->count() }} data arsip vital
</div>
@endif
@endsection
