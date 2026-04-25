<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Kotak Luar --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-10 text-gray-900 dark:text-gray-100">
                    
                    {{-- Kotak Role Sesuai Gambar --}}
                    <div class="bg-gray-100 dark:bg-gray-700/30 p-10 rounded-xl">
                        <p class="text-lg">
                            Role: <span class="font-bold">{{ ucfirst(Auth::user()->role) }}</span>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>