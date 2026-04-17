<?php

namespace App\Observers;

use App\Models\Application;
use App\Mail\ApplicationSubmitted;
use App\Mail\ApplicationAccepted;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ApplicationObserver
{
    // Fires when a new application is created
    public function created(Application $application): void
    {
        // Load relationships
        $application->load('job.client', 'freelancer');

        // Email the client
        Mail::to($application->job->client->email)
            ->queue(new ApplicationSubmitted($application));

        // Log the activity
        Log::info('New application submitted', [
            'application_id' => $application->id,
            'job_id'         => $application->job_id,
            'freelancer'     => $application->freelancer->name,
            'client'         => $application->job->client->name,
        ]);
    }

    // Fires when application status changes
    public function updated(Application $application): void
    {
        $application->load('job.client', 'freelancer');

        // If status changed to accepted, email the freelancer
        if ($application->wasChanged('status') && $application->status === 'accepted') {
            Mail::to($application->freelancer->email)
                ->queue(new ApplicationAccepted($application));

            Log::info('Application accepted', [
                'application_id' => $application->id,
                'freelancer'     => $application->freelancer->name,
                'job'            => $application->job->title,
            ]);
        }
    }
}