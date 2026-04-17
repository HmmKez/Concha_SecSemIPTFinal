<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-indigo-600 text-lg">
                        FreelanceHub
                    </a>
                </div>

                <!-- Nav Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('admin.dashboard') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('admin.users.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Users
                            </a>
                            <a href="{{ route('admin.jobs.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('admin.jobs.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Jobs
                            </a>
                            <a href="{{ route('admin.reports') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('admin.reports') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Reports
                            </a>

                        @elseif(auth()->user()->isClient())
                            <a href="{{ route('client.dashboard') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('client.dashboard') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('client.jobs.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('client.jobs.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                My Jobs
                            </a>
                                <a href="{{ route('client.freelancers.index') }}"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                                {{ request()->routeIs('client.freelancers.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                    Freelancers
                                </a>
                                
                        @elseif(auth()->user()->isFreelancer())
                            <a href="{{ route('freelancer.dashboard') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('freelancer.dashboard') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('freelancer.jobs.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('freelancer.jobs.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Browse Jobs
                            </a>
                            <a href="{{ route('freelancer.applications.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('freelancer.applications.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                My Applications
                            </a>
                            <a href="{{ route('freelancer.portfolio.index') }}"
                               class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                               {{ request()->routeIs('freelancer.portfolio.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Portfolio
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ auth()->user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        @if(auth()->user()->isFreelancer())
                            <x-dropdown-link :href="route('freelancer.profile.edit')">
                                Edit Profile
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('freelancer.public-profile', auth()->user())">
                                Public Portfolio
                            </x-dropdown-link>
                        @endif

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        @auth
            @if(auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jobs.index')" :active="request()->routeIs('admin.jobs.*')">Jobs</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports')">Reports</x-responsive-nav-link>

            @elseif(auth()->user()->isClient())
                <x-responsive-nav-link :href="route('client.dashboard')" :active="request()->routeIs('client.dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.jobs.index')" :active="request()->routeIs('client.jobs.*')">My Jobs</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.freelancers.index')" :active="request()->routeIs('client.freelancers.*')">Freelancers</x-responsive-nav-link>
            @elseif(auth()->user()->isFreelancer())
                <x-responsive-nav-link :href="route('freelancer.dashboard')" :active="request()->routeIs('freelancer.dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('freelancer.jobs.index')" :active="request()->routeIs('freelancer.jobs.*')">Browse Jobs</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('freelancer.applications.index')" :active="request()->routeIs('freelancer.applications.*')">My Applications</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('freelancer.portfolio.index')" :active="request()->routeIs('freelancer.portfolio.*')">Portfolio</x-responsive-nav-link>
            @endif
        @endauth

        <!-- Mobile Profile & Logout -->
        @auth
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ auth()->user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>