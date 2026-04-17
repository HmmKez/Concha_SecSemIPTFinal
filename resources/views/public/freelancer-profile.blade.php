<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $user->name }}'s Portfolio</h2>
    </x-slot>
    <div class="py-12 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">

        {{-- Profile card --}}
        <div class="bg-white p-6 rounded shadow flex flex-col sm:flex-row gap-6 items-start">
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                @if($user->location)
                    <p class="text-sm text-gray-500 mt-1">📍 {{ $user->location }}</p>
                @endif
                @if($user->phone)
                    <p class="text-sm text-gray-500">📞 {{ $user->phone }}</p>
                @endif
                @if($user->bio)
                    <p class="text-gray-600 mt-3">{{ $user->bio }}</p>
                @endif
                @if($user->skills)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach(explode(',', $user->skills) as $skill)
                            <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs">
                                {{ trim($skill) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- QR Code --}}
            <div class="shrink-0 flex flex-col items-center gap-2">
                <div class="bg-white border border-gray-200 rounded-lg p-3 shadow-sm">
                    {!! QrCode::size(150)->format('svg')->generate(route('freelancer.public-profile', $user->id)) !!}
                </div>
                <p class="text-xs text-gray-400 text-center">Scan to view portfolio</p>
            </div>
        </div>

        {{-- Portfolio grid --}}
        <h3 class="text-lg font-semibold text-gray-700">Projects ({{ $portfolios->count() }})</h3>

        @if($portfolios->isEmpty())
            <div class="bg-white p-8 rounded shadow text-center text-gray-400">
                No portfolio items yet.
            </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($portfolios as $item)
            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition">
                @if($item->image)
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-indigo-50 to-indigo-100
                                flex items-center justify-center text-indigo-300 text-4xl">
                        🖼️
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $item->description }}</p>
                    @if($item->technologies)
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach(explode(',', $item->technologies) as $tech)
                                <span class="bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded text-xs">
                                    {{ trim($tech) }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                    @if($item->project_url)
                        <a href="{{ $item->project_url }}" target="_blank"
                           class="mt-3 inline-block text-sm text-blue-500 hover:underline">
                            View Project ↗
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>