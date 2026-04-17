<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Browse Freelancers</h2>
    </x-slot>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Search --}}
        <form method="GET" action="{{ route('client.freelancers.index') }}" class="mb-6">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name, skill, or location..."
                       class="flex-1 border-gray-300 rounded-lg shadow-sm text-sm">
                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 text-sm">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('client.freelancers.index') }}"
                       class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-200 text-sm">
                        Clear
                    </a>
                @endif
            </div>
        </form>

        {{-- Results count --}}
        <p class="text-sm text-gray-500 mb-4">
            {{ $freelancers->total() }} freelancer(s) found
            @if(request('search')) for "{{ request('search') }}" @endif
        </p>

        {{-- Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($freelancers as $freelancer)
            <div class="bg-white rounded-lg shadow hover:shadow-md transition overflow-hidden">
                <div class="p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $freelancer->name }}</h3>
                            @if($freelancer->location)
                                <p class="text-xs text-gray-400 mt-0.5">📍 {{ $freelancer->location }}</p>
                            @endif
                        </div>
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">
                            {{ $freelancer->accepted_count }} hired
                        </span>
                    </div>

                    @if($freelancer->bio)
                        <p class="text-sm text-gray-500 mt-3 line-clamp-2">{{ $freelancer->bio }}</p>
                    @else
                        <p class="text-sm text-gray-300 mt-3 italic">No bio provided.</p>
                    @endif

                    @if($freelancer->skills)
                        <div class="mt-3 flex flex-wrap gap-1">
                            @foreach(array_slice(explode(',', $freelancer->skills), 0, 4) as $skill)
                                <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-xs">
                                    {{ trim($skill) }}
                                </span>
                            @endforeach
                            @if(count(explode(',', $freelancer->skills)) > 4)
                                <span class="text-xs text-gray-400">+{{ count(explode(',', $freelancer->skills)) - 4 }} more</span>
                            @endif
                        </div>
                    @endif

                    <div class="mt-4 flex items-center justify-between text-xs text-gray-400">
                        <span>{{ $freelancer->portfolios_count }} portfolio item(s)</span>
                    </div>
                </div>

                <div class="border-t border-gray-100 px-5 py-3 flex gap-3">
                    <a href="{{ route('freelancer.public-profile', $freelancer) }}" target="_blank"
                       class="flex-1 text-center bg-indigo-600 text-white py-1.5 rounded hover:bg-indigo-700 text-sm">
                        View Portfolio
                    </a>
                    <a href="{{ route('client.jobs.create') }}"
                       class="flex-1 text-center border border-gray-200 text-gray-600 py-1.5 rounded hover:bg-gray-50 text-sm">
                        Post a Job
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16 text-gray-400">
                <p class="text-lg">No freelancers found.</p>
                @if(request('search'))
                    <p class="text-sm mt-1">Try a different search term.</p>
                @endif
            </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $freelancers->links() }}</div>
    </div>
</x-app-layout>