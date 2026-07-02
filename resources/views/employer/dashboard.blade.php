@extends('layouts.app')
@section('title', 'Employer Dashboard — Digital Reputation Passport')

@section('content')

<div class="row mb-4">
    <div class="col">
        <h4 class="fw-bold mb-0">
            Welcome, {{ auth()->user()->name }}
        </h4>
        <p class="text-muted">Manage your workers and reviews</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('employer.search') }}"
           class="btn btn-success">
            Find Workers
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Recent Reviews --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-semibold">
                Reviews You Have Written
            </div>
            <div class="card-body">
                @forelse($recentReviews as $review)
                <div class="d-flex justify-content-between
                            align-items-center border-bottom pb-2 mb-2">
                    <div>
                        <strong>
                            {{ $review->worker->user->name ?? 'Worker' }}
                        </strong>
                        <div class="small text-muted">
                            {{ $review->job_type }}
                        </div>
                    </div>
                    <div class="text-muted small">
                        {{ $review->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-3">
                    You have not written any reviews yet.
                    <a href="{{ route('employer.search') }}">
                        Find a worker
                    </a>
                    to get started.
                </p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Credentials --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-semibold">
                Credentials You Have Issued
            </div>
            <div class="card-body">
                @forelse($recentCredentials as $credential)
                <div class="d-flex justify-content-between
                            align-items-center border-bottom pb-2 mb-2">
                    <div>
                        <strong>
                            {{ $credential->worker->user->name ?? 'Worker' }}
                        </strong>
                        <div class="small text-muted">
                            {{ $credential->title }}
                        </div>
                    </div>
                    <span class="badge bg-{{
                        $credential->status === 'active'
                        ? 'success' : 'danger' }}">
                        {{ $credential->status }}
                    </span>
                </div>
                @empty
                <p class="text-muted text-center py-3">
                    No credentials issued yet.
                </p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection