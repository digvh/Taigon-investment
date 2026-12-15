<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->notify_email = $request->boolean('notify_email');
        $user->notify_sms = $request->boolean('notify_sms');
        $user->notify_whatsapp = $request->boolean('notify_whatsapp');

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Cache::forget('user_' . $user->id);

        Log::info('User profile updated', ['user_id' => $user->id]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
