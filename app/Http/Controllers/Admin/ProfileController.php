<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
  public function edit()
  {
    $user = User::find(session('user_id'));
    return view('admin.profile.edit', compact('user'));
  }

  public function update(Request $request)
  {
    $user = User::find(session('user_id'));

    $request->validate([
      'name'                  => 'required|string|max:255',
      'email'                 => 'required|email|unique:users,email,' . $user->id,
      'current_password'      => 'nullable|string',
      'password'              => 'nullable|min:6|confirmed',
    ]);

    // Verify current password if changing password
    if ($request->filled('password')) {
      if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
      }
    }

    $user->update([
      'name'  => $request->name,
      'email' => $request->email,
    ]);

    if ($request->filled('password')) {
      $user->update(['password' => Hash::make($request->password)]);
    }

    // Update session name
    session(['user_name' => $user->name]);
    session(['user_email' => $user->email]);

    return back()->with('success', 'Profile updated successfully!');
  }
}
