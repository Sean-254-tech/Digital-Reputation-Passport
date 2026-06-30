<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\WorkerProfile;

class PassportController extends Controller
{
    // Worker viewing their own passport
    public function myPassport()
    {
        $worker = auth()->user()->workerProfile;
        $worker->load([
            'reviews.employer.user',
            'reviews.scores.criterion',
            'credentials.employer.user',
            'trustScore',
        ]);

        return view('worker.passport', compact('worker'));
    }

    // Public shareable passport link — no login required
    public function show(string $token)
    {
        $worker = WorkerProfile::where('passport_token', $token)
            ->with([
                'user',
                'reviews.employer.user',
                'reviews.scores.criterion',
                'credentials.employer.user',
                'trustScore',
            ])
            ->firstOrFail();

        return view('passport.public', compact('worker'));
    }
}