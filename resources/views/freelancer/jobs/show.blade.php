<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">{{ $job->title }}</h2></x-slot>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-600">{{ $job->description }}</p>
            <div class="mt-4 flex gap-6 text-sm text-gray-500">
                <span>Budget: <strong>${{ number_format($job->budget,2) }}</strong></span>
                <span>Deadline: <strong>{{ $job->deadline->format('M d, Y') }}</strong></span>
                @if($job->category)<span>Category: <strong>{{ $job->category }}</strong></span>@endif
            </div>
        </div>
        @if($alreadyApplied)
            <div class="p-4 bg-blue-50 text-blue-700 rounded">You have already applied to this job.</div>
        @else
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Submit Your Application</h3>
            <form method="POST" action="{{ route('freelancer.jobs.apply', $job) }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Proposal</label>
                        <textarea name="proposal" rows="5" minlength="50"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm"
                            placeholder="Describe why you're the best fit (min 50 chars)..." required>{{ old('proposal') }}</textarea>
                        @error('proposal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Bid ($)</label>
                        <input type="number" name="bid_amount" value="{{ old('bid_amount') }}" min="1"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('bid_amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</x-app-layout>