<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\WorkerProfile;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkerProfile::with('user')
            ->whereHas('user', fn($q) =>
                $q->where('status', 'active')
            );

        // Filter by name or skill keyword
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', "%{$search}%")
                )
                ->orWhere('skills', 'like', "%{$search}%");
            });
        }

        // Filter by work category
        if ($request->filled('category')) {
            $query->where('work_category', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Sort by trust score by default
        $workers = $query->orderByDesc('trust_score')->paginate(12);

        return view('employer.search', compact('workers'));
    }
}