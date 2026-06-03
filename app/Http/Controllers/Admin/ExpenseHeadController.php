<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseHeadRequest;
use App\Models\ExpenseHead;

class ExpenseHeadController extends Controller
{
    public function index()
    {
        $expenseHeads = ExpenseHead::withCount('expenses')->paginate(10);

        return view('admin.expense-heads.index', compact('expenseHeads'));
    }

    public function create()
    {
        return view('admin.expense-heads.create');
    }

    public function store(StoreExpenseHeadRequest $request)
    {
        try {
            ExpenseHead::create($request->validated());

            return redirect()->route('admin.expense-heads.index')
                ->with('success', 'Expense head created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create expense head: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $expenseHead = ExpenseHead::with('expenses')->findOrFail($id);

        return view('admin.expense-heads.show', compact('expenseHead'));
    }

    public function edit($id)
    {
        $expenseHead = ExpenseHead::findOrFail($id);

        return view('admin.expense-heads.edit', compact('expenseHead'));
    }

    public function update(StoreExpenseHeadRequest $request, $id)
    {
        try {
            $expenseHead = ExpenseHead::findOrFail($id);
            $expenseHead->update($request->validated());

            return redirect()->route('admin.expense-heads.index')
                ->with('success', 'Expense head updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update expense head: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $expenseHead = ExpenseHead::findOrFail($id);
            $expenseHead->delete();

            return redirect()->route('admin.expense-heads.index')
                ->with('success', 'Expense head deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete expense head: ' . $e->getMessage());
        }
    }
}
