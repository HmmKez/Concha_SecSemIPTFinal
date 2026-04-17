<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">{{ $job->title }} — Applications</h2>
            @if($job->acceptedApplication)
                <a href="{{ route('client.jobs.contract', $job) }}"
                   class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                    Download Contract PDF
                </a>
            @endif
        </div>
    </x-slot>
    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        {{-- Job Details --}}
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-600">{{ $job->description }}</p>
            <div class="mt-3 flex gap-6 text-sm text-gray-500">
                <span>Budget: <strong>${{ number_format($job->budget, 2) }}</strong></span>
                <span>Deadline: <strong>{{ $job->deadline->format('M d, Y') }}</strong></span>
                <span>Status:
                    <strong class="
                        {{ $job->status === 'open' ? 'text-green-600' : '' }}
                        {{ $job->status === 'ongoing' ? 'text-blue-600' : '' }}
                        {{ $job->status === 'completed' ? 'text-gray-500' : '' }}
                    ">{{ ucfirst($job->status) }}</strong>
                </span>
                @if($job->category)
                    <span>Category: <strong>{{ $job->category }}</strong></span>
                @endif
            </div>
        </div>

        {{-- Applications --}}
        <h3 class="text-lg font-semibold text-gray-700">
            Applications ({{ $applications->count() }})
        </h3>

        @forelse($applications as $app)
        <div class="bg-white p-5 rounded shadow border-l-4
            {{ $app->status === 'accepted' ? 'border-green-500' : '' }}
            {{ $app->status === 'rejected' ? 'border-red-400' : '' }}
            {{ $app->status === 'pending'  ? 'border-gray-300' : '' }}">
            <div class="flex justify-between items-start gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3">
                        <p class="font-semibold text-gray-800">{{ $app->freelancer->name }}</p>
                        <a href="{{ route('freelancer.public-profile', $app->freelancer) }}"
                           class="text-xs text-indigo-500 hover:underline" target="_blank">
                            View Portfolio ↗
                        </a>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">
                        Bid: <strong>${{ number_format($app->bid_amount, 2) }}</strong>
                        · Applied {{ $app->created_at->diffForHumans() }}
                    </p>
                    <p class="mt-2 text-gray-600 text-sm">{{ $app->proposal }}</p>
                </div>
                <div class="flex flex-col gap-2 text-sm shrink-0">
                    <span class="px-2 py-1 rounded-full text-xs font-medium text-center
                        {{ $app->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $app->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $app->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}">
                        {{ ucfirst($app->status) }}
                    </span>
                    @if($app->status === 'pending')
                        <form method="POST" action="{{ route('client.jobs.accept', [$job, $app]) }}">
                            @csrf
                            <button class="w-full bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                Accept
                            </button>
                        </form>
                        <form method="POST" action="{{ route('client.jobs.reject', [$job, $app]) }}">
                            @csrf
                            <button class="w-full bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Reject
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
            <div class="bg-white p-8 rounded shadow text-center text-gray-400">
                No applications yet.
            </div>
        @endforelse
    </div>
</x-app-layout>