@extends('layouts.app')
@section('title', 'Manage Users — Digital Reputation Passport Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manage Users</h4>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="q"
                           class="form-control"
                           placeholder="Search by name or email..."
                           value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All Roles</option>
                        <option value="worker"
                            {{ request('role') === 'worker'
                               ? 'selected' : '' }}>
                            Worker
                        </option>
                        <option value="employer"
                            {{ request('role') === 'employer'
                               ? 'selected' : '' }}>
                            Employer
                        </option>
                        <option value="admin"
                            {{ request('role') === 'admin'
                               ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active"
                            {{ request('status') === 'active'
                               ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="pending"
                            {{ request('status') === 'pending'
                               ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="suspended"
                            {{ request('status') === 'suspended'
                               ? 'selected' : '' }}>
                            Suspended
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-success w-100">
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Users Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td class="small">{{ $user->email }}</td>
                    <td class="small">{{ $user->phone }}</td>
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
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="btn btn-sm btn-outline-secondary">
                                View
                            </a>
                            @if($user->status !== 'suspended')
                            <form action="{{ route(
                                      'admin.users.suspend', $user) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm(
                                            'Suspend this user?')">
                                    Suspend
                                </button>
                            </form>
                            @else
                            <form action="{{ route(
                                      'admin.users.activate', $user) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">
                                    Activate
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7"
                        class="text-center text-muted py-4">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $users->appends(request()->query())->links() }}
</div>

@endsection