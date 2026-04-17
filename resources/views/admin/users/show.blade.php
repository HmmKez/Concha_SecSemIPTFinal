<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">User: {{ $user->name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 text-sm">
                    Edit User
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 text-sm">
                    Back
                </a>
            </div>
        </div>
    </x-slot>
    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Profile --}}
        <div class="bg-white p-6 rounded shadow">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Name:</span> <strong>{{ $user->name }}</strong></div>
                <div><span class="text-gray-500">Email:</span> <strong>{{ $user->email }}</strong></div>
                <div><span class="text-gray-500">Role:</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $user->role === 'client' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $user->role === 'freelancer' ? 'bg-purple-100 text-purple-700' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div><span class="text-gray-500">Joined:</span> <strong>{{ $user->created_at->format('M d, Y') }}</strong></div>
                @if($user->location)
                <div><span class="text-gray-500">Location:</span> <strong>{{ $user->location }}</strong></div>
                @endif
                @if($user->phone)
                <div><span class="text-gray-500">Phone:</span> <strong>{{ $user->phone }}</strong></div>
                @endif
                @if($user->skills)
                <div class="col-span-2">
                    <span class="text-gray-500">Skills:</span>
                    <div class="mt-1 flex flex-wrap gap-1">
                        @foreach(explode(',', $user->skills) as $skill)
                            <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-xs">{{ trim($skill) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                @if($user->bio)
                <div class="col-span-2"><span class="text-gray-500">Bio:</span> {{ $user->bio }}</div>
                @endif
            </div>
        </div>

        {{-- Jobs Posted (clients) --}}
        @if($jobsPosted->count())
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-gray-700 mb-3">Jobs Posted ({{ $jobsPosted->count() }})</h3>
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase border-b">
                    <tr>
                        <th class="pb-2 text-left">Title</th>
                        <th class="pb-2 text-left">Budget</th>
                        <th class="pb-2 text-left">Applicants</th>
                        <th class="pb-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($jobsPosted as $job)
                    <tr>
                        <td class="py-2">{{ $job->title }}</td>
                        <td class="py-2">${{ number_format($job->budget, 2) }}</td>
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
        @endif

        {{-- Applications (freelancers) --}}
        @if($applications->count())
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-gray-700 mb-3">Applications ({{ $applications->count() }})</h3>
            <table class="w-full text-sm">
                <thead class="text-xs text-gray-500 uppercase border-b">
                    <tr>
                        <th class="pb-2 text-left">Job</th>
                        <th class="pb-2 text-left">Bid</th>
                        <th class="pb-2 text-left">Status</th>
                        <th class="pb-2 text-left">Applied</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($applications as $app)
                    <tr>
                        <td class="py-2">{{ $app->job->title }}</td>
                        <td class="py-2">${{ number_format($app->bid_amount, 2) }}</td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 rounded-full text-xs
                                {{ $app->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $app->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $app->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="py-2 text-gray-400">{{ $app->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Portfolio --}}
        @if($user->portfolios->count())
        <div class="bg-white p-6 rounded shadow">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-gray-700">Portfolio ({{ $user->portfolios->count() }})</h3>
                <a href="{{ route('freelancer.public-profile', $user) }}"
                   target="_blank" class="text-indigo-500 hover:underline text-sm">
                    View Public Profile ↗
                </a>
            </div>
            <div class="grid grid-cols-3 gap-4">
                @foreach($user->portfolios as $item)
                <div class="border border-gray-100 rounded-lg overflow-hidden">
                    @if($item->image)
                        <img src="{{ $item->image_url }}" class="w-full h-28 object-cover">
                    @else
                        <div class="w-full h-28 bg-gray-100 flex items-center justify-center text-gray-400 text-xs">
                            No image
                        </div>
                    @endif
                    <div class="p-2">
                        <p class="text-xs font-medium text-gray-700">{{ $item->title }}</p>
                        @if($item->technologies)
                            <p class="text-xs text-indigo-500 mt-0.5">{{ $item->technologies }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</x-app-layout>