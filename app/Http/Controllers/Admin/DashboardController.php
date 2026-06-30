<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkerProfile;
use App\Models\Review;
use App\Models\Credential;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_workers'     => WorkerProfile::count(),
            'total_reviews'     => Review::count(),
            'total_credentials' => Credential::where('status', 'active')->count(),
            'pending_users'     => User::where('status', 'pending')->count(),
            'suspended_users'   => User::where('status', 'suspended')->count(),
        ];

        $recentUsers = User::latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }
}