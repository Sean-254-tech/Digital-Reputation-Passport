@extends('layouts.app')
@section('title', 'Write a Review — Digital Reputation Passport')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header fw-semibold">
                Review {{ $worker->user->name ?? 'Worker' }}
            </div>
            <div class="card-body p-4">
                <form method="POST"
                      action="{{ route('employer.review.store', $worker) }}">
                    @csrf

                    {{-- Job Type --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            What type of work did they do?
                        </label>
                        <input type="text" name="job_type"
                               class="form-control
                                      @error('job_type') is-invalid @enderror"
                               placeholder="e.g. Laundry, Plumbing, Delivery"
                               value="{{ old('job_type') }}"
                               required>
                        @error('job_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Guide Questions --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Rate the following out of 10
                            (0 = Poor, 10 = Excellent)
                        </label>

                        @foreach($criteria as $criterion)
                        <div class="score-slider-wrapper">
                            <div class="question-label">
                                {{ $criterion->label }}
                            </div>
                            @if($criterion->description)
                            <div class="question-desc">
                                {{ $criterion->description }}
                            </div>
                            @endif
                            <div class="d-flex align-items-center gap-3">
                                <input type="range"
                                       name="scores[{{ $criterion->id }}]"
                                       class="form-range flex-grow-1"
                                       min="0" max="10" step="1"
                                       value="{{ old('scores.'
                                                  . $criterion->id, 5) }}"
                                       id="range_{{ $criterion->id }}"
                                       oninput="document.getElementById(
                                           'val_{{ $criterion->id }}'
                                       ).textContent = this.value">
                                <span class="score-display"
                                      id="val_{{ $criterion->id }}">
                                    {{ old('scores.' . $criterion->id, 5) }}
                                </span>
                            </div>
                        </div>
                        @endforeach

                        @error('scores')
                            <div class="text-danger small">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Optional Comment --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Additional Comments
                            <small class="text-muted fw-normal">
                                (optional)
                            </small>
                        </label>
                        <textarea name="comment" rows="3"
                                  class="form-control"
                                  placeholder="Any extra comments about their work...">{{ old('comment') }}</textarea>
                    </div>

                    <button type="submit"
                            class="btn btn-success w-100 py-2 fw-semibold">
                        Submit Review
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection