<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Admin Dashboard</h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_users'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Users</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-blue-500">{{ $stats['total_clients'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Clients</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-purple-500">{{ $stats['total_freelancers'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Freelancers</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-gray-600">{{ $stats['total_jobs'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Total Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-green-600">{{ $stats['open_jobs'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Open Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-yellow-500">{{ $stats['ongoing_jobs'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Ongoing Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-gray-400">{{ $stats['completed_jobs'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Completed Jobs</p>
            </div>
            <div class="bg-white p-5 rounded shadow text-center">
                <p class="text-3xl font-bold text-teal-500">{{ $stats['total_apps'] }}</p>
                <p class="text-sm text-gray-500 mt-1">Applications</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Recent Jobs --}}
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">Recent Jobs</h3>
                    <a href="{{ route('admin.jobs.index') }}" class="text-sm text-indigo-500 hover:underline">View all</a>
                </div>
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase border-b">
                        <tr>
                            <th class="pb-2 text-left">Title</th>
                            <th class="pb-2 text-left">Client</th>
                            <th class="pb-2 text-left">Apps</th>
                            <th class="pb-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentJobs as $job)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 font-medium">
                                <a href="{{ route('admin.jobs.show', $job) }}" class="hover:text-indigo-600">
                                    {{ Str::limit($job->title, 25) }}
                                </a>
                            </td>
                            <td class="py-2 text-gray-500">{{ $job->client->name }}</td>
                            <td class="py-2">{{ $job->applications_count }}</td>
                            <td class="py-2">
                                <span class="px-2 py-0.5 rounded-full text-xs
                                    {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                                    {{ ucfirst($job->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Top Freelancers --}}
            <div class="bg-white p-6 rounded shadow">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">Top Freelancers</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-500 hover:underline">View all</a>
                </div>
                <table class="w-full text-sm">
                    <thead class="text-xs text-gray-500 uppercase border-b">
                        <tr>
                            <th class="pb-2 text-left">Name</th>
                            <th class="pb-2 text-left">Accepted Jobs</th>
                            <th class="pb-2 text-left">Portfolio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($topFreelancers as $freelancer)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 font-medium">
                                <a href="{{ route('admin.users.show', $freelancer) }}" class="hover:text-indigo-600">
                                    {{ $freelancer->name }}
                                </a>
                            </td>
                            <td class="py-2">
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs">
                                    {{ $freelancer->accepted_count }}
                                </span>
                            </td>
                            <td class="py-2">
                                <a href="{{ route('freelancer.public-profile', $freelancer) }}"
                                   target="_blank" class="text-indigo-500 hover:underline text-xs">
                                    View ↗
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Users --}}
        <div class="bg-white p-6 rounded shadow">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-700">Recently Registered Users</h3>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-500 hover:underline">View all</a>
            </div>
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase border-b">
                    <tr>
                        <th class="pb-2 text-left">Name</th>
                        <th class="pb-2 text-left">Email</th>
                        <th class="pb-2 text-left">Role</th>
                        <th class="pb-2 text-left">Joined</th>
                        <th class="pb-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentUsers as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 font-medium">{{ $user->name }}</td>
                        <td class="py-2 text-gray-500">{{ $user->email }}</td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $user->role === 'client' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $user->role === 'freelancer' ? 'bg-purple-100 text-purple-700' : '' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-2 text-gray-400">{{ $user->created_at->diffForHumans() }}</td>
                        <td class="py-2">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="text-indigo-500 hover:underline text-xs">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>