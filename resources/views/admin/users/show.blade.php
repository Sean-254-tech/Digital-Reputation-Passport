@extends('layouts.app')
@section('title', $user->name . ' — Admin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('admin.users.index') }}"
               class="btn btn-outline-secondary btn-sm">
                Back
            </a>
            <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
            <span class="badge bg-{{
                $user->role === 'admin'
                ? 'danger'
                : ($user->role === 'employer'
                   ? 'warning text-dark'
                   : 'success') }}">
                {{ $user->role }}
            </span>
            <span class="badge bg-{{
                $user->status === 'active'
                ? 'success'
                : ($user->status === 'suspended'
                   ? 'danger'
                   : 'secondary') }}">
                {{ $user->status }}
            </span>
        </div>

        {{-- Account Details --}}
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                Account Details
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="small text-muted">Email</div>
                        <div>{{ $user->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Phone</div>
                        <div>{{ $user->phone ?? 'Not provided' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">
                            Phone Verified
                        </div>
                        <div>
                            {{ $user->isVerified()
                               ? 'Yes' : 'No' }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Joined</div>
                        <div>
                            {{ $user->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Worker Profile Details --}}
        @if($user->isWorker() && $user->workerProfile)
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                Worker Profile
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="small text-muted">Trust Score</div>
                        <div class="fs-4 fw-bold text-success">
                            {{ number_format(
                               $user->workerProfile->trust_score, 1) }}
                            <span class="fs-6 text-muted">/100</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Trust Level</div>
                        <div>
                            {{ $user->workerProfile->trust_level }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Category</div>
                        <div>
                            {{ ucfirst(str_replace('_', ' ',
                               $user->workerProfile->work_category
                               ?? 'Not set')) }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted">Location</div>
                        <div>
                            {{ $user->workerProfile->location
                               ?? 'Not set' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Admin Actions --}}
        <div class="card">
            <div class="card-header fw-semibold">Actions</div>
            <div class="card-body d-flex gap-2 flex-wrap">

                @if($user->status !== 'suspended')
                <form action="{{ route('admin.users.suspend', $user) }}"
                      method="POST">
                    @csrf
                    <button class="btn btn-danger"
                            onclick="return confirm(
                                'Are you sure you want to suspend
                                 this user?')">
                        Suspend Account
                    </button>
                </form>
                @else
                <form action="{{ route('admin.users.activate', $user) }}"
                      method="POST">
                    @csrf
                    <button class="btn btn-success">
                        Activate Account
                    </button>
                </form>
                @endif

                @if($user->isWorker() && $user->workerProfile)
                <a href="{{ route('passport.public',
                           $user->workerProfile->passport_token) }}"
                   class="btn btn-outline-success"
                   target="_blank">
                    View Passport
                </a>
                @endif

                <form action="{{ route('admin.users.destroy', $user) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger"
                            onclick="return confirm(
                                'Delete this account permanently?')">
                        Delete Account
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

@endsection