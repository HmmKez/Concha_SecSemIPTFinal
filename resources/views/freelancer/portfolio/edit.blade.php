<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Edit Portfolio Item</h2></x-slot>
    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('freelancer.portfolio.update', $portfolio) }}"
                  enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" value="{{ old('title', $portfolio->title) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="4"
                                  class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('description', $portfolio->description) }}</textarea>
                    </div>
                    <div>
                        @if($portfolio->image)
                            <p class="text-sm text-gray-500 mb-2">Current image:</p>
                            <img src="{{ $portfolio->image_url }}" class="h-32 rounded mb-2 object-cover">
                        @endif
                        <label class="block text-sm font-medium text-gray-700">Replace Image</label>
                        <input type="file" name="image" accept="image/*"
                               class="mt-1 w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4 file:rounded
                                      file:border-0 file:text-sm file:font-medium
                                      file:bg-indigo-50 file:text-indigo-700">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Project URL</label>
                        <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Technologies Used</label>
                        <input type="text" name="technologies" value="{{ old('technologies', $portfolio->technologies) }}"
                               class="mt-1 w-full border-gray-300 rounded shadow-sm">
                    </div>
                    <button type="submit"
                            class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>