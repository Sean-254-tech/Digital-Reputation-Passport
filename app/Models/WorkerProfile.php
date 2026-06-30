<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WorkerProfile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'location', 'work_category',
        'skills', 'id_number', 'avatar', 'trust_score',
        'jobs_completed', 'passport_token'
    ];

    protected $casts = [
        'skills'      => 'array',
        'trust_score' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function ($profile) {
            $profile->passport_token = Str::ulid();
        });
    }

    public function user()       { return $this->belongsTo(User::class); }
    public function reviews()   { return $this->hasMany(Review::class, 'worker_id'); }
    public function credentials(){ return $this->hasMany(Credential::class, 'worker_id'); }
    public function endorsements(){ return $this->hasMany(Endorsement::class, 'worker_id'); }
    public function trustScore(){ return $this->hasOne(TrustScore::class, 'worker_id'); }

    public function getPassportUrlAttribute(): string
    {
        return route('passport.public', $this->passport_token);
    }

    public function getTrustLevelAttribute(): string
    {
        return match(true) {
            $this->trust_score >= 80 => 'Gold',
            $this->trust_score >= 60 => 'Silver',
            $this->trust_score >= 40 => 'Bronze',
            default                  => 'New',
        };
    }
}