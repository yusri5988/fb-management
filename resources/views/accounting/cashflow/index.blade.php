<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight">Cashflow Statement</h2>
                <p class="text-sm text-gray-500 mt-1 font-medium tracking-tight">Financial movement summary and net balance.</p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-2">
                <a href="{{ route('accounting.sales.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-lg shadow-indigo-200">
                    Add Sales
                </a>
                <a href="{{ route('accounting.expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-bold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all">
                    Add Expense
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Filter Section -->
            <div class="bg-white p-6 shadow-sm border border-gray-100 rounded-2xl">
                <form method="GET" class="flex flex-col md:flex-row md:items-end gap-4">
                    <div class="flex-1">
                        <x-input-label for="from" value="From Date" class="text-[10px] font-bold uppercase text-gray-400 mb-1" />
                        <x-text-input type="date" name="from" id="from" value="{{ $from }}" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-sm" />
                    </div>
                    <div class="flex-1">
                        <x-input-label for="to" value="To Date" class="text-[10px] font-bold uppercase text-gray-400 mb-1" />
                        <x-text-input type="date" name="to" id="to" value="{{ $to }}" class="block w-full border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm text-sm" />
                    </div>
                    <button type="submit" class="px-6 py-3 bg-gray-900 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-black transition-all shadow-md">
                        Update Report
                    </button>
                </form>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 shadow-sm border border-gray-100 rounded-2xl flex items-center">
                    <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Cash In</p>
                        <h4 class="text-xl font-black text-gray-900">RM {{ number_format($totalCashIn, 2) }}</h4>
                    </div>
                </div>

                <div class="bg-white p-6 shadow-sm border border-gray-100 rounded-2xl flex items-center">
                    <div class="p-3 rounded-xl bg-rose-50 text-rose-600 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Cash Out</p>
                        <h4 class="text-xl font-black text-gray-900">RM {{ number_format($totalCashOut, 2) }}</h4>
                    </div>
                </div>

                <div class="bg-indigo-600 p-6 shadow-lg rounded-2xl flex items-center text-white">
                    <div class="p-3 rounded-xl bg-white/20 text-white mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-widest">Net Cashflow</p>
                        <h4 class="text-xl font-black">RM {{ number_format($netCashflow, 2) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Statement Table -->
            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-bold tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Transaction Date</th>
                                <th class="px-6 py-4">Type</th>
                                <th class="px-6 py-4">Description</th>
                                <th class="px-6 py-4 text-right">Cash In</th>
                                <th class="px-6 py-4 text-right">Cash Out</th>
                                <th class="px-6 py-4 text-right bg-gray-50">Running Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse ($statement as $row)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-600">
                                        {{ \Carbon\Carbon::parse($row->txn_date)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black border uppercase tracking-widest {{ str_contains(strtolower($row->txn_type), 'in') ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100' }}">
                                            {{ $row->txn_type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-900 font-bold">
                                        {{ $row->description ?: '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-emerald-600 font-bold">
                                        {{ $row->cash_in ? 'RM '.number_format($row->cash_in, 2) : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-rose-600 font-bold">
                                        {{ $row->cash_out ? 'RM '.number_format($row->cash_out, 2) : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-black text-gray-900 bg-gray-50/30">
                                        RM {{ number_format($row->balance, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic bg-gray-50/30">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span class="font-medium uppercase tracking-widest text-[10px]">No cashflow data for this period.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
