@extends('layouts.app')
@section('title', 'Audit Log — Digital Reputation Passport Admin')

@section('content')

<h4 class="fw-bold mb-4">Audit Log</h4>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Record</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="small text-muted">
                        {{ $log->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="small">
                        {{ $log->user->name ?? 'System' }}
                    </td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="small text-muted">
                        {{ $log->model_type }}
                        @if($log->model_id)
                            number {{ $log->model_id }}
                        @endif
                    </td>
                    <td class="small text-muted">
                        {{ $log->ip ?? 'Not recorded' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5"
                        class="text-center text-muted py-4">
                        No audit log entries yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>

@endsection