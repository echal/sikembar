@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold" style="color: #1b7f3b;">Dashboard</h4>
    <p class="text-muted mb-0" style="font-size: 0.88rem;">
        Selamat datang, <strong>{{ $user->name }}</strong>
        @if($user->unitKerja)
            &mdash; {{ $user->unitKerja->nama }}
        @endif
    </p>
</div>

{{-- ── Statistik Cards ── --}}
<div class="row g-3 mb-4">
    @foreach($stats as $stat)
    <div class="col-sm-6 col-xl-3">
        <a href="{{ $stat['link'] }}" class="text-decoration-none">
            <div class="card border-0 rounded-3 shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width: 56px; height: 56px; background: {{ $stat['bg'] }}; color: {{ $stat['color'] }}; flex-shrink: 0;">
                        <i class="bi {{ $stat['icon'] }}" style="font-size: 1.6rem;"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-3" style="color: {{ $stat['color'] }}; line-height: 1.1;">
                            {{ number_format($stat['count']) }}
                        </div>
                        <div class="text-muted" style="font-size: 0.78rem;">{{ $stat['title'] }}</div>
                        @if($stat['tren'] > 0)
                            <span class="badge mt-1" style="background: {{ $stat['bg'] }}; color: {{ $stat['color'] }}; font-size: 0.68rem;">
                                <i class="bi bi-arrow-up-short"></i>+{{ $stat['tren'] }} bulan ini
                            </span>
                        @endif
                    </div>
                </div>
                <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: {{ $stat['color'] }};"></div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- ── Aktivitas Terbaru ── --}}
    <div class="col-lg-8">
        <div class="card border-0 rounded-3 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-semibold" style="font-size: 0.9rem;">
                    <i class="bi bi-clock-history" style="color: #1b7f3b;"></i> Aktivitas Terbaru
                </span>
                <span class="badge bg-light text-muted" style="font-size: 0.72rem;">10 terakhir</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0" style="font-size: 0.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 36px;" class="text-center">#</th>
                            <th>Keterangan</th>
                            <th style="width: 100px;">Pengguna</th>
                            <th style="width: 130px;">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitas as $i => $log)
                        <tr>
                            <td class="text-center text-muted">{{ $i + 1 }}</td>
                            <td>
                                @php
                                    $aksiColors = [
                                        'tambah' => 'success',
                                        'ubah'   => 'warning',
                                        'hapus'  => 'danger',
                                        'login'  => 'info',
                                        'logout' => 'secondary',
                                    ];
                                    $badgeColor = $aksiColors[$log->aksi] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $badgeColor }} me-1" style="font-size: 0.68rem;">{{ $log->aksi }}</span>
                                {{ $log->keterangan }}
                            </td>
                            <td class="text-muted">{{ $log->user_name }}</td>
                            <td class="text-muted">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 1.5rem;"></i>
                                <div class="mt-1">Belum ada aktivitas tercatat.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Quick Access --}}
        @if($user->canManageArsip())
        <div class="card border-0 rounded-3 shadow-sm mt-3">
            <div class="card-header bg-white border-bottom fw-semibold" style="font-size: 0.9rem;">
                <i class="bi bi-lightning" style="color: #1b7f3b;"></i> Aksi Cepat
            </div>
            <div class="card-body p-2">
                <div class="d-grid gap-2">
                    <a href="{{ route('arsip-aktif.create', ['tahun' => date('Y')]) }}" class="btn btn-outline-success btn-sm text-start">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Arsip Aktif
                    </a>
                    <a href="{{ route('arsip-inaktif.create') }}" class="btn btn-outline-warning btn-sm text-start">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Arsip Inaktif
                    </a>
                    <a href="{{ route('arsip-vital.create') }}" class="btn btn-outline-danger btn-sm text-start">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Arsip Vital
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
