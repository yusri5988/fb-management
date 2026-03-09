<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = DB::table('stock_movements as sm')
            ->join('products as p', 'p.id', '=', 'sm.product_id')
            ->select(
                'sm.*',
                'p.name as product_name',
                'p.sku',
                DB::raw('(SELECT SUM(qty) FROM stock_movements as sm2 WHERE sm2.product_id = sm.product_id AND sm2.id <= sm.id) as balance')
            )
            ->orderByDesc('sm.id')
            ->paginate(15);

        return view('inventory.stock-movements.index', compact('movements'));
    }

    public function create()
    {
        $products = DB::table('products')->orderBy('name')->get();

        return view('inventory.stock-movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'movement_type' => ['required', 'in:IN,OUT,ADJUST'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'movement_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $signedQty = $validated['movement_type'] === 'OUT' ? -abs((float) $validated['qty']) : (float) $validated['qty'];

        DB::table('stock_movements')->insert([
            'product_id' => $validated['product_id'],
            'movement_type' => $validated['movement_type'],
            'qty' => $signedQty,
            'movement_date' => $validated['movement_date'],
            'notes' => $validated['notes'] ?? null,
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('inventory.stock-movements.index')->with('status', 'Stock movement added.');
    }

    public function destroy(string $id)
    {
        DB::table('stock_movements')->where('id', $id)->delete();

        return redirect()->route('inventory.stock-movements.index')->with('status', 'Stock movement deleted.');
    }
}
