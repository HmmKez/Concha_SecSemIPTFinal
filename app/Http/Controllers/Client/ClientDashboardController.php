<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = auth()->user();

        $stats = [
            'total_jobs'     => Job::where('client_id', $client->id)->count(),
            'open_jobs'      => Job::where('client_id', $client->id)->where('status', 'open')->count(),
            'ongoing_jobs'   => Job::where('client_id', $client->id)->where('status', 'ongoing')->count(),
            'completed_jobs' => Job::where('client_id', $client->id)->where('status', 'completed')->count(),
            'total_apps'     => Application::whereHas('job', fn($q) => $q->where('client_id', $client->id))->count(),
            'pending_apps'   => Application::whereHas('job', fn($q) => $q->where('client_id', $client->id))->where('status', 'pending')->count(),
        ];

        $recentJobs = Job::where('client_id', $client->id)
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        $recentApplications = Application::whereHas('job', fn($q) => $q->where('client_id', $client->id))
            ->with('job', 'freelancer')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('client.dashboard', compact('stats', 'recentJobs', 'recentApplications'));
    }
}