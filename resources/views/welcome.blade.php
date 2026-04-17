<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreelanceHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-100 px-6 py-4 flex justify-between items-center">
        <span class="font-bold text-indigo-600 text-xl">FreelanceHub</span>
        <div class="flex gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-gray-600 hover:text-indigo-600 px-4 py-2 text-sm">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                    Get Started
                </a>
            @endauth
        </div>
    </nav>

    {{-- Hero --}}
    <section class="max-w-5xl mx-auto px-6 py-24 text-center">
        <h1 class="text-5xl font-bold text-gray-900 leading-tight">
            Find Talent. <span class="text-indigo-600">Get Hired.</span>
        </h1>
        <p class="mt-6 text-xl text-gray-500 max-w-2xl mx-auto">
            FreelanceHub connects clients with skilled freelancers.
            Post jobs, showcase your portfolio, and land your next project.
        </p>
        <div class="mt-10 flex justify-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 text-lg font-medium">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 text-lg font-medium">
                    Start for Free
                </a>
                <a href="{{ route('login') }}"
                   class="bg-white border border-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-50 text-lg font-medium">
                    Sign In
                </a>
            @endauth
        </div>
    </section>

    {{-- Features --}}
    <section class="max-w-5xl mx-auto px-6 pb-24">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">💼</div>
                <h3 class="font-semibold text-lg text-gray-800">Post Jobs</h3>
                <p class="text-gray-500 mt-2 text-sm">
                    Clients post projects with budgets and deadlines.
                    Receive proposals from top freelancers instantly.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">🖼️</div>
                <h3 class="font-semibold text-lg text-gray-800">Showcase Portfolio</h3>
                <p class="text-gray-500 mt-2 text-sm">
                    Freelancers build stunning portfolios with images and
                    project links. Share via QR code.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">✅</div>
                <h3 class="font-semibold text-lg text-gray-800">Get Hired</h3>
                <p class="text-gray-500 mt-2 text-sm">
                    Apply to jobs, get accepted, and download your
                    contract PDF — all in one place.
                </p>
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="bg-white border-t border-gray-100 py-20">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">How It Works</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-lg font-semibold text-indigo-600 mb-4">For Clients</h3>
                    <ol class="space-y-3 text-gray-600 text-sm">
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">1</span>
                            Register and post your job with budget and deadline
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">2</span>
                            Receive proposals from freelancers with bids
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">3</span>
                            Review portfolios and accept the best candidate
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">4</span>
                            Download the job contract PDF automatically
                        </li>
                    </ol>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-indigo-600 mb-4">For Freelancers</h3>
                    <ol class="space-y-3 text-gray-600 text-sm">
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">1</span>
                            Register and build your portfolio with images
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">2</span>
                            Browse open jobs and submit your proposal
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">3</span>
                            Get notified by email when accepted
                        </li>
                        <li class="flex gap-3">
                            <span class="bg-indigo-100 text-indigo-700 rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold shrink-0">4</span>
                            Share your QR code portfolio with clients
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-gray-400 text-center py-8 text-sm">
        <p>© {{ date('Y') }} FreelanceHub. Built with Laravel.</p>
    </footer>

</body>
</html>