<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">My Portfolio</h2>
            <a href="{{ route('freelancer.portfolio.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                + Add Item
            </a>
        </div>
    </x-slot>
    <div class="py-12 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($portfolios as $item)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($item->image)
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                        No Image
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $item->description }}</p>
                    @if($item->technologies)
                        <p class="text-xs text-indigo-600 mt-2">{{ $item->technologies }}</p>
                    @endif
                    <div class="mt-3 flex gap-3 text-sm">
                        <a href="{{ route('freelancer.portfolio.edit', $item) }}"
                           class="text-yellow-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('freelancer.portfolio.destroy', $item) }}">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this item?')"
                                    class="text-red-500 hover:underline">Delete</button>
                        </form>
                        @if($item->project_url)
                            <a href="{{ $item->project_url }}" target="_blank"
                               class="text-blue-500 hover:underline ml-auto">View Project ↗</a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center text-gray-400 py-16">
                No portfolio items yet. Add your first one!
            </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $portfolios->links() }}</div>
    </div>
</x-app-layout>