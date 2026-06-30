<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $worker  = auth()->user()->workerProfile;
        $reviews = $worker->reviews()
            ->with(['employer.user', 'scores.criterion'])
            ->latest()
            ->take(5)
            ->get();

        return view('worker.dashboard', compact('worker', 'reviews'));
    }
}