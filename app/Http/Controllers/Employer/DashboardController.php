<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $employer = auth()->user()->employerProfile;

        $recentReviews = $employer->reviews()
            ->with('worker.user')
            ->latest()
            ->take(5)
            ->get();

        $recentCredentials = $employer->credentials()
            ->with('worker.user')
            ->latest()
            ->take(5)
            ->get();

        return view('employer.dashboard', compact(
            'employer', 'recentReviews', 'recentCredentials'
        ));
    }
}