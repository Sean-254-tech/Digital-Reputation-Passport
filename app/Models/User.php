<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password',
        'role', 'status', 'otp_code', 'otp_expires_at', 'otp_verified_at'
    ];

    protected $hidden = ['password', 'remember_token', 'otp_code'];

    protected $casts = [
        'otp_expires_at'  => 'datetime',
        'otp_verified_at' => 'datetime',
    ];

    public function workerProfile()
    {
        return $this->hasOne(WorkerProfile::class);
    }

    public function employerProfile()
    {
        return $this->hasOne(EmployerProfile::class);
    }

    public function isWorker(): bool
    {
        return $this->role === 'worker';
    }

    public function isEmployer(): bool
    {
        return $this->role === 'employer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isVerified(): bool
    {
        return !is_null($this->otp_verified_at);
    }

    public function generateOtp(): string
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->update([
            'otp_code'       => bcrypt($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);
        return $otp;
    }

    public function verifyOtp(string $otp): bool
    {
        if ($this->otp_expires_at?->isPast()) {
            return false;
        }
        if (!\Hash::check($otp, $this->otp_code)) {
            return false;
        }
        $this->update([
            'otp_verified_at' => now(),
            'status'          => 'active',
            'otp_code'        => null,
        ]);
        return true;
    }
}