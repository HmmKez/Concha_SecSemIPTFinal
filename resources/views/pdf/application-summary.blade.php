<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; margin: 40px; font-size: 13px; }
        .header { text-align: center; border-bottom: 3px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #4f46e5; font-size: 22px; margin: 0; }
        .section { margin-bottom: 20px; }
        .section h3 { color: #4f46e5; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 12px; }
        tr:nth-child(even) { background: #f9fafb; }
        .label { color: #6b7280; width: 35%; }
        .status-accepted { color: #16a34a; font-weight: bold; }
        .status-pending  { color: #d97706; font-weight: bold; }
        .status-rejected { color: #dc2626; font-weight: bold; }
        .proposal-box { background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 6px; line-height: 1.7; }
        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Application Summary</h1>
        <p style="color:#6b7280; margin:5px 0 0">FreelanceHub · Generated {{ now()->format('F d, Y') }}</p>
    </div>

    <div class="section">
        <h3>Job Information</h3>
        <table>
            <tr><td class="label">Job Title</td><td>{{ $application->job->title }}</td></tr>
            <tr><td class="label">Budget</td><td>${{ number_format($application->job->budget, 2) }}</td></tr>
            <tr><td class="label">Deadline</td><td>{{ $application->job->deadline->format('F d, Y') }}</td></tr>
            <tr><td class="label">Client</td><td>{{ $application->job->client->name }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>Application Details</h3>
        <table>
            <tr><td class="label">Freelancer</td><td>{{ $application->freelancer->name }}</td></tr>
            <tr><td class="label">Bid Amount</td><td>${{ number_format($application->bid_amount, 2) }}</td></tr>
            <tr><td class="label">Applied On</td><td>{{ $application->created_at->format('F d, Y') }}</td></tr>
            <tr>
                <td class="label">Status</td>
                <td class="status-{{ $application->status }}">{{ ucfirst($application->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Proposal</h3>
        <div class="proposal-box">{{ $application->proposal }}</div>
    </div>

    <div class="footer">
        Application ID: #{{ $application->id }} · FreelanceHub
    </div>
</body>
</html>