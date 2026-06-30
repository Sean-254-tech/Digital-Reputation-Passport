<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkerProfile;
use App\Models\EmployerProfile;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __construct(private readonly OtpService $otpService) {}

    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'phone'         => 'required|string|regex:/^\+254[0-9]{9}$/',
            'password'      => 'required|min:8|confirmed',
            'role'          => 'required|in:worker,employer',
            'work_category' => 'required_if:role,worker',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
            'status'   => 'pending',
        ]);

        // Create role-specific profile
        if ($user->isWorker()) {
            WorkerProfile::create([
                'user_id'       => $user->id,
                'work_category' => $data['work_category'] ?? 'other',
            ]);
        } else {
            EmployerProfile::create([
                'user_id' => $user->id,
            ]);
        }

        // Generate and send OTP
        $otp = $user->generateOtp();
        $this->otpService->send($user->phone, $otp);

        return redirect()->route('auth.otp', ['user' => $user->id])
            ->with('success', 'Account created! Enter the OTP sent to your phone.');
    }

    public function showOtpForm(User $user)
    {
        return view('auth.otp', compact('user'));
    }

    public function verifyOtp(Request $request, User $user)
    {
        $request->validate(['otp' => 'required|digits:6']);

        if (!$user->verifyOtp($request->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP. Please try again.']);
        }

        auth()->login($user);

        return redirect()->route($user->role . '.dashboard')
            ->with('success', 'Phone verified! Welcome to your Digital Reputation Passport.');
    }
}