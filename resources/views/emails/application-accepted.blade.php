<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #16a34a; color: white; padding: 20px; border-radius: 8px 8px 0 0; }
        .body { background: #f9fafb; padding: 20px; border: 1px solid #e5e7eb; }
        .footer { padding: 15px 20px; font-size: 12px; color: #9ca3af; }
        .btn { display: inline-block; background: #16a34a; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; margin-top: 15px; }
        .detail { background: white; padding: 12px; border-radius: 6px; margin: 10px 0; border: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0">🎉 Your Application Was Accepted!</h2>
    </div>
    <div class="body">
        <p>Hi <strong>{{ $application->freelancer->name }}</strong>,</p>
        <p>Great news! The client has accepted your application.</p>

        <div class="detail">
            <strong>Job:</strong> {{ $application->job->title }}<br>
            <strong>Client:</strong> {{ $application->job->client->name }}<br>
            <strong>Your Bid:</strong> ${{ number_format($application->bid_amount, 2) }}<br>
            <strong>Deadline:</strong> {{ $application->job->deadline->format('M d, Y') }}<br>
        </div>

        <a href="{{ url('/freelancer/my-applications') }}" class="btn">
            View My Applications
        </a>
    </div>
    <div class="footer">FreelanceHub — Best of luck with your project!</div>
</body>
</html>