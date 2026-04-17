<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $jobs = Job::where('client_id', auth()->id())
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('client.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('client.jobs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'budget'      => 'required|numeric|min:1',
            'deadline'    => 'required|date|after:today',
            'category'    => 'nullable|string|max:100',
        ]);

        $validated['client_id'] = auth()->id();

        Job::create($validated);

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job posted successfully!');
    }

    public function show(Job $job)
    {
        $this->authorize('view', $job);

        $applications = $job->applications()
            ->with('freelancer')
            ->latest()
            ->get();

        return view('client.jobs.show', compact('job', 'applications'));
    }

    public function edit(Job $job)
    {
        $this->authorize('update', $job);
        return view('client.jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'budget'      => 'required|numeric|min:1',
            'deadline'    => 'required|date',
            'status'      => 'required|in:open,ongoing,completed',
            'category'    => 'nullable|string|max:100',
        ]);

        $job->update($validated);

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);
        $job->delete();

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job deleted.');
    }

    // Accept a freelancer's application
    public function acceptApplication(Job $job, Application $application)
    {
        $this->authorize('update', $job);

        // Reject all other applications for this job
        $job->applications()
            ->where('id', '!=', $application->id)
            ->update(['status' => 'rejected']);

        // Accept this one
        $application->update(['status' => 'accepted']);
        $job->update(['status' => 'ongoing']);

        return back()->with('success', 'Freelancer accepted!');
    }

    public function rejectApplication(Job $job, Application $application)
    {
        $this->authorize('update', $job);
        $application->update(['status' => 'rejected']);

        return back()->with('success', 'Application rejected.');
    }
}