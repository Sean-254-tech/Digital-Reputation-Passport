<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}