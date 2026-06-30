<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustScore extends Model
{
    protected $fillable = [
        'worker_id', 'score', 'components', 'review_count',
        'avg_rating', 'endorsement_count', 'credential_count', 'calculated_at'
    ];

    protected $casts = [
        'components'    => 'array',
        'calculated_at' => 'datetime',
    ];

    public function worker() { return $this->belongsTo(WorkerProfile::class, 'worker_id'); }
}