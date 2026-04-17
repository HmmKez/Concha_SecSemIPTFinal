<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    // Job Contract — client downloads after accepting a freelancer
    public function jobContract(Job $job)
    {
        $job->load('client', 'acceptedApplication.freelancer');

        $pdf = Pdf::loadView('pdf.job-contract', compact('job'));

        return $pdf->download('job-contract-' . $job->id . '.pdf');
    }

    // Freelancer Resume — generated from their profile + portfolio
    public function freelancerResume()
    {
        $user = auth()->user();
        $user->load('portfolios');
        $applications = $user->applications()
            ->with('job')
            ->where('status', 'accepted')
            ->get();

        $pdf = Pdf::loadView('pdf.freelancer-resume', compact('user', 'applications'));

        return $pdf->download($user->name . '-resume.pdf');
    }

    // Application Summary — summary of a single application
    public function applicationSummary(Application $application)
    {
        $application->load('job.client', 'freelancer');

        $pdf = Pdf::loadView('pdf.application-summary', compact('application'));

        return $pdf->download('application-' . $application->id . '.pdf');
    }

    // Admin report — all jobs and stats
    public function adminReport()
    {
        $totalUsers       = User::count();
        $totalJobs        = Job::count();
        $completedJobs    = Job::where('status', 'completed')->count();
        $totalApplications = \App\Models\Application::count();
        $jobs             = Job::with('client')->withCount('applications')->latest()->get();

        $pdf = Pdf::loadView('pdf.admin-report', compact(
            'totalUsers', 'totalJobs', 'completedJobs', 'totalApplications', 'jobs'
        ));

        return $pdf->download('admin-report.pdf');
    }
}