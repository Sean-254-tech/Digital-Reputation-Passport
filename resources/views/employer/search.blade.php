@extends('layouts.app')
@section('title', 'Find Workers — Digital Reputation Passport')

@section('content')

<h4 class="fw-bold mb-4">Find Workers</h4>

{{-- Search Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employer.search') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="q"
                           class="form-control"
                           placeholder="Search by name or skill..."
                           value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach([
                            'artisan'      => 'Artisan',
                            'domestic'     => 'Domestic Worker',
                            'boda_boda'    => 'Boda Boda Rider',
                            'retail'       => 'Retail / Hawker',
                            'construction' => 'Construction Worker',
                            'food_vendor'  => 'Food Vendor',
                            'other'        => 'Other',
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ request('category') === $value
                                   ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="location"
                           class="form-control"
                           placeholder="Location e.g. Westlands"
                           value="{{ request('location') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-success w-100">
                        Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Search Results --}}
<div class="row g-3">
    @forelse($workers as $worker)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($worker->avatar)
                        <img src="{{ Storage::url($worker->avatar) }}"
                             class="rounded-circle"
                             width="50" height="50"
                             style="object-fit:cover">
                    @else
                        <div class="avatar-circle">
                            {{ strtoupper(substr(
                               $worker->user->name ?? 'W', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold">
                            {{ $worker->user->name ?? 'Worker' }}
                        </div>
                        <div class="small text-muted">
                            {{ ucfirst(str_replace(
                               '_', ' ', $worker->work_category)) }}
                        </div>
                    </div>
                </div>

                @if($worker->location)
                <div class="small text-muted mb-2">
                    Location: {{ $worker->location }}
                </div>
                @endif

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-success fs-6">
                        {{ number_format($worker->trust_score, 1) }}
                    </span>
                    <small class="text-muted">Trust Score</small>
                    <span class="badge bg-warning text-dark ms-auto">
                        {{ $worker->trust_level }}
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('passport.public',
                               $worker->passport_token) }}"
                       class="btn btn-outline-success btn-sm flex-grow-1">
                        View Passport
                    </a>
                    <a href="{{ route('employer.review.create', $worker) }}"
                       class="btn btn-success btn-sm flex-grow-1">
                        Write Review
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            No workers found matching your search.
            Try different keywords or clear the filters.
        </div>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $workers->appends(request()->query())->links() }}
</div>

@endsection