<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('inventory.stock-movements.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight">Record Stock Movement</h2>
                <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold tracking-wider">Inventory / Stock / New Record</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-lg flex items-center">
                    <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    Stock Movement Details
                </div>
                <div class="p-8">
                    <form method="POST" action="{{ route('inventory.stock-movements.store') }}" class="space-y-6">
                        @csrf
                        
                        <div>
                            <x-input-label for="product_id" value="Select Product" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                            <select id="product_id" name="product_id" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm" required>
                                <option value="">Choose a product from inventory</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="movement_type" value="Movement Type" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach(['IN', 'OUT', 'ADJUST'] as $type)
                                        <label class="relative flex cursor-pointer rounded-xl border border-gray-200 bg-white p-3 shadow-sm focus:outline-none hover:border-indigo-200 transition-all">
                                            <input type="radio" name="movement_type" value="{{ $type }}" class="sr-only" @checked($loop->first)>
                                            <span class="flex flex-1 items-center justify-center">
                                                <span class="block text-xs font-black uppercase tracking-widest text-gray-900">{{ $type }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('movement_type')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="movement_date" value="Transaction Date" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <x-text-input id="movement_date" name="movement_date" type="date" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm font-medium" value="{{ old('movement_date', now()->toDateString()) }}" required />
                                <x-input-error :messages="$errors->get('movement_date')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="qty" value="Quantity" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                            <x-text-input id="qty" name="qty" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 font-black text-lg text-gray-900" required placeholder="0.00" />
                            <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="notes" value="Notes / Reference" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                            <textarea id="notes" name="notes" rows="3" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm" placeholder="Additional details or reference number...">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-50">
                            <a href="{{ route('inventory.stock-movements.index') }}" class="px-6 py-3 bg-white border border-gray-200 rounded-xl font-bold text-xs text-gray-500 uppercase tracking-widest hover:bg-gray-50 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-lg shadow-indigo-200">
                                Save Movement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
