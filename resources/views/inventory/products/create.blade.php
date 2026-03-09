<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('inventory.products.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight">Add New Product</h2>
                <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold tracking-wider">Inventory / Products / Create</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-lg">
                    Product Information
                </div>
                <div class="p-8">
                    <form method="POST" action="{{ route('inventory.products.store') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <x-input-label for="name" value="Product Name" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <x-text-input id="name" name="name" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3" value="{{ old('name') }}" required placeholder="e.g. Classic Beef Burger" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="sku" value="SKU / Item Code" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <x-text-input id="sku" name="sku" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 font-mono text-sm uppercase" value="{{ old('sku') }}" required placeholder="BURGER-001" />
                                <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="selling_price" value="Selling Price (RM)" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-gray-400 text-sm">RM</span>
                                    </div>
                                    <x-text-input id="selling_price" name="selling_price" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm pl-11 pr-4 py-3 font-semibold" value="{{ old('selling_price', 0) }}" required />
                                </div>
                                <x-input-error :messages="$errors->get('selling_price')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-50 mt-8">
                            <a href="{{ route('inventory.products.index') }}" class="px-6 py-3 bg-white border border-gray-200 rounded-xl font-bold text-xs text-gray-500 uppercase tracking-widest hover:bg-gray-50 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-lg shadow-indigo-200">
                                Save Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
