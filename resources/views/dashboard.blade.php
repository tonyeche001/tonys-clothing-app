<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   <h3 class="text-lg font-semobold mb-2">Products</h3>
                   <p class="text-grey-600 mb-4">Manage your shop products.</p>
                   <a href="{{route('products.index')}}" class="bg-slate-700 text-white px-4 py-2 rounded inline-block">
                    Manage Products
                   </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
