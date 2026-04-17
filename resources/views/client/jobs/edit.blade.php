<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Edit Job</h2></x-slot>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('client.jobs.update', $job) }}">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Job Title</label>
                        <input type="text" name="title" value="{{ old('title', $job->title) }}"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="5"
                            class="mt-1 w-full border-gray-300 rounded shadow-sm">{{ old('description', $job->description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Budget ($)</label>
                            <input type="number" name="budget" value="{{ old('budget', $job->budget) }}"
                                class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline', $job->deadline->format('Y-m-d')) }}"
                                class="mt-1 w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 w-full border-gray-300 rounded shadow-sm">
                            @foreach(['open','ongoing','completed'] as $s)
                            <option value="{{ $s }}" {{ $job->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                        Update Job
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>