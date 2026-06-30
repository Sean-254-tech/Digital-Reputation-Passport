<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Credential;
use App\Models\WorkerProfile;
use App\Services\TrustScoreEngine;
use Illuminate\Http\Request;

class CredentialController extends Controller
{
    public function __construct(private TrustScoreEngine $engine) {}

    public function issue(Request $request, WorkerProfile $worker)
    {
        $employer = auth()->user()->employerProfile;

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:employment,certification,training',
            'description' => 'nullable|string|max:1000',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
        ]);

        Credential::create([
            ...$data,
            'worker_id'   => $worker->id,
            'employer_id' => $employer->id,
            'status'      => 'active',
        ]);

        // Recalculate trust score since credential count changed
        $this->engine->recalculate($worker);

        return back()->with('success', 'Credential issued successfully.');
    }

    public function revoke(Request $request, Credential $credential)
    {
        $request->validate([
            'revocation_reason' => 'required|string|max:500',
        ]);

        $credential->update([
            'status'             => 'revoked',
            'revocation_reason'  => $request->revocation_reason,
            'revoked_at'         => now(),
        ]);

        // Recalculate trust score since active credential count changed
        $this->engine->recalculate($credential->worker);

        return back()->with('success', 'Credential revoked.');
    }
}