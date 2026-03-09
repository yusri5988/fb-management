<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashflowController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date', 'before_or_equal:to'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();

        $sales = DB::table('sales_registers')
            ->selectRaw('id as source_id, sales_date as txn_date, ? as txn_type, total as amount, notes as description', ['Cash In'])
            ->whereBetween('sales_date', [$from, $to])
            ->get();

        $expenses = DB::table('expenses')
            ->selectRaw('id as source_id, expense_date as txn_date, ? as txn_type, amount, description', ['Cash Out'])
            ->whereBetween('expense_date', [$from, $to])
            ->get();

        $transactions = $sales
            ->concat($expenses)
            ->sortBy([
                ['txn_date', 'asc'],
                ['txn_type', 'asc'],
                ['source_id', 'asc'],
            ])
            ->values();

        $runningBalance = 0;
        $statement = $transactions->map(function ($item) use (&$runningBalance) {
            $amount = (float) $item->amount;
            $cashIn = $item->txn_type === 'Cash In' ? $amount : 0;
            $cashOut = $item->txn_type === 'Cash Out' ? $amount : 0;
            $runningBalance += $cashIn - $cashOut;

            return (object) [
                'txn_date' => $item->txn_date,
                'txn_type' => $item->txn_type,
                'description' => $item->description,
                'cash_in' => $cashIn,
                'cash_out' => $cashOut,
                'balance' => $runningBalance,
            ];
        });

        return view('accounting.cashflow.index', [
            'from' => $from,
            'to' => $to,
            'totalCashIn' => $statement->sum('cash_in'),
            'totalCashOut' => $statement->sum('cash_out'),
            'netCashflow' => $statement->sum('cash_in') - $statement->sum('cash_out'),
            'statement' => $statement,
        ]);
    }
}
