<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    // Browse all open jobs
    use AuthorizesRequests;
    public function index()
    {
        $jobs = Job::where('status', 'open')
            ->withCount('applications')
            ->with('client')
            ->latest()
            ->paginate(10);

        return view('freelancer.jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        $alreadyApplied = $job->applications()
            ->where('freelancer_id', auth()->id())
            ->exists();

        return view('freelancer.jobs.show', compact('job', 'alreadyApplied'));
    }
}