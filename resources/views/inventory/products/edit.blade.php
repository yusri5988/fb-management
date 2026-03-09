<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('inventory.products.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight">Edit Product</h2>
                <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold tracking-wider">Inventory / Products / {{ $product->sku }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('inventory.products.update', $product->id) }}" class="space-y-8">
                @csrf @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Basic Info -->
                    <div class="lg:col-span-2 space-y-8">
                        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                            <div class="p-6 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-sm uppercase tracking-wider">
                                General Information
                            </div>
                            <div class="p-6 space-y-6">
                                <div>
                                    <x-input-label for="name" value="Product Name" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <x-text-input id="name" name="name" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3" value="{{ old('name', $product->name) }}" required />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="description" value="Description" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <textarea id="description" name="description" rows="4" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm">{{ old('description', $product->description) }}</textarea>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <x-input-label for="category_id" value="Category" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                        <select id="category_id" name="category_id" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                    </div>
                                    <div>
                                        <x-input-label for="unit_id" value="Unit of Measure" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                        <select id="unit_id" name="unit_id" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm">
                                            <option value="">Select Unit</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}" @selected(old('unit_id', $product->unit_id) == $unit->id)>{{ $unit->name }} ({{ $unit->code }})</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                            <div class="p-6 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-sm uppercase tracking-wider text-emerald-600">
                                Pricing & Valuation
                            </div>
                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="cost_price" value="Cost Price" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-gray-400 text-sm">RM</span>
                                        </div>
                                        <x-text-input id="cost_price" name="cost_price" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm pl-11 pr-4 py-3 font-semibold text-gray-600" value="{{ old('cost_price', $product->cost_price) }}" />
                                    </div>
                                    <x-input-error :messages="$errors->get('cost_price')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="selling_price" value="Selling Price" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-gray-400 text-sm">RM</span>
                                        </div>
                                        <x-text-input id="selling_price" name="selling_price" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm pl-11 pr-4 py-3 font-bold text-indigo-700 bg-indigo-50/30 border-indigo-100" value="{{ old('selling_price', $product->selling_price) }}" required />
                                    </div>
                                    <x-input-error :messages="$errors->get('selling_price')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Stats/Settings -->
                    <div class="space-y-8">
                        <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                            <div class="p-6 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-sm uppercase tracking-wider">
                                Inventory Controls
                            </div>
                            <div class="p-6 space-y-6">
                                <div>
                                    <x-input-label for="sku" value="SKU / Item Code" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <x-text-input id="sku" name="sku" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 font-mono text-xs uppercase bg-gray-50" value="{{ old('sku', $product->sku) }}" required />
                                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="min_stock" value="Minimum Stock Alert" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                    <x-text-input id="min_stock" name="min_stock" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm font-semibold text-rose-600" value="{{ old('min_stock', $product->min_stock) }}" />
                                    <p class="mt-2 text-[10px] text-gray-400 italic">System will alert when stock falls below this level.</p>
                                    <x-input-error :messages="$errors->get('min_stock')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <div class="bg-indigo-600 rounded-2xl shadow-lg p-6 text-white overflow-hidden relative">
                            <h3 class="text-lg font-bold mb-2">Update Product</h3>
                            <p class="text-indigo-100 text-sm mb-6 font-medium">Review all information before saving changes to the system.</p>
                            <button type="submit" class="inline-flex items-center justify-center w-full px-4 py-3 bg-white text-indigo-600 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-indigo-50 transition-all shadow-lg">
                                Save Changes
                            </button>
                            <a href="{{ route('inventory.products.index') }}" class="inline-flex items-center justify-center w-full px-4 py-3 mt-3 bg-indigo-700 text-indigo-100 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-800 transition-all">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
