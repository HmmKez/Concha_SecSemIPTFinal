<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FreelanceHub') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">

    <div class="min-h-screen flex">

        {{-- Left panel (decorative) --}}
        <div class="hidden lg:flex lg:w-1/2 bg-indigo-600 flex-col justify-between p-12">
            <div>
                <a href="/" class="text-white text-2xl font-bold">FreelanceHub</a>
                <p class="text-indigo-200 text-sm mt-1">The freelance platform built for results.</p>
            </div>

            <div class="space-y-6">
                <div class="bg-white/10 rounded-xl p-5 text-white">
                    <p class="text-sm italic text-indigo-100">
                        "I landed 3 projects in my first week. The platform made it incredibly easy
                        to showcase my portfolio and connect with clients."
                    </p>
                    <p class="mt-3 text-xs text-indigo-200 font-medium">— Maria S., Full Stack Developer</p>
                </div>
                <div class="bg-white/10 rounded-xl p-5 text-white">
                    <p class="text-sm italic text-indigo-100">
                        "We hired a designer within 24 hours. The proposal system is clean
                        and the contract PDF made everything official instantly."
                    </p>
                    <p class="mt-3 text-xs text-indigo-200 font-medium">— James T., Startup Founder</p>
                </div>
            </div>

            <div class="flex gap-8 text-white">
                <div>
                    <p class="text-3xl font-bold">500+</p>
                    <p class="text-indigo-200 text-xs mt-1">Freelancers</p>
                </div>
                <div>
                    <p class="text-3xl font-bold">200+</p>
                    <p class="text-indigo-200 text-xs mt-1">Jobs Posted</p>
                </div>
                <div>
                    <p class="text-3xl font-bold">98%</p>
                    <p class="text-indigo-200 text-xs mt-1">Satisfaction</p>
                </div>
            </div>
        </div>

        {{-- Right panel (form) --}}
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md mx-auto">
                {{ $slot }}
            </div>
        </div>

    </div>

</body>
</html>