<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold tracking-tight">Product List</h2>
                            <p class="text-sm text-gray-500 mt-1">Manage product inventory</p>
                        </div>
                        
                        {{-- COMPONENT ADD: Hanya Muncul untuk Admin --}}
                        @can('manage-category')
                            <x-add-product :url="route('product.create')" name="Product" />
                        @endcan
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">#</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">Name</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">Category</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">Qty</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">Price</th>
                                    <th class="px-6 py-4 text-left font-bold text-gray-600 uppercase">Owner</th>
                                    <th class="px-6 py-4 text-center font-bold text-gray-600 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                        <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 font-medium">{{ $product->name }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full font-bold text-xs {{ $product->quantity < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $product->quantity }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 font-mono text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $product->user->name ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-center gap-4">
                                                {{-- View Detail bisa diakses semua role --}}
                                                <a href="{{ route('product.show', $product->id) }}" class="text-gray-400 hover:text-gray-600 transition" title="View Detail">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                </a>

                                                {{-- COMPONENT EDIT & DELETE: Hanya Muncul untuk Admin --}}
                                                @can('manage-category')
                                                    <x-edit-product :url="route('product.edit', $product->id)" />
                                                    <x-delete-product :url="route('product.delete', $product->id)" />
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400">No products found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>