<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_clients'     => User::where('role', 'client')->count(),
            'total_freelancers' => User::where('role', 'freelancer')->count(),
            'total_jobs'        => Job::count(),
            'open_jobs'         => Job::where('status', 'open')->count(),
            'ongoing_jobs'      => Job::where('status', 'ongoing')->count(),
            'completed_jobs'    => Job::where('status', 'completed')->count(),
            'total_apps'        => Application::count(),
            'accepted_apps'     => Application::where('status', 'accepted')->count(),
        ];

        $recentJobs = Job::with('client')
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        $topFreelancers = User::where('role', 'freelancer')
            ->withCount(['applications as accepted_count' => function ($q) {
                $q->where('status', 'accepted');
            }])
            ->orderByDesc('accepted_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentJobs', 'recentUsers', 'topFreelancers'
        ));
    }
}