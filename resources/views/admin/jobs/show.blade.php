<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Job: {{ $job->title }}</h2>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Delete this job?')"
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">
                        Delete Job
                    </button>
                </form>
                <a href="{{ route('admin.jobs.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                    Back
                </a>
            </div>
        </div>
    </x-slot>
    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white p-6 rounded shadow">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Client:</span> <strong>{{ $job->client->name }}</strong></div>
                <div><span class="text-gray-500">Budget:</span> <strong>${{ number_format($job->budget, 2) }}</strong></div>
                <div><span class="text-gray-500">Deadline:</span> <strong>{{ $job->deadline->format('M d, Y') }}</strong></div>
                <div><span class="text-gray-500">Category:</span> <strong>{{ $job->category ?? 'N/A' }}</strong></div>
                <div><span class="text-gray-500">Status:</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $job->status === 'open' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $job->status === 'ongoing' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $job->status === 'completed' ? 'bg-gray-100 text-gray-600' : '' }}">
                        {{ ucfirst($job->status) }}
                    </span>
                </div>
                <div><span class="text-gray-500">Posted:</span> <strong>{{ $job->created_at->format('M d, Y') }}</strong></div>
            </div>
            <div class="mt-4">
                <span class="text-gray-500 text-sm">Description:</span>
                <p class="mt-1 text-gray-700">{{ $job->description }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-gray-700 mb-4">
                Applications ({{ $job->applications->count() }})
            </h3>
            @forelse($job->applications as $app)
            <div class="border-b border-gray-100 py-3 last:border-0">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-medium text-gray-800">{{ $app->freelancer->name }}</p>
                        <p class="text-sm text-gray-500">
                            Bid: ${{ number_format($app->bid_amount, 2) }}
                            · {{ $app->created_at->diffForHumans() }}
                        </p>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($app->proposal, 100) }}</p>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium shrink-0
                        {{ $app->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $app->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $app->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                        {{ ucfirst($app->status) }}
                    </span>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm">No applications yet.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>