<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-8 text-gray-900 dark:text-gray-100">

                    {{-- Header & Actions --}}
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('product.index') }}" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-400 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            <h2 class="text-2xl font-bold tracking-tight">Product Detail</h2>
                        </div>

                        {{-- Action Buttons menggunakan Component Berjalan --}}
                        <div class="flex items-center gap-4">
                            @can('manage-category')
                                <x-edit-product :url="route('product.edit', $product->id)" />
                                <x-delete-product :url="route('product.delete', $product->id)" />
                            @endcan
                        </div>
                    </div>

                    {{-- Detail Card --}}
                    <div class="rounded-xl border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">
                        
                        {{-- Nama Produk --}}
                        <div class="flex px-6 py-5">
                            <div class="w-1/3 text-sm font-medium text-gray-500 uppercase tracking-wider">Name</div>
                            <div class="w-2/3 text-sm font-semibold">{{ $product->name }}</div>
                        </div>

                        {{-- Kategori (TAMBAHAN WAJIB) --}}
                        <div class="flex px-6 py-5">
                            <div class="w-1/3 text-sm font-medium text-gray-500 uppercase tracking-wider">Category</div>
                            <div class="w-2/3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </div>
                        </div>

                        {{-- Quantity dengan Badge (Sesuai Gambar Sebelumnya) --}}
                        <div class="flex px-6 py-5">
                            <div class="w-1/3 text-sm font-medium text-gray-500 uppercase tracking-wider">Quantity</div>
                            <div class="w-2/3">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full font-bold text-xs
                                    {{ $product->quantity < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                    {{ $product->quantity }}
                                </span>
                            </div>
                        </div>

                        {{-- Harga --}}
                        <div class="flex px-6 py-5">
                            <div class="w-1/3 text-sm font-medium text-gray-500 uppercase tracking-wider">Price</div>
                            <div class="w-2/3 text-sm font-mono font-bold text-indigo-600">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                        </div>

                        {{-- Owner / Creator --}}
                        <div class="flex px-6 py-5 border-b-0">
                            <div class="w-1/3 text-sm font-medium text-gray-500 uppercase tracking-wider">Owner</div>
                            <div class="w-2/3 text-sm text-gray-600 dark:text-gray-400">
                                {{ $product->user->name ?? '-' }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>