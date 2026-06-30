<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $worker = auth()->user()->workerProfile;
        return view('worker.profile-edit', compact('worker'));
    }

    public function update(Request $request)
    {
        $worker = auth()->user()->workerProfile;

        $data = $request->validate([
            'bio'           => 'nullable|string|max:500',
            'location'      => 'nullable|string|max:100',
            'work_category' => 'required|in:artisan,domestic,boda_boda,retail,construction,food_vendor,other',
            'skills'        => 'nullable|array',
            'skills.*'      => 'string|max:50',
            'id_number'     => 'nullable|string|max:20',
            'avatar'        => 'nullable|image|max:2048',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($worker->avatar) {
                Storage::delete($worker->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $worker->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }
}