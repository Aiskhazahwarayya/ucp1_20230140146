<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-6">Edit Category</h2>

                <form action="{{ route('category.update', $category->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category Name</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" 
                            class="w-full mt-1 px-4 py-2 rounded-lg border border-gray-300 dark:bg-gray-700 dark:text-white" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('category.index') }}" class="px-4 py-2 border rounded-lg">Cancel</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>