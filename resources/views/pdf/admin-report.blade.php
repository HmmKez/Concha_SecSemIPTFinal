<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; margin: 40px; font-size: 13px; }
        .header { background: #1e1b4b; color: white; padding: 25px; margin: -40px -40px 30px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0 0; opacity: 0.7; }
        .stats { display: flex; gap: 15px; margin-bottom: 30px; }
        .stat-box { flex: 1; background: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 8px; padding: 15px; text-align: center; }
        .stat-box .number { font-size: 28px; font-weight: bold; color: #4f46e5; }
        .stat-box .label { font-size: 11px; color: #6b7280; margin-top: 4px; }
        .section h3 { color: #1e1b4b; border-bottom: 2px solid #e5e7eb; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th { background: #1e1b4b; color: white; padding: 8px 12px; text-align: left; }
        td { padding: 8px 12px; border-bottom: 1px solid #f3f4f6; }
        tr:hover td { background: #f9fafb; }
        .badge-open      { background: #dcfce7; color: #16a34a; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
        .badge-ongoing   { background: #dbeafe; color: #1d4ed8; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
        .badge-completed { background: #f3f4f6; color: #374151; padding: 2px 8px; border-radius: 4px; font-size: 10px; }
        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Report</h1>
        <p>FreelanceHub · Generated {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="number">{{ $totalUsers }}</div>
            <div class="label">Total Users</div>
        </div>
        <div class="stat-box">
            <div class="number">{{ $totalJobs }}</div>
            <div class="label">Total Jobs</div>
        </div>
        <div class="stat-box">
            <div class="number">{{ $completedJobs }}</div>
            <div class="label">Completed Jobs</div>
        </div>
        <div class="stat-box">
            <div class="number">{{ $totalApplications }}</div>
            <div class="label">Applications</div>
        </div>
    </div>

    <div class="section">
        <h3>All Jobs</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Client</th>
                    <th>Budget</th>
                    <th>Applicants</th>
                    <th>Status</th>
                    <th>Posted</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td>{{ $job->id }}</td>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->client->name }}</td>
                    <td>${{ number_format($job->budget, 2) }}</td>
                    <td>{{ $job->applications_count }}</td>
                    <td><span class="badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span></td>
                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        FreelanceHub Admin Report · Confidential
    </div>
</body>
</html>