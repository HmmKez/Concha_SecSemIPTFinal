<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Reports</h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Stats Overview --}}
        @php
            $totalUsers    = \App\Models\User::count();
            $totalJobs     = \App\Models\Job::count();
            $completedJobs = \App\Models\Job::where('status', 'completed')->count();
            $totalApps     = \App\Models\Application::count();
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-indigo-600">{{ $totalUsers }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Users</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $totalJobs }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-green-600">{{ $completedJobs }}</p>
                <p class="text-sm text-gray-500 mt-1">Completed Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-yellow-500">{{ $totalApps }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Applications</p>
            </div>
        </div>

        {{-- Top Freelancers --}}
        @php
            $topFreelancers = \App\Models\User::where('role', 'freelancer')
                ->withCount(['applications as accepted_count' => function($q) {
                    $q->where('status', 'accepted');
                }])
                ->orderByDesc('accepted_count')
                ->take(5)
                ->get();
        @endphp
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Top Freelancers by Accepted Jobs</h3>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Freelancer</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Accepted Jobs</th>
                        <th class="px-4 py-3 text-left">Portfolio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topFreelancers as $freelancer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $freelancer->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $freelancer->email }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $freelancer->accepted_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('freelancer.public-profile', $freelancer) }}"
                               class="text-indigo-500 hover:underline text-xs" target="_blank">
                                View Portfolio ↗
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-400">No data yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Jobs with most applicants --}}
        @php
            $popularJobs = \App\Models\Job::withCount('applications')
                ->orderByDesc('applications_count')
                ->take(5)
                ->with('client')
                ->get();
        @endphp
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Most Applied Jobs</h3>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Job Title</th>
                        <th class="px-4 py-3 text-left">Client</th>
                        <th class="px-4 py-3 text-left">Budget</th>
                        <th class="px-4 py-3 text-left">Applicants</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($popularJobs as $job)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $job->title }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $job->client->name }}</td>
                        <td class="px-4 py-3">${{ number_format($job->budget, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $job->applications_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-400">No jobs yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Export --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Export</h3>
            <p class="text-sm text-gray-500 mb-4">Download a full report including all jobs and statistics.</p>
            <a href="{{ route('admin.reports.pdf') }}"
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded hover:bg-indigo-700 text-sm font-medium">
                Download Full Report PDF
            </a>
        </div>

    </div>
</x-app-layout>