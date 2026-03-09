<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
            ->select('products.*', 'categories.name as category_name', 'units.code as unit_code')
            ->orderByDesc('products.id')
            ->paginate(10);

        return view('inventory.products.index', compact('products'));
    }

    public function create()
    {
        $categories = DB::table('categories')->orderBy('name')->get();
        $units = DB::table('units')->orderBy('name')->get();

        return view('inventory.products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        DB::table('products')->insert([
            'sku' => $validated['sku'],
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'cost_price' => $validated['cost_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 0,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('inventory.products.index')->with('status', 'Product created.');
    }

    public function edit(string $id)
    {
        $product = DB::table('products')->where('id', $id)->firstOrFail();
        $categories = DB::table('categories')->orderBy('name')->get();
        $units = DB::table('units')->orderBy('name')->get();

        return view('inventory.products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku,'.$id],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        DB::table('products')->where('id', $id)->update([
            'sku' => $validated['sku'],
            'name' => $validated['name'],
            'category_id' => $validated['category_id'] ?? null,
            'unit_id' => $validated['unit_id'] ?? null,
            'cost_price' => $validated['cost_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 0,
            'description' => $validated['description'] ?? null,
            'updated_at' => now(),
        ]);

        return redirect()->route('inventory.products.index')->with('status', 'Product updated.');
    }

    public function destroy(string $id)
    {
        DB::table('products')->where('id', $id)->delete();

        return redirect()->route('inventory.products.index')->with('status', 'Product deleted.');
    }
}
