<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Freelancer Dashboard</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Card --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold text-gray-800">
                    Welcome back, {{ auth()->user()->name }} 👋
                </h3>
                <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->email }}
                    @if(auth()->user()->location) · 📍 {{ auth()->user()->location }}@endif
                </p>
                @if(auth()->user()->bio)
                    <p class="text-gray-600 mt-3 text-sm">{{ auth()->user()->bio }}</p>
                @else
                    <p class="text-sm text-gray-400 mt-2 italic">
                        Your bio is empty.
                        <a href="{{ route('freelancer.profile.edit') }}" class="text-indigo-500 hover:underline">Add one now</a>
                        — it shows on your resume PDF and public portfolio.
                    </p>
                @endif
                @if(auth()->user()->skills)
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach(explode(',', auth()->user()->skills) as $skill)
                            <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs">
                                {{ trim($skill) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Stats --}}
            @php
                $totalApps    = auth()->user()->applications()->count();
                $acceptedApps = auth()->user()->applications()->where('status', 'accepted')->count();
                $pendingApps  = auth()->user()->applications()->where('status', 'pending')->count();
                $portfolioCount = auth()->user()->portfolios()->count();
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded shadow text-center">
                    <p class="text-3xl font-bold text-indigo-600">{{ $totalApps }}</p>
                    <p class="text-sm text-gray-500 mt-1">Total Applications</p>
                </div>
                <div class="bg-white p-5 rounded shadow text-center">
                    <p class="text-3xl font-bold text-green-600">{{ $acceptedApps }}</p>
                    <p class="text-sm text-gray-500 mt-1">Accepted</p>
                </div>
                <div class="bg-white p-5 rounded shadow text-center">
                    <p class="text-3xl font-bold text-yellow-500">{{ $pendingApps }}</p>
                    <p class="text-sm text-gray-500 mt-1">Pending</p>
                </div>
                <div class="bg-white p-5 rounded shadow text-center">
                    <p class="text-3xl font-bold text-blue-500">{{ $portfolioCount }}</p>
                    <p class="text-sm text-gray-500 mt-1">Portfolio Items</p>
                </div>
            </div>

            {{-- QR Code + actions (single card, no duplicates) --}}
            <div class="bg-white p-6 rounded shadow flex flex-col sm:flex-row items-center gap-6">
                <div class="shrink-0">
                    <div class="bg-white border border-gray-200 rounded-lg p-3 shadow-sm inline-block">
                        {!! QrCode::size(130)->format('svg')->generate(route('freelancer.public-profile', auth()->user()->id)) !!}
                    </div>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-800 text-lg">Your Portfolio QR Code</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Share this QR code so clients can instantly view your public portfolio.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('freelancer.public-profile', auth()->user()) }}" target="_blank"
                           class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                            View Public Profile ↗
                        </a>
                        <a href="{{ route('freelancer.resume') }}"
                           class="border border-indigo-300 text-indigo-600 px-4 py-2 rounded hover:bg-indigo-50 text-sm">
                            Download Resume PDF
                        </a>
                        <a href="{{ route('freelancer.profile.edit') }}"
                           class="border border-gray-300 text-gray-600 px-4 py-2 rounded hover:bg-gray-50 text-sm">
                            Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('freelancer.jobs.index') }}"
                   class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                    <div class="bg-indigo-100 text-indigo-600 rounded-full p-3 text-xl">💼</div>
                    <div>
                        <p class="font-semibold text-gray-800">Browse Jobs</p>
                        <p class="text-xs text-gray-500">Find new opportunities</p>
                    </div>
                </a>
                <a href="{{ route('freelancer.applications.index') }}"
                   class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                    <div class="bg-green-100 text-green-600 rounded-full p-3 text-xl">📋</div>
                    <div>
                        <p class="font-semibold text-gray-800">My Applications</p>
                        <p class="text-xs text-gray-500">Track your proposals</p>
                    </div>
                </a>
                <a href="{{ route('freelancer.portfolio.index') }}"
                   class="bg-white p-5 rounded shadow hover:shadow-md transition flex items-center gap-4">
                    <div class="bg-blue-100 text-blue-600 rounded-full p-3 text-xl">🖼️</div>
                    <div>
                        <p class="font-semibold text-gray-800">My Portfolio</p>
                        <p class="text-xs text-gray-500">Manage your work samples</p>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>