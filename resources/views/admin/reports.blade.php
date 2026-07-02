@extends('layouts.app')
@section('title', 'Reports — Digital Reputation Passport Admin')

@section('content')

<h4 class="fw-bold mb-4">Platform Reports</h4>

<div class="row g-4">

    {{-- Stats --}}
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-success">
                    {{ $reviewStats['total'] }}
                </div>
                <div class="text-muted">Total Reviews</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-primary">
                    {{ $reviewStats['verified'] }}
                </div>
                <div class="text-muted">Verified Reviews</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-info">
                    {{ $credentialStats['active'] }}
                </div>
                <div class="text-muted">Active Credentials</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-danger">
                    {{ $credentialStats['revoked'] }}
                </div>
                <div class="text-muted">Revoked Credentials</div>
            </div>
        </div>
    </div>

    {{-- Top Workers by Trust Score --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-semibold">
                Top Workers by Trust Score
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topWorkers as $i => $worker)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>{{ $worker->user->name ?? '' }}</td>
                            <td class="small text-muted">
                                {{ ucfirst(str_replace(
                                   '_', ' ', $worker->work_category)) }}
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    {{ number_format(
                                       $worker->trust_score, 1) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Registrations per Month --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header fw-semibold">
                Registrations This Year
            </div>
            <div class="card-body">
                @foreach($registrations as $reg)
                @php
                    $monthName = DateTime::createFromFormat(
                        '!m', $reg->month)->format('F');
                    $maxCount = $registrations->max('count');
                    $pct = $maxCount > 0
                        ? ($reg->count / $maxCount) * 100
                        : 0;
                @endphp
                <div class="mb-2">
                    <div class="d-flex justify-content-between
                                small mb-1">
                        <span>{{ $monthName }}</span>
                        <span class="fw-bold">{{ $reg->count }}</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar"
                             style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection