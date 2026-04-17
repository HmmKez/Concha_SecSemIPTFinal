<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        // Prevent duplicate applications
        $exists = Application::where('job_id', $job->id)
            ->where('freelancer_id', auth()->id())
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already applied to this job.');
        }

        $validated = $request->validate([
            'proposal'   => 'required|string|min:50',
            'bid_amount' => 'required|numeric|min:1',
        ]);

        $validated['job_id']        = $job->id;
        $validated['freelancer_id'] = auth()->id();

        Application::create($validated);

        return redirect()->route('freelancer.jobs.index')
            ->with('success', 'Application submitted!');
    }

    public function index()
    {
        $applications = Application::where('freelancer_id', auth()->id())
            ->with('job.client')
            ->latest()
            ->paginate(10);

        return view('freelancer.applications.index', compact('applications'));
    }
}