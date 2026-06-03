<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncomeHeadDetailRequest;
use App\Models\IncomeHead;
use App\Models\IncomeHeadDetail;

class IncomeHeadDetailController extends Controller
{
    public function index($income_head_id)
    {
        $incomeHead = IncomeHead::findOrFail($income_head_id);
        $details = IncomeHeadDetail::where('income_head_id', $income_head_id)->get();

        if (request()->wantsJson()) {
            return response()->json($details);
        }

        return view('admin.income-heads.details', compact('incomeHead', 'details'));
    }

    public function store(StoreIncomeHeadDetailRequest $request)
    {
        try {
            IncomeHeadDetail::create($request->validated());

            return redirect()->back()
                ->with('success', 'Fee detail created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create fee detail: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($income_head_id, $id)
    {
        $detail = IncomeHeadDetail::where('income_head_id', $income_head_id)->findOrFail($id);

        return response()->json($detail);
    }

    public function update(StoreIncomeHeadDetailRequest $request, $income_head_id, $id)
    {
        try {
            $detail = IncomeHeadDetail::where('income_head_id', $income_head_id)->findOrFail($id);
            $detail->update($request->validated());

            return redirect()->back()
                ->with('success', 'Fee detail updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update fee detail: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($income_head_id, $id)
    {
        try {
            $detail = IncomeHeadDetail::where('income_head_id', $income_head_id)->findOrFail($id);
            $detail->delete();

            return redirect()->back()
                ->with('success', 'Fee detail deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete fee detail: ' . $e->getMessage());
        }
    }
}
