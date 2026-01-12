<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        return back()->with('success', 'Profil diperbarui');
    }

    public function destroy(Request $request)
    {
        auth()->logout();
        return redirect('/login');
    }
}
