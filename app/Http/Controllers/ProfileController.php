<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
  
    public function profile()
    {
        $user = Auth::user();
        
        
      if ($user->role == 'pengelola' || $user->role == 'superadmin') {
        return view('admin.profile', compact('user'));
    }
        
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6',
        ]);

        $user->name = $request->name;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        
        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}