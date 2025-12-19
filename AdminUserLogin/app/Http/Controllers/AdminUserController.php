<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    public function index()
    {
        // Get all users from database
        $users = User::all();

        // Pass users to the view
        return view('index', compact('users'));
    }

    // Delete a user
    public function destroy($id)
    {
        // Find user by id
        $user = User::findOrFail($id);

        // (Optional) Delete profile image if exists
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }
        // Delete user from database
        $user->delete();

        // Redirect back with success message
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
