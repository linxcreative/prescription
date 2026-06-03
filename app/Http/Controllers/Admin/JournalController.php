<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\JournalService;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function __construct(
        protected JournalService $journalService
    ) {}

    public function index(Request $request)
    {
        $journalEntries = $this->journalService->getFiltered($request->all());

        return view('admin.journal.index', compact('journalEntries'));
    }

    public function cashBook(Request $request)
    {
        $cashBookData = $this->journalService->getCashBookData($request->all());

        return view('admin.journal.cash-book', compact('cashBookData'));
    }
}
