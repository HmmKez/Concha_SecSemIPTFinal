<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit User: {{ $user->name }}</h2>
    </x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Role</label>
                        <select name="role" class="mt-1 w-full border-gray-300 rounded shadow-sm">
                            @foreach(['admin', 'client', 'freelancer'] as $r)
                                <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>
                                    {{ ucfirst($r) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bio</label>
                        <textarea name="bio" rows="3"
                                  class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('bio', $user->bio) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Skills</label>
                        <input type="text" name="skills" value="{{ old('skills', $user->skills) }}"
                               placeholder="e.g. Laravel, Vue.js, MySQL"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <input type="text" name="location" value="{{ old('location', $user->location) }}"
                                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit"
                                class="flex-1 bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                            Save Changes
                        </button>
                        <a href="{{ route('admin.users.index') }}"
                           class="flex-1 text-center bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>