@extends('layouts.app')
@section('title', 'My Dashboard — Digital Reputation Passport')

@section('content')

<div class="row mb-4">
    <div class="col">
        <h4 class="fw-bold mb-0">
            Welcome back, {{ auth()->user()->name }}
        </h4>
        <p class="text-muted">
            Here is how your reputation is looking today.
        </p>
    </div>
</div>

<div class="row g-4">

    {{-- Trust Score Card --}}
    <div class="col-md-4">
        <div class="card h-100 text-center passport-card">
            <div class="card-body py-4">
                <p class="text-muted mb-1 small text-uppercase fw-semibold">
                    Trust Score
                </p>
                <div class="trust-score-badge">
                    {{ number_format($worker->trust_score, 1) }}
                    <span class="out-of">/100</span>
                </div>
                <span class="badge bg-warning text-dark fs-6 mt-2">
                    {{ $worker->trust_level }} Level
                </span>
                <hr>
                <div class="row text-center small">
                    <div class="col">
                        <div class="fw-bold text-success">
                            {{ $worker->trustScore->review_count ?? 0 }}
                        </div>
                        <div class="text-muted">Reviews</div>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-success">
                            {{ $worker->trustScore->credential_count ?? 0 }}
                        </div>
                        <div class="text-muted">Credentials</div>
                    </div>
                    <div class="col">
                        <div class="fw-bold text-success">
                            {{ $worker->jobs_completed }}
                        </div>
                        <div class="text-muted">Jobs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Score Breakdown --}}
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                Score Breakdown
            </div>
            <div class="card-body">
                @if($worker->trustScore)
                    @foreach($worker->trustScore->components as $component => $value)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-capitalize fw-semibold">
                                {{ $component }}
                            </span>
                            <span class="text-muted small">
                                {{ number_format($value, 1) }} pts
                            </span>
                        </div>
                        <div class="progress" style="height: 10px">
                            <div class="progress-bar"
                                 style="width: {{ $value }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-3">
                        No score yet. Share your passport link
                        to start getting reviews.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                Quick Actions
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('worker.passport') }}"
                   class="list-group-item list-group-item-action">
                    View My Passport
                </a>
                <a href="{{ $worker->passport_url }}"
                   class="list-group-item list-group-item-action"
                   target="_blank">
                    Share Public Link
                </a>
                <a href="{{ route('worker.profile.edit') }}"
                   class="list-group-item list-group-item-action">
                    Edit Profile
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Reviews --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header fw-semibold">
                Recent Reviews
            </div>
            <div class="card-body">
                @forelse($reviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between
                                align-items-start">
                        <div>
                            <strong>
                                {{ $review->employer->user->name ?? 'Employer' }}
                            </strong>
                            <span class="badge bg-light text-dark ms-2">
                                {{ $review->job_type }}
                            </span>
                        </div>
                        <small class="text-muted">
                            {{ $review->created_at->diffForHumans() }}
                        </small>
                    </div>

                    {{-- Individual question scores --}}
                    @if($review->scores->count())
                    <div class="mt-2 mb-2">
                        @foreach($review->scores as $score)
                        <span class="badge bg-success me-1">
                            {{ $score->criterion->label ?? 'Score' }}:
                            {{ $score->score }}/10
                        </span>
                        @endforeach
                    </div>
                    @endif

                    @if($review->body)
                    <p class="mb-0 text-muted small">
                        "{{ $review->body }}"
                    </p>
                    @endif
                </div>
                @empty
                <p class="text-muted text-center py-3">
                    No reviews yet. Share your passport link with
                    employers to start building your reputation.
                </p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection