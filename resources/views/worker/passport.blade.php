@extends('layouts.app')
@section('title', 'My Passport — Digital Reputation Passport')

@section('content')

<div class="row mb-3 align-items-center">
    <div class="col">
        <h4 class="fw-bold mb-0">My Reputation Passport</h4>
        <p class="text-muted small">
            This is what employers see when you share your link
        </p>
    </div>
    <div class="col-auto">
        <a href="{{ $worker->passport_url }}"
           class="btn btn-outline-success btn-sm"
           target="_blank">
            Share Public Link
        </a>
    </div>
</div>

@include('passport.public', ['worker' => $worker, 'isOwner' => true])

@endsection