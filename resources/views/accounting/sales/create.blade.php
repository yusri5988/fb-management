<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('accounting.sales.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-400 hover:text-indigo-600 hover:border-indigo-100 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight text-indigo-900">Add New Sales</h2>
                <p class="text-xs text-gray-500 mt-0.5 uppercase font-semibold tracking-wider">Accounting / Sales Register / New Entry</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/30 text-gray-900 font-bold text-lg flex items-center">
                    <svg class="w-5 h-5 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sales Transaction Details
                </div>
                <div class="p-8">
                    <form method="POST" action="{{ route('accounting.sales.store') }}" class="space-y-6">
                        @csrf
                        <div>
                            <x-input-label for="customer_name" value="Customer Name" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                            <x-text-input id="customer_name" name="customer_name" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm" value="{{ old('customer_name') }}" placeholder="e.g. John Doe (Leave blank for generic)" />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="sales_date" value="Transaction Date" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <x-text-input id="sales_date" name="sales_date" type="date" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm font-medium" value="{{ old('sales_date', now()->toDateString()) }}" required />
                                <x-input-error :messages="$errors->get('sales_date')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="total" value="Total Amount" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-gray-400 text-sm font-bold">RM</span>
                                    </div>
                                    <x-text-input id="total" name="total" type="number" step="0.01" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm pl-11 pr-4 py-3 font-black text-emerald-600 bg-emerald-50/10" value="{{ old('total') }}" required placeholder="0.00" />
                                </div>
                                <x-input-error :messages="$errors->get('total')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notes" value="Internal Notes" class="text-xs font-bold uppercase text-gray-500 mb-1.5" />
                            <textarea id="notes" name="notes" rows="3" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm px-4 py-3 text-sm" placeholder="Any additional information about this sale...">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-50">
                            <a href="{{ route('accounting.sales.index') }}" class="px-6 py-3 bg-white border border-gray-200 rounded-xl font-bold text-xs text-gray-500 uppercase tracking-widest hover:bg-gray-50 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-lg shadow-indigo-200">
                                Save Transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
