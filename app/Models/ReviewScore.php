<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewScore extends Model
{
    protected $fillable = [
        'review_id',
        'rating_criterion_id',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
        ];
    }

    // Which overall review this answer belongs to.
    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    // Which question (criterion) this answer is for.
    public function criterion(): BelongsTo
    {
        return $this->belongsTo(RatingCriterion::class, 'rating_criterion_id');
    }
}