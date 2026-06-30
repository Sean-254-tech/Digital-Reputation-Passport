<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credential extends Model
{
    protected $fillable = [
        'worker_id', 'employer_id', 'title', 'type', 'description',
        'start_date', 'end_date', 'status', 'revocation_reason', 'revoked_at'
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'revoked_at'  => 'datetime',
    ];

    public function worker() { return $this->belongsTo(WorkerProfile::class, 'worker_id'); }
    public function employer() { return $this->belongsTo(EmployerProfile::class, 'employer_id'); }
}