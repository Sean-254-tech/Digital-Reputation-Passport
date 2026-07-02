@extends('layouts.app')
@section('title', ($worker->user->name ?? 'Worker') . ' — Reputation Passport')

@section('content')

<div class="row g-4">

    {{-- Profile Header --}}
    <div class="col-12">
        <div class="card passport-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3">

                    {{-- Avatar --}}
                    @if($worker->avatar)
                        <img src="{{ Storage::url($worker->avatar) }}"
                             class="rounded-circle"
                             width="80" height="80"
                             style="object-fit:cover">
                    @else
                        <div class="avatar-circle avatar-circle-lg">
                            {{ strtoupper(substr(
                               $worker->user->name ?? 'W', 0, 1)) }}
                        </div>
                    @endif

                    <div class="flex-grow-1">
                        <h3 class="fw-bold mb-0">
                            {{ $worker->user->name ?? 'Worker' }}
                        </h3>
                        <p class="text-muted mb-1">
                            {{ ucfirst(str_replace(
                               '_', ' ', $worker->work_category)) }}
                            @if($worker->location)
                                &middot; {{ $worker->location }}
                            @endif
                        </p>
                        @if($worker->bio)
                            <p class="mb-0 small">{{ $worker->bio }}</p>
                        @endif
                    </div>

                    {{-- Trust Score --}}
                    <div class="text-center flex-shrink-0">
                        <div class="trust-score-badge">
                            {{ number_format($worker->trust_score, 1) }}
                        </div>
                        <div class="small text-muted">Trust Score</div>
                        <span class="badge bg-warning text-dark">
                            {{ $worker->trust_level }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Reviews --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header fw-semibold">
                Reviews ({{ $worker->reviews->count() }})
            </div>
            <div class="card-body">
                @forelse($worker->reviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between">
                        <strong>
                            {{ $review->employer->user->name ?? 'Employer' }}
                        </strong>
                        <small class="text-muted">
                            {{ $review->created_at->format('M Y') }}
                        </small>
                    </div>
                    <div class="small text-muted mb-1">
                        {{ $review->job_type }}
                    </div>
                    @if($review->scores->count())
                    <div class="mb-2">
                        @foreach($review->scores as $score)
                        <span class="badge bg-light text-dark border me-1">
                            {{ $score->criterion->label ?? 'Score' }}:
                            <strong>{{ $score->score }}/10</strong>
                        </span>
                        @endforeach
                    </div>
                    @endif
                    @if($review->body)
                    <p class="mb-0 fst-italic text-muted small">
                        "{{ $review->body }}"
                    </p>
                    @endif
                </div>
                @empty
                <p class="text-muted text-center py-3">
                    No reviews yet.
                </p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Score Breakdown and Credentials --}}
    <div class="col-md-4">

        {{-- Score Breakdown --}}
        @if($worker->trustScore)
        <div class="card mb-3">
            <div class="card-header fw-semibold">
                Score Breakdown
            </div>
            <div class="card-body">
                @foreach($worker->trustScore->components
                         as $component => $value)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small">
                        <span class="text-capitalize">
                            {{ $component }}
                        </span>
                        <span>{{ number_format($value, 1) }} pts</span>
                    </div>
                    <div class="progress" style="height:6px">
                        <div class="progress-bar"
                             style="width:{{ $value }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Credentials --}}
        <div class="card">
            <div class="card-header fw-semibold">
                Credentials ({{ $worker->credentials->count() }})
            </div>
            <div class="list-group list-group-flush">
                @forelse($worker->credentials->where('status','active')
                         as $credential)
                <div class="list-group-item">
                    <div class="fw-semibold small">
                        {{ $credential->title }}
                    </div>
                    <div class="text-muted small">
                        {{ ucfirst($credential->type) }}
                        &middot;
                        {{ $credential->employer->user->name ?? '' }}
                    </div>
                    <div class="text-muted small">
                        {{ $credential->start_date->format('M Y') }}
                        @if($credential->end_date)
                            &mdash;
                            {{ $credential->end_date->format('M Y') }}
                        @endif
                    </div>
                </div>
                @empty
                <div class="list-group-item text-muted small">
                    No credentials yet.
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Employer action buttons --}}
    @auth
    @if(auth()->user()->isEmployer())
    <div class="col-12">
        <div class="card">
            <div class="card-body d-flex gap-2">
                <a href="{{ route('employer.review.create', $worker) }}"
                   class="btn btn-success">
                    Write a Review
                </a>
                <button class="btn btn-outline-success"
                        data-bs-toggle="modal"
                        data-bs-target="#credentialModal">
                    Issue Credential
                </button>
            </div>
        </div>
    </div>

    {{-- Issue Credential Modal --}}
    <div class="modal fade" id="credentialModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('employer.credential.issue', $worker) }}"
                  method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Issue Credential</h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Title
                            </label>
                            <input type="text" name="title"
                                   class="form-control"
                                   placeholder="e.g. Completed Plumbing Contract"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Type
                            </label>
                            <select name="type"
                                    class="form-select" required>
                                <option value="employment">
                                    Employment
                                </option>
                                <option value="certification">
                                    Certification
                                </option>
                                <option value="training">
                                    Training
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Description
                                <small class="text-muted fw-normal">
                                    (optional)
                                </small>
                            </label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label fw-semibold">
                                    Start Date
                                </label>
                                <input type="date" name="start_date"
                                       class="form-control" required>
                            </div>
                            <div class="col mb-3">
                                <label class="form-label fw-semibold">
                                    End Date
                                    <small class="text-muted fw-normal">
                                        (optional)
                                    </small>
                                </label>
                                <input type="date" name="end_date"
                                       class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            Issue Credential
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif
    @endauth

</div>
@endsection