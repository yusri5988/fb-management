<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesRegisterController extends Controller
{
    public function index()
    {
        $sales = DB::table('sales_registers')
            ->leftJoin('customers', 'customers.id', '=', 'sales_registers.customer_id')
            ->select('sales_registers.*', 'customers.name as customer_name')
            ->orderByDesc('sales_registers.sales_date')
            ->paginate(12);

        return view('accounting.sales.index', compact('sales'));
    }

    public function create()
    {
        return view('accounting.sales.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'sales_date' => ['required', 'date'],
            'total' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated): void {
            DB::table('sales_registers')->insert([
                'sales_number' => 'SAL-'.strtoupper(Str::random(8)),
                'customer_id' => $this->resolveCustomerId($validated['customer_name'] ?? null),
                'sales_date' => $validated['sales_date'],
                'total' => (float) $validated['total'],
                'notes' => $validated['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('accounting.sales.index')->with('status', 'Sales record created.');
    }

    public function edit(string $id)
    {
        $sale = DB::table('sales_registers')
            ->leftJoin('customers', 'customers.id', '=', 'sales_registers.customer_id')
            ->where('sales_registers.id', $id)
            ->select('sales_registers.*', 'customers.name as customer_name')
            ->firstOrFail();

        return view('accounting.sales.edit', compact('sale'));
    }

    public function update(Request $request, string $id)
    {
        DB::table('sales_registers')->where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'sales_date' => ['required', 'date'],
            'total' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $id): void {
            DB::table('sales_registers')->where('id', $id)->update([
                'customer_id' => $this->resolveCustomerId($validated['customer_name'] ?? null),
                'sales_date' => $validated['sales_date'],
                'total' => (float) $validated['total'],
                'notes' => $validated['notes'] ?? null,
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('accounting.sales.index')->with('status', 'Sales record updated.');
    }

    public function destroy(string $id)
    {
        DB::table('sales_registers')->where('id', $id)->firstOrFail();
        DB::table('sales_registers')->where('id', $id)->delete();

        return redirect()->route('accounting.sales.index')->with('status', 'Sales record deleted.');
    }

    private function resolveCustomerId(?string $customerName): ?int
    {
        $normalizedName = trim((string) $customerName);

        if ($normalizedName === '') {
            return null;
        }

        $existingId = DB::table('customers')
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($normalizedName)])
            ->value('id');

        if ($existingId) {
            return (int) $existingId;
        }

        return (int) DB::table('customers')->insertGetId([
            'name' => $normalizedName,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
