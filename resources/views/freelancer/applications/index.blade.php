<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">My Applications</h2>
    </x-slot>
    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Job</th>
                        <th class="px-4 py-3 text-left">Client</th>
                        <th class="px-4 py-3 text-left">My Bid</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Applied</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($applications as $app)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium">{{ $app->job->title }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $app->job->client->name }}</td>
                        <td class="px-4 py-3 text-gray-600">${{ number_format($app->bid_amount, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $app->status === 'accepted' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $app->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $app->status === 'pending'  ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-400">{{ $app->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('freelancer.applications.summary', $app) }}"
                               class="inline-block bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-1 rounded text-xs font-medium">
                                Download PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                            No applications yet. Browse jobs and start applying!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $applications->links() }}</div>
    </div>
</x-app-layout>