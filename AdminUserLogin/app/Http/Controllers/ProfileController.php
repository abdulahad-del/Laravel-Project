<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Show profile form
    public function edit()
    {
        $user = Auth::user(); // currently logged-in user
        return view('edit', compact('user'));
    }

    // Update profile data
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1) Validate input
        $request->validate([
            'name'    => 'required|string|max:255',
            // email disabled / not editable on form (but if editable, add unique rule)
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city'    => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // max ~2MB

        ]);

        // 2) Update user fields
        $user->name    = $request->name;
        $user->phone   = $request->phone;
        $user->address = $request->address;
        $user->city    = $request->city;
        $user->country = $request->country;

        if ($request->hasFile('profile_image')) {

            // (Optional) Delete old image if exists
            if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }

            // Store new image in storage/app/public/profile_images
            $path = $request->file('profile_image')->store('profile_images', 'public');

            // Save path in DB
            $user->profile_image = $path;
        }

        // 3) Save in database
        $user->save();

        // 4) Redirect back with success message
        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
