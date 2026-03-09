<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = DB::table('expenses')->orderByDesc('expense_date')->paginate(12);

        return view('accounting.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('accounting.expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:255'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
        ]);

        DB::table('expenses')->insert([
            'expense_number' => 'EXP-'.strtoupper(Str::random(8)),
            'expense_date' => $validated['expense_date'],
            'category' => $validated['category'] ?? null,
            'vendor' => $validated['vendor'] ?? null,
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('accounting.expenses.index')->with('status', 'Expense recorded.');
    }

    public function edit(string $id)
    {
        $expense = DB::table('expenses')->where('id', $id)->firstOrFail();

        return view('accounting.expenses.edit', compact('expense'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'category' => ['nullable', 'string', 'max:255'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
        ]);

        DB::table('expenses')->where('id', $id)->update([
            'expense_date' => $validated['expense_date'],
            'category' => $validated['category'] ?? null,
            'vendor' => $validated['vendor'] ?? null,
            'amount' => $validated['amount'],
            'description' => $validated['description'] ?? null,
            'updated_at' => now(),
        ]);

        return redirect()->route('accounting.expenses.index')->with('status', 'Expense updated.');
    }

    public function destroy(string $id)
    {
        DB::table('expenses')->where('id', $id)->delete();

        return redirect()->route('accounting.expenses.index')->with('status', 'Expense deleted.');
    }
}
