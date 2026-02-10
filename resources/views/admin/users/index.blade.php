@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #1b7f3b;">Manajemen User</h4>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Kelola pengguna sistem SIKEMBAR</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-person-plus"></i> Tambah User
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
                        <th style="width: 40px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 110px;">Role</th>
                        <th>Unit Kerja</th>
                        <th style="width: 70px;">Status</th>
                        <th style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $u)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td class="text-center">
                            @php
                                $roleBadge = match($u->role) {
                                    'super_admin' => 'bg-danger',
                                    'admin_unit'  => 'bg-primary',
                                    'operator'    => 'bg-warning text-dark',
                                    'viewer'      => 'bg-secondary',
                                    default       => 'bg-secondary',
                                };
                                $roleLabel = str_replace('_', ' ', ucwords($u->role, '_'));
                            @endphp
                            <span class="badge {{ $roleBadge }}">{{ $roleLabel }}</span>
                        </td>
                        <td>{{ $u->unitKerja->nama ?? '-' }}</td>
                        <td class="text-center">
                            @if($u->status)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline-primary btn-sm" style="font-size: 0.75rem;">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
