<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // USER
    public function editUser()
    {
        return view('user.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    public function updateUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        Auth::user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profile berhasil diupdate');
    }

    // ADMIN
    public function editAdmin()
    {
        return view('admin.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    public function updateAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        Auth::user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profile admin berhasil diupdate');
    }
}