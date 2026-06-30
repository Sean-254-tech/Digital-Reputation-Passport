<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkerProfile;
use App\Models\Review;
use App\Models\Credential;
use App\Models\TrustScore;

class ReportController extends Controller
{
    public function index()
    {
        // Top 10 workers by trust score
        $topWorkers = WorkerProfile::with('user')
            ->orderByDesc('trust_score')
            ->take(10)
            ->get();

        // Registration trend — users per month this year
        $registrations = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Review stats
        $reviewStats = [
            'total'    => Review::count(),
            'verified' => Review::where('verified', true)->count(),
        ];

        // Credential stats
        $credentialStats = [
            'active'  => Credential::where('status', 'active')->count(),
            'revoked' => Credential::where('status', 'revoked')->count(),
        ];

        return view('admin.reports', compact(
            'topWorkers', 'registrations', 'reviewStats', 'credentialStats'
        ));
    }
}