@extends('layouts.app')

@section('title', 'Manajemen Unit Kerja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Manajemen Unit Kerja</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Kelola unit kerja pada sistem SIKEMBAR</p>
    </div>
    <a href="{{ route('admin.unit-kerja.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Unit Kerja
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" style="font-size: 0.85rem;">
    {{ session('success') }}
    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" style="font-size: 0.85rem;">
    {{ session('error') }}
    <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card border-0 rounded-3 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.82rem;">
                <thead>
                    <tr class="text-center text-white" style="background: #1b7f3b;">
                        <th style="width: 40px;">No</th>
                        <th style="width: 80px;">Kode</th>
                        <th>Nama Unit Kerja</th>
                        <th>Alamat</th>
                        <th style="width: 70px;">User</th>
                        <th style="width: 70px;">Status</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $i => $uk)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="text-center"><code>{{ $uk->kode }}</code></td>
                        <td>{{ $uk->nama }}</td>
                        <td>{{ $uk->alamat ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-info text-dark">{{ $uk->users_count }}</span>
                        </td>
                        <td class="text-center">
                            @if($uk->aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.unit-kerja.edit', $uk) }}" class="btn btn-warning btn-sm py-0 px-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.unit-kerja.destroy', $uk) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus unit kerja {{ $uk->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm py-0 px-1" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data unit kerja.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
