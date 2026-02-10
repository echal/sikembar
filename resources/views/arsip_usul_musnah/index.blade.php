@extends('layouts.app')

@section('title', 'Arsip Inaktif - Usul Musnah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Daftar Arsip Inaktif Usul Musnah</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Kantor Wilayah Kementerian Agama Provinsi Sulawesi Barat</p>
    </div>
    <a href="{{ route('arsip-usul-musnah.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Data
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
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.82rem;">
                <thead>
                    <tr class="text-center text-white" style="background: #1b7f3b;">
                        <th rowspan="2" style="width: 40px; vertical-align: middle;">No</th>
                        <th rowspan="2" style="width: 100px; vertical-align: middle;">Unit Pengolah</th>
                        <th rowspan="2" style="width: 90px; vertical-align: middle;">Nomor Arsip</th>
                        <th rowspan="2" style="width: 70px; vertical-align: middle;">Kode Klasifikasi</th>
                        <th rowspan="2" style="vertical-align: middle;">Uraian Informasi Arsip</th>
                        <th rowspan="2" style="width: 90px; vertical-align: middle;">Kurun Waktu</th>
                        <th rowspan="2" style="width: 70px; vertical-align: middle;">Tingkat Perkembangan</th>
                        <th rowspan="2" style="width: 50px; vertical-align: middle;">Jumlah</th>
                        <th colspan="3" style="border-bottom: 2px solid rgba(255,255,255,0.3);">Keterangan</th>
                        <th rowspan="2" style="width: 80px; vertical-align: middle;">Status</th>
                    </tr>
                    <tr class="text-center text-white" style="background: #1b7f3b;">
                        <th style="width: 80px;">Kondisi Berkas</th>
                        <th style="width: 80px;">No. Definitif Boks</th>
                        <th style="width: 80px;">Lokasi Simpan</th>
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
                        <td>{{ $a->unitKerja->nama ?? '-' }}</td>
                        <td class="text-center">{{ $a->nomor_arsip }}</td>
                        <td class="text-center">{{ $a->kode_klasifikasi }}</td>
                        <td>{{ $a->uraian_informasi_arsip }}</td>
                        <td class="text-center">{{ $a->kurun_waktu ?? '-' }}</td>
                        <td class="text-center">
                            @if($a->tingkat_perkembangan === 'Asli')
                                <span class="badge bg-primary">Asli</span>
                            @else
                                <span class="badge bg-secondary">Copy</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $a->jumlah }}</td>
                        <td class="text-center">
                            @php
                                $kondisiBadge = match($a->kondisi_berkas) {
                                    'Baik'         => 'bg-success',
                                    'Rusak Ringan' => 'bg-warning text-dark',
                                    'Rusak Berat'  => 'bg-danger',
                                    default        => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $kondisiBadge }}">{{ $a->kondisi_berkas }}</span>
                        </td>
                        <td class="text-center">{{ $a->nomor_definitif_boks ?? '-' }}</td>
                        <td class="text-center">{{ $a->lokasi_simpan ?? '-' }}</td>
                        <td class="text-center">
                            @php
                                $statusBadge = match($a->status_usulan) {
                                    'Draft'      => 'bg-secondary',
                                    'Diusulkan'  => 'bg-warning text-dark',
                                    'Disetujui'  => 'bg-success',
                                    default      => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }}">{{ $a->status_usulan }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">
                            <i class="bi bi-inbox" style="font-size: 2rem; display: block; opacity: 0.3;"></i>
                            Belum ada data arsip usul musnah.
                            <br>
                            <a href="{{ route('arsip-usul-musnah.create') }}" class="btn btn-success btn-sm mt-2">
                                <i class="bi bi-plus-lg"></i> Tambah Data Pertama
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
