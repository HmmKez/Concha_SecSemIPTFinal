<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Add Portfolio Item</h2></x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('freelancer.portfolio.store') }}"
                  enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                        @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="4"
                                  class="mt-1 w-full border-gray-300 rounded shadow-sm" required>{{ old('description') }}</textarea>
                        @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Project Image</label>
                        <input type="file" name="image" accept="image/*"
                               class="mt-1 w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4 file:rounded
                                      file:border-0 file:text-sm file:font-medium
                                      file:bg-indigo-50 file:text-indigo-700
                                      hover:file:bg-indigo-100">
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — max 2MB</p>
                        @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Project URL</label>
                        <input type="url" name="project_url" value="{{ old('project_url') }}"
                               placeholder="https://..."
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        @error('project_url')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Technologies Used</label>
                        <input type="text" name="technologies" value="{{ old('technologies') }}"
                               placeholder="e.g. Laravel, Vue.js, MySQL"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                    </div>
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Save Portfolio Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>