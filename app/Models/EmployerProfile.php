<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployerProfile extends Model
{
    protected $fillable = [
        'user_id', 'org_name', 'org_type', 'location', 'verified_at'
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function credentials() { return $this->hasMany(Credential::class, 'employer_id'); }
    public function reviews() { return $this->hasMany(Review::class, 'employer_id'); }
    public function endorsements() { return $this->hasMany(Endorsement::class, 'endorsed_by'); }
}