<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncomeHeadRequest;
use App\Models\IncomeHead;

class IncomeHeadController extends Controller
{
    public function index()
    {
        $incomeHeads = IncomeHead::withCount('details')->paginate(10);

        return view('admin.income-heads.index', compact('incomeHeads'));
    }

    public function create()
    {
        return view('admin.income-heads.create');
    }

    public function store(StoreIncomeHeadRequest $request)
    {
        try {
            IncomeHead::create($request->validated());

            return redirect()->route('admin.income-heads.index')
                ->with('success', 'Income head created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create income head: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $incomeHead = IncomeHead::with('details')->findOrFail($id);

        return view('admin.income-heads.show', compact('incomeHead'));
    }

    public function edit($id)
    {
        $incomeHead = IncomeHead::findOrFail($id);

        return view('admin.income-heads.edit', compact('incomeHead'));
    }

    public function update(StoreIncomeHeadRequest $request, $id)
    {
        try {
            $incomeHead = IncomeHead::findOrFail($id);
            $incomeHead->update($request->validated());

            return redirect()->route('admin.income-heads.index')
                ->with('success', 'Income head updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update income head: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $incomeHead = IncomeHead::findOrFail($id);
            $incomeHead->delete();

            return redirect()->route('admin.income-heads.index')
                ->with('success', 'Income head deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete income head: ' . $e->getMessage());
        }
    }
}
