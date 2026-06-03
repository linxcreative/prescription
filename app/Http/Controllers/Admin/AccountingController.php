<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function journalVouchers(Request $request)
    {
        $query = Journal::with('createdBy');

        if ($request->filled('date_from')) {
            $query->whereDate('voucher_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('voucher_date', '<=', $request->date_to);
        }

        if ($request->filled('voucher_no')) {
            $query->where('voucher_no', 'like', '%' . $request->voucher_no . '%');
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('account_head')) {
            $query->where('account_head', $request->account_head);
        }

        $journals = $query->orderBy('voucher_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        $transactionTypes = Journal::distinct('transaction_type')->pluck('transaction_type');
        $accountHeads = Journal::distinct('account_head')->pluck('account_head');

        return view('admin.accounting.journals', compact(
            'journals', 'transactionTypes', 'accountHeads'
        ));
    }
}
