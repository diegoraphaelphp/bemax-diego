<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('categories.index') }}" 
               class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-white hover:bg-gray-200 dark:hover:bg-gray-600 min-h-[120px] flex flex-col items-center justify-center">
                <div class="text-4xl mb-2">📁</div>
                <div>Categories</div>
            </a>
            <a href="{{ route('products.index') }}" 
               class="p-4 bg-gray-100 dark:bg-gray-700 rounded-lg text-center text-white hover:bg-gray-200 dark:hover:bg-gray-600 min-h-[120px] flex flex-col items-center justify-center">
                <div class="text-4xl mb-2">📦</div>
                <div>Products</div>
            </a>
        </div>
    </div>
</div>
</x-app-layout>
