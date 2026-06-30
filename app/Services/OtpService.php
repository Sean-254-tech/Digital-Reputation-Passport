<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OtpService
{
    protected $username;
    protected $apiKey;
    protected $senderId;

    public function __construct()
    {
        // These will pull securely from your .env file
        $this->username = env('AT_USERNAME', 'sandbox'); 
        $this->apiKey = env('AT_API_KEY', '');
        $this->senderId = env('AT_SENDER_ID', ''); // Optional: Leave empty if you don't have a custom sender ID yet
    }

    /**
     * Send an OTP via Africa's Talking SMS API.
     *
     * @param string $phoneNumber (Must be in international format, e.g., +254712345678)
     * @param string $otpCode
     * @return bool
     */
    public function sendOtp($phoneNumber, $otpCode)
    {
        $message = "Welcome to Digital Reputation Passport! Your verification code is: {$otpCode}. Do not share this with anyone.";

        try {
            $response = Http::asForm()->withHeaders([
                'Accept' => 'application/json',
                'apiKey' => $this->apiKey,
            ])->post('https://api.sandbox.africastalking.com/version1/messaging', [
                'username' => $this->username,
                'to' => $phoneNumber,
                'message' => $message,
                'from' => $this->senderId // Remove this line if you don't have a shortcode/sender ID
            ]);

            if ($response->successful()) {
                Log::info("OTP sent successfully to {$phoneNumber}");
                return true;
            }

            Log::error("Africa's Talking API Error: " . $response->body());
            return false;

        } catch (\Exception $e) {
            Log::error("OTP Sending Exception: " . $e->getMessage());
            return false;
        }
    }
}