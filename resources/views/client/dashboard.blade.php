<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Client Dashboard</h2>
            <a href="{{ route('client.jobs.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                + Post a Job
            </a>
        </div>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Welcome --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold text-gray-800">
                Welcome back, {{ auth()->user()->name }} 🧑‍💼
            </h3>
            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->email }}</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_jobs'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-green-600">{{ $stats['open_jobs'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Open</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-blue-500">{{ $stats['ongoing_jobs'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Ongoing</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-gray-400">{{ $stats['completed_jobs'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Completed</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-yellow-500">{{ $stats['total_apps'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Applications</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-orange-500">{{ $stats['pending_apps'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Pending Review</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Recent Jobs --}}
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">My Recent Jobs</h3>
                    <a href="{{ route('client.jobs.index') }}" class="text-sm text-indigo-500 hover:underline">
                        View all
                    </a>
                </div>
                @forelse($recentJobs as $job)
                <div class="flex justify-between items-center py-3 border-b border-gray-50 last:border-0">
                    <div>
                        <a href="{{ route('client.jobs.show', $job) }}"
                           class="font-medium text-gray-800 hover:text-indigo-600 text-sm">
                            {{ $job->title }}
                        </a>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $job->applications_count }} applicant(s) · Due {{ $job->deadline->format('M d') }}
                        </p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                        {{ ucfirst($job->status) }}
                    </span>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400">
                    <p class="text-sm">No jobs yet.</p>
                    <a href="{{ route('client.jobs.create') }}" class="text-indigo-500 hover:underline text-sm mt-1 inline-block">
                        Post your first job
                    </a>
                </div>
                @endforelse
            </div>

            {{-- Pending Applications --}}
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">Pending Applications</h3>
                    <a href="{{ route('client.jobs.index') }}" class="text-sm text-indigo-500 hover:underline">
                        View jobs
                    </a>
                </div>
                @forelse($recentApplications as $app)
                <div class="flex justify-between items-start py-3 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $app->freelancer->name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Applied to: <span class="text-gray-600">{{ $app->job->title }}</span>
                        </p>
                        <p class="text-xs text-gray-400">
                            Bid: <strong class="text-gray-600">${{ number_format($app->bid_amount, 2) }}</strong>
                            · {{ $app->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <a href="{{ route('client.jobs.show', $app->job) }}"
                       class="text-indigo-500 hover:underline text-xs shrink-0 ml-4">
                        Review ↗
                    </a>
                </div>
                @empty
                <div class="text-center py-8 text-gray-400 text-sm">
                    No pending applications.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('client.jobs.create') }}"
               class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                <div class="bg-indigo-100 text-indigo-600 rounded-full p-3 text-xl">📝</div>
                <div>
                    <p class="font-semibold text-gray-800">Post a Job</p>
                    <p class="text-xs text-gray-500">Find the right talent</p>
                </div>
            </a>
            <a href="{{ route('client.jobs.index') }}"
               class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                <div class="bg-blue-100 text-blue-600 rounded-full p-3 text-xl">💼</div>
                <div>
                    <p class="font-semibold text-gray-800">Manage Jobs</p>
                    <p class="text-xs text-gray-500">View all your postings</p>
                </div>
            </a>
            <a href="{{ route('client.freelancers.index') }}"
               class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                <div class="bg-green-100 text-green-600 rounded-full p-3 text-xl">👥</div>
                <div>
                    <p class="font-semibold text-gray-800">Browse Freelancers</p>
                    <p class="text-xs text-gray-500">Hire talent directly</p>
                </div>
            </a>
        </div>

    </div>
</x-app-layout>