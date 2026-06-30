<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RatingCriterion extends Model
{
    // These are the columns we're allowed to fill in when creating a row.
    protected $fillable = [
        'trade',
        'label',
        'description',
        'is_universal',
        'is_active',
        'display_order',
    ];

    // Tells Laravel to treat these columns as true/false instead of 0/1.
    protected function casts(): array
    {
        return [
            'is_universal' => 'boolean',
            'is_active'    => 'boolean',
        ];
    }

    // One criterion (question) can be answered in MANY reviews.
    public function reviewScores(): HasMany
    {
        return $this->hasMany(ReviewScore::class);
    }

    // A shortcut: RatingCriterion::forTrade('Mama Fua')->get()
    // returns every active question relevant to that trade
    // (universal questions PLUS that trade's specific questions).
    public function scopeForTrade($query, string $trade)
    {
        return $query->where('is_active', true)
            ->where(function ($q) use ($trade) {
                $q->where('is_universal', true)
                  ->orWhere('trade', $trade);
            })
            ->orderBy('display_order');
    }
}