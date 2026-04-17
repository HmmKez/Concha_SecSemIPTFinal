<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'freelancer')
            ->withCount([
                'applications as accepted_count' => fn($q) => $q->where('status', 'accepted'),
                'portfolios'
            ]);

        // Search by name or skills
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('skills', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $freelancers = $query->latest()->paginate(12);

        return view('client.freelancers.index', compact('freelancers'));
    }
}