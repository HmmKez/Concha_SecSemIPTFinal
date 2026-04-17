<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit My Profile</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        <div class="bg-white p-6 rounded shadow">
            <p class="text-sm text-gray-500 mb-6">
                This information appears on your public portfolio and resume PDF.
            </p>
            <form method="POST" action="{{ route('freelancer.profile.update') }}">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bio</label>
                        <textarea name="bio" rows="4"
                                  placeholder="Tell clients about yourself, your experience, and what you do best..."
                                  class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Skills</label>
                        <input type="text" name="skills" value="{{ old('skills', $user->skills) }}"
                               placeholder="e.g. Laravel, Vue.js, MySQL, Figma"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        <p class="text-xs text-gray-400 mt-1">Separate skills with commas</p>
                        @error('skills')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <input type="text" name="location" value="{{ old('location', $user->location) }}"
                                   placeholder="e.g. Manila, Philippines"
                                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   placeholder="+63 912 345 6789"
                                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                                class="flex-1 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 font-medium">
                            Save Profile
                        </button>
                        <a href="{{ route('freelancer.dashboard') }}"
                           class="flex-1 text-center bg-gray-100 text-gray-700 py-2 rounded hover:bg-gray-200">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Preview card --}}
        <div class="mt-6 bg-white p-6 rounded shadow">
            <h3 class="font-semibold text-gray-700 mb-3">Resume Preview</h3>
            <p class="text-sm text-gray-500 mb-4">This is what will appear in your PDF resume.</p>
            <div class="border border-dashed border-gray-200 rounded-lg p-4 space-y-2">
                <p class="font-bold text-gray-800">{{ $user->name }}</p>
                <p class="text-sm text-gray-500">{{ $user->email }}
                    @if($user->location) · {{ $user->location }}@endif
                </p>
                @if($user->bio)
                    <p class="text-sm text-gray-600 mt-2">{{ $user->bio }}</p>
                @else
                    <p class="text-sm text-gray-300 italic">No bio yet — add one above.</p>
                @endif
                @if($user->skills)
                    <div class="flex flex-wrap gap-1 mt-2">
                        @foreach(explode(',', $user->skills) as $skill)
                            <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-xs">{{ trim($skill) }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-300 italic">No skills yet — add some above.</p>
                @endif
            </div>
            <div class="mt-4 flex gap-3">
                <a href="{{ route('freelancer.resume') }}"
                   class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                    Download Resume PDF
                </a>
                <a href="{{ route('freelancer.public-profile', $user) }}" target="_blank"
                   class="inline-block border border-gray-300 text-gray-600 px-4 py-2 rounded hover:bg-gray-50 text-sm">
                    View Public Profile ↗
                </a>
            </div>
        </div>
    </div>
</x-app-layout>