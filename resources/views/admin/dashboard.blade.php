@extends('layouts.app')
@section('title', 'Admin Dashboard — Digital Reputation Passport')

@section('content')

<h4 class="fw-bold mb-4">Admin Dashboard</h4>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-success">
                    {{ $stats['total_users'] }}
                </div>
                <div class="small text-muted">Total Users</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-success">
                    {{ $stats['total_workers'] }}
                </div>
                <div class="small text-muted">Workers</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-primary">
                    {{ $stats['total_reviews'] }}
                </div>
                <div class="small text-muted">Reviews</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-info">
                    {{ $stats['total_credentials'] }}
                </div>
                <div class="small text-muted">Credentials</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-warning">
                    {{ $stats['pending_users'] }}
                </div>
                <div class="small text-muted">Pending</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-3 fw-bold text-danger">
                    {{ $stats['suspended_users'] }}
                </div>
                <div class="small text-muted">Suspended</div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Users --}}
<div class="card">
    <div class="card-header fw-semibold d-flex justify-content-between">
        <span>Recent Registrations</span>
        <a href="{{ route('admin.users.index') }}"
           class="btn btn-sm btn-outline-success">
            View All
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentUsers as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td class="text-muted small">{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-{{
                            $user->role === 'admin'
                            ? 'danger'
                            : ($user->role === 'employer'
                               ? 'warning text-dark'
                               : 'success') }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{
                            $user->status === 'active'
                            ? 'success'
                            : ($user->status === 'suspended'
                               ? 'danger'
                               : 'secondary') }}">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td class="small text-muted">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="btn btn-sm btn-outline-secondary">
                            View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection