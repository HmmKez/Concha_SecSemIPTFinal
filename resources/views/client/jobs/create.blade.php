<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Post a New Job</h2></x-slot>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('client.jobs.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Title</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="5"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm" required>{{ old('description') }}</textarea>
                        @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Budget ($)</label>
                            <input type="number" name="budget" value="{{ old('budget') }}" min="1"
                                class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                            @error('budget')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline') }}"
                                class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                            @error('deadline')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category</label>
                        <input type="text" name="category" value="{{ old('category') }}"
                            placeholder="e.g. Web Development, Design..."
                            class="mt-1 w-full border-gray-300 rounded shadow-sm">
                    </div>
                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Post Job
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>