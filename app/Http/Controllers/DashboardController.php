<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $lowStockProducts = DB::table('products')
            ->leftJoin('stock_movements', 'products.id', '=', 'stock_movements.product_id')
            ->select(
                'products.name',
                'products.sku',
                'products.min_stock',
                DB::raw('COALESCE(SUM(stock_movements.qty), 0) as current_stock')
            )
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.min_stock')
            ->havingRaw('COALESCE(SUM(stock_movements.qty), 0) <= products.min_stock')
            ->orderBy('current_stock')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'stats' => [
                'products' => DB::table('products')->count(),
                'pending_delivery_orders' => DB::table('delivery_orders')->whereNotIn('status', ['delivered', 'cancelled'])->count(),
                'sales_this_month' => DB::table('sales_registers')
                    ->whereMonth('sales_date', now()->month)
                    ->whereYear('sales_date', now()->year)
                    ->sum('total'),
                'total_expenses_month' => DB::table('expenses')
                    ->whereMonth('expense_date', now()->month)
                    ->whereYear('expense_date', now()->year)
                    ->sum('amount'),
            ],
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
