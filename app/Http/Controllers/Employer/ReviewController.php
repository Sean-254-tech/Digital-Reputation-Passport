<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewScore;
use App\Models\RatingCriterion;
use App\Models\WorkerProfile;
use App\Services\TrustScoreEngine;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private TrustScoreEngine $engine) {}

    public function create(WorkerProfile $worker)
    {
        // Load the guide questions relevant to this worker's trade
        $criteria = RatingCriterion::forTrade($worker->work_category)->get();

        return view('employer.review-create', compact('worker', 'criteria'));
    }

    public function store(Request $request, WorkerProfile $worker)
    {
        $employer = auth()->user()->employerProfile;

        $request->validate([
            'comment'    => 'nullable|string|max:1000',
            'job_type'   => 'required|string|max:100',
            'scores'     => 'required|array',
            'scores.*'   => 'required|integer|between:0,10',
        ]);

        // Create the main review record
        $review = Review::create([
            'worker_id'   => $worker->id,
            'employer_id' => $employer->id,
            'rating'      => 0, // will be calculated from scores
            'body'        => $request->comment,
            'job_type'    => $request->job_type,
        ]);

        // Save individual question scores
        foreach ($request->scores as $criterionId => $score) {
            ReviewScore::create([
                'review_id'          => $review->id,
                'rating_criterion_id' => $criterionId,
                'score'              => $score,
            ]);
        }

        // Update the average rating on the review itself
        $avgScore = collect($request->scores)->avg();
        $review->update(['rating' => round($avgScore)]);

        // Recalculate trust score immediately
        $this->engine->recalculate($worker);

        return redirect()->route('passport.public', $worker->passport_token)
            ->with('success', 'Review submitted. Trust score updated.');
    }
}