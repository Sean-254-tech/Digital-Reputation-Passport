<?php

namespace App\Services;

use App\Models\WorkerProfile;
use App\Models\TrustScore;

class TrustScoreEngine
{
    /**
     * Scoring weights — sum to 100
     *
     * Reviews:     70 points max (guide questions rated out of 10)
     * Credentials: 30 points max
     *   └─ 15 pts: National ID on file
     *   └─ 15 pts: At least one active credential issued by an employer
     */
    private int $maxReviewPoints      = 70;
    private int $pointsForIdVerified  = 15;
    private int $pointsForCredentials = 15;

    public function recalculate(WorkerProfile $worker): float
    {
        // Load reviews, and for each review load its scores,
        // and for each score load the criterion (question) it answers.
        $reviews = $worker->reviews()
            ->with('scores.criterion')
            ->get();

        // Load only active credentials
        $credentials = $worker->credentials()
            ->where('status', 'active')
            ->get();

        // ── Component Scores ──────────────────────────────────────────
        $reviewScore     = $this->calculateReviewComponent($reviews);
        $credentialScore = $this->calculateCredentialComponent($worker, $credentials);

        // ── Composite (out of 100) ────────────────────────────────────
        $composite = $reviewScore + $credentialScore;

        // ── Persist to trust_scores table ────────────────────────────
        TrustScore::updateOrCreate(
            ['worker_id' => $worker->id],
            [
                'score'            => round($composite, 2),
                'components'       => [
                    'reviews'     => round($reviewScore, 2),
                    'credentials' => round($credentialScore, 2),
                ],
                'review_count'     => $reviews->count(),
                'avg_rating'       => $this->calculateAvgRating($reviews),
                'credential_count' => $credentials->count(),
                'calculated_at'    => now(),
            ]
        );

        // Keep the denormalised trust_score column on worker_profiles in sync
        $worker->update(['trust_score' => round($composite, 2)]);

        return $composite;
    }

    /**
     * Review component — up to 70 points.
     *
     * For each review, we look at every review_score row attached to it.
     * Each row has a score (0-10) for a specific rating_criterion.
     * We sum all earned points and all possible points across ALL reviews,
     * then scale to 70.
     *
     * Example (single review, 3 questions):
     *   Earned:   9 + 8 + 7 = 24
     *   Possible: 10 + 10 + 10 = 30
     *   Score:    (24 / 30) * 70 = 56 points
     */
    private function calculateReviewComponent($reviews): float
    {
        if ($reviews->isEmpty()) {
            return 0;
        }

        $totalPointsEarned   = 0;
        $totalPointsPossible = 0;
        $maxScorePerQuestion = 10;

        foreach ($reviews as $review) {
            // $review->scores is the collection of ReviewScore rows,
            // each linked to a RatingCriterion via rating_criterion_id
            foreach ($review->scores as $reviewScore) {
                // Only count scores for active criteria
                if ($reviewScore->criterion && $reviewScore->criterion->is_active) {
                    $totalPointsEarned   += $reviewScore->score;
                    $totalPointsPossible += $maxScorePerQuestion;
                }
            }
        }

        if ($totalPointsPossible === 0) {
            return 0;
        }

        return ($totalPointsEarned / $totalPointsPossible) * $this->maxReviewPoints;
    }

    /**
     * Credential component — up to 30 points.
     *
     * 15 pts: Worker has a National ID number on file (id_number column)
     * 15 pts: Worker has at least one active employer-issued credential
     */
    private function calculateCredentialComponent(
        WorkerProfile $worker,
        $credentials
    ): float {
        $score = 0;

        // 15 points for verified National ID
        if (!empty($worker->id_number)) {
            $score += $this->pointsForIdVerified;
        }

        // 15 points for at least one active credential
        if ($credentials->count() > 0) {
            $score += $this->pointsForCredentials;
        }

        return $score;
    }

    /**
     * Helper: average rating across all review_score rows,
     * used for the avg_rating column in trust_scores.
     */
    private function calculateAvgRating($reviews): float
    {
        $allScores = $reviews->flatMap(fn($r) => $r->scores)->pluck('score');

        if ($allScores->isEmpty()) {
            return 0;
        }

        return round($allScores->avg(), 2);
    }

    /**
     * Public helper: get a human-readable trust level label.
     * Used by WorkerProfile::getTrustLevelAttribute()
     */
    public static function trustLevel(float $score): string
    {
        return match(true) {
            $score >= 80 => 'Gold',
            $score >= 60 => 'Silver',
            $score >= 40 => 'Bronze',
            default      => 'New',
        };
    }
}