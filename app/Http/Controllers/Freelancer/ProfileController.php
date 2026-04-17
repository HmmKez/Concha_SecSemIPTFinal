<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('freelancer.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'bio'      => 'nullable|string',
            'skills'   => 'nullable|string|max:255',
            'location' => 'nullable|string|max:100',
            'phone'    => 'nullable|string|max:20',
        ]);

        auth()->user()->update($validated);

        return redirect()->route('freelancer.profile.edit')
            ->with('success', 'Profile updated! Your resume PDF will reflect these changes.');
    }
}