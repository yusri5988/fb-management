<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight uppercase tracking-tight text-indigo-900">Sales Register</h2>
                <p class="text-sm text-gray-500 mt-1 font-medium tracking-tight uppercase tracking-widest text-[10px]">Accounting / Revenue Tracking</p>
            </div>
            <div class="mt-4 md:mt-0 flex flex-wrap gap-2">
                <a href="{{ route('accounting.sales.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all shadow-lg shadow-indigo-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add Sales
                </a>
                <a href="{{ route('accounting.expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl font-black text-[10px] text-gray-600 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition-all">
                    Add Expense
                </a>
                <a href="{{ route('accounting.cashflow.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl font-black text-[10px] text-gray-600 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition-all">
                    Cashflow
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm transition-all">
                    <svg class="w-5 h-5 mr-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="text-xs font-bold uppercase tracking-wide">{{ session('status') }}</span>
                </div>
            @endif

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-black tracking-widest">
                            <tr>
                                <th class="px-6 py-5">Sales Number</th>
                                <th class="px-6 py-5">Date</th>
                                <th class="px-6 py-5">Customer</th>
                                <th class="px-6 py-5 text-right">Total Amount</th>
                                <th class="px-6 py-5"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($sales as $item)
                                <tr class="hover:bg-indigo-50/30 transition-colors group">
                                    <td class="px-6 py-4">
                                        <span class="font-mono text-[10px] font-black bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg border border-indigo-100 uppercase tracking-tighter">{{ $item->sales_number }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500 font-medium whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($item->sales_date)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-black text-gray-900">
                                        {{ $item->customer_name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100 italic">
                                            RM {{ number_format($item->total, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('accounting.sales.edit', $item->id) }}" class="p-2 text-indigo-400 hover:text-indigo-700 hover:bg-white rounded-xl border border-transparent hover:border-indigo-100 transition-all shadow-none hover:shadow-sm" title="Edit Record">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <form method="POST" action="{{ route('accounting.sales.destroy', $item->id) }}" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-400 hover:text-rose-700 hover:bg-white rounded-xl border border-transparent hover:border-rose-100 transition-all shadow-none hover:shadow-sm" onclick="return confirm('Permanently delete this sales record?')" title="Delete Record">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center text-gray-400 italic bg-gray-50/30">
                                        <div class="flex flex-col items-center">
                                            <div class="p-4 rounded-full bg-white shadow-sm border border-gray-100 mb-4 text-indigo-200">
                                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <span class="text-[10px] font-black uppercase tracking-[0.2em]">No sales records found in register</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($sales->hasPages())
                    <div class="px-6 py-5 bg-gray-50/50 border-t border-gray-100">
                        {{ $sales->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
