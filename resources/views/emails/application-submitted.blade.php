<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4f46e5; color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .body { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
        .footer { padding: 15px 20px; font-size: 12px; color: #9ca3af; }
        .btn { display: inline-block; background: #4f46e5; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; margin-top: 15px; }
        .detail { background: white; padding: 12px; border-radius: 6px; margin: 10px 0; border: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">New Application Received</h2>
    </div>
    <div class="body">
        <p>Hi <strong>{{ $application->job->client->name }}</strong>,</p>
        <p>A freelancer has applied to your job posting.</p>

        <div class="detail">
            <strong>Job:</strong> {{ $application->job->title }}<br>
            <strong>Freelancer:</strong> {{ $application->freelancer->name }}<br>
            <strong>Bid Amount:</strong> ${{ number_format($application->bid_amount, 2) }}<br>
        </div>

        <p><strong>Proposal:</strong></p>
        <div class="detail">{{ $application->proposal }}</div>

        <a href="{{ url('/client/jobs/' . $application->job_id) }}" class="btn">
            Review Application
        </a>
    </div>
    <div class="footer">FreelanceHub — You received this because you posted a job.</div>
</body>
</html>