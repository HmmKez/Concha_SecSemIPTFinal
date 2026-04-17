<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">My Jobs</h2>
            <a href="{{ route('client.jobs.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                + Post Job
            </a>
        </div>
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
                        <th class="px-4 py-3 text-left">Budget</th>
                        <th class="px-4 py-3 text-left">Deadline</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Applicants</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jobs as $job)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $job->title }}</td>
                        <td class="px-4 py-3">${{ number_format($job->budget, 2) }}</td>
                        <td class="px-4 py-3">{{ $job->deadline->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                                {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                                {{ ucfirst($job->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $job->applications_count }}</td>
                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('client.jobs.show', $job) }}" class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ route('client.jobs.edit', $job) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('client.jobs.destroy', $job) }}" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete this job?')" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">No jobs posted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $jobs->links() }}</div>
    </div>
</x-app-layout>