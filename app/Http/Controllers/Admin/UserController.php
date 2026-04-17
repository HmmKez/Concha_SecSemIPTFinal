<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $users = User::withCount(['jobsPosted', 'applications'])
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('portfolios');
        $jobsPosted   = $user->jobsPosted()->withCount('applications')->latest()->get();
        $applications = $user->applications()->with('job')->latest()->get();

        return view('admin.users.show', compact('user', 'jobsPosted', 'applications'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,client,freelancer',
            'bio'      => 'nullable|string',
            'skills'   => 'nullable|string',
            'location' => 'nullable|string|max:100',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user->update($request->only(
            'name', 'email', 'role', 'bio', 'skills', 'location', 'phone'
        ));

        // Sync Spatie role
        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}