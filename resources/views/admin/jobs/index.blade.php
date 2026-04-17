<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Manage Jobs</h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Client</th>
                        <th class="px-4 py-3 text-left">Budget</th>
                        <th class="px-4 py-3 text-left">Deadline</th>
                        <th class="px-4 py-3 text-left">Applicants</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jobs as $job)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ Str::limit($job->title, 30) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $job->client->name }}</td>
                        <td class="px-4 py-3">${{ number_format($job->budget, 2) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $job->deadline->format('M d, Y') }}</td>
                        <td class="px-4 py-3">{{ $job->applications_count }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('admin.jobs.show', $job) }}"
                               class="text-indigo-600 hover:underline">View</a>
                            <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete this job and all its applications?')"
                                        class="text-red-500 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400">No jobs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $jobs->links() }}</div>
    </div>
</x-app-layout>