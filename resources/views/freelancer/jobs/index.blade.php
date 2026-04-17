<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Browse Jobs</h2></x-slot>
    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @forelse($jobs as $job)
        <div class="bg-white p-5 rounded shadow hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-semibold text-gray-800 text-lg">{{ $job->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1">Posted by {{ $job->client->name }} · {{ $job->applications_count }} applicants</p>
                    <p class="text-gray-600 mt-2 text-sm line-clamp-2">{{ $job->description }}</p>
                </div>
                <div class="text-right ml-6 shrink-0">
                    <p class="text-lg font-bold text-indigo-600">${{ number_format($job->budget, 2) }}</p>
                    <p class="text-xs text-gray-400">Due {{ $job->deadline->format('M d, Y') }}</p>
                    <a href="{{ route('freelancer.jobs.show', $job) }}"
                       class="mt-2 inline-block bg-indigo-600 text-white px-4 py-1 rounded text-sm hover:bg-indigo-700">
                        View & Apply
                    </a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-400">No open jobs available.</p>
        @endforelse
        <div>{{ $jobs->links() }}</div>
    </div>
</x-app-layout>