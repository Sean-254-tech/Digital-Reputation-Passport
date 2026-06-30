<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endorsement extends Model
{
    protected $fillable = [
        'worker_id', 'endorsed_by', 'skill', 'verified', 'message'
    ];

    protected $casts = [
        'verified' => 'boolean',
    ];

    public function worker() { return $this->belongsTo(WorkerProfile::class, 'worker_id'); }
    public function employer() { return $this->belongsTo(EmployerProfile::class, 'endorsed_by'); }
}