<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseHead;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('expenseHead', 'createdBy')->latest()->paginate(15);

        return view('admin.expenses.index', compact('expenses'));
    }

    public function create()
    {
        $expenseHeads = ExpenseHead::where('status', true)->get();

        return view('admin.expenses.create', compact('expenseHeads'));
    }

    public function store(StoreExpenseRequest $request)
    {
        try {
            $data = $request->validated();
            $data['expense_no'] = 'EXP-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            Expense::create($data);

            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create expense: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $expense = Expense::with('expenseHead', 'createdBy')->findOrFail($id);

        return view('admin.expenses.show', compact('expense'));
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $expenseHeads = ExpenseHead::where('status', true)->get();

        return view('admin.expenses.edit', compact('expense', 'expenseHeads'));
    }

    public function update(StoreExpenseRequest $request, $id)
    {
        try {
            $expense = Expense::findOrFail($id);
            $expense->update($request->validated());

            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update expense: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $expense = Expense::findOrFail($id);
            $expense->delete();

            return redirect()->route('admin.expenses.index')
                ->with('success', 'Expense deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete expense: ' . $e->getMessage());
        }
    }
}
