<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Review extends Model
{
    protected $fillable = [
        'worker_id', 'employer_id', 'rating', 'body', 'job_type', 'verified'
    ];

    protected $casts = [
        'verified' => 'boolean',
    ];

    public function worker() { return $this->belongsTo(WorkerProfile::class, 'worker_id'); }
    public function employer() { return $this->belongsTo(EmployerProfile::class, 'employer_id'); }
    // All the individual question-answers that make up this review
    // (e.g. "Punctuality: 5", "Quality of Washing: 4").
    public function reviewScores(): HasMany
    {
        return $this->hasMany(ReviewScore::class);
    }

    // Calculates the overall star rating as the AVERAGE of every worker
    // question-answer attached to this review. This is what gets
    // saved into the 'rating' column — so the single overall number
    // is always derived from the detailed answers, never typed in separately.
    public function calculateOverallRating(): float
    {
        $scores = $this->reviewScores;

        if ($scores->isEmpty()) {
            return 0;
        }

        return round($scores->avg('score'), 1);
    }
}