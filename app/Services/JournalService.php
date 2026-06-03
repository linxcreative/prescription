<?php

namespace App\Services;

use App\Interfaces\JournalRepositoryInterface;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JournalService
{
    public function __construct(
        protected JournalRepositoryInterface $journalRepository
    ) {}

    public function getByDateRange(string $from, string $to): Collection
    {
        return $this->journalRepository->getByDateRange($from, $to);
    }

    public function getByTransactionType(string $type): Collection
    {
        return $this->journalRepository->getByTransactionType($type);
    }

    public function getByReference(string $refType, int $refId): Collection
    {
        return $this->journalRepository->getByReference($refType, $refId);
    }

    public function getCashBook(string $from, string $to): array
    {
        $journals = $this->journalRepository->getByDateRange($from, $to);

        $totalIncome = $journals->sum('credit_amount');
        $totalExpense = $journals->sum('debit_amount');

        return [
            'opening_balance' => 0,
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'closing_balance' => $totalIncome - $totalExpense,
        ];
    }

    public function getIncomeSummary(string $from, string $to): Collection
    {
        return Journal::whereBetween('voucher_date', [$from, $to])
            ->where('credit_amount', '>', 0)
            ->select('account_head', DB::raw('SUM(credit_amount) as total_income'))
            ->groupBy('account_head')
            ->get();
    }

    public function getExpenseSummary(string $from, string $to): Collection
    {
        return Journal::whereBetween('voucher_date', [$from, $to])
            ->where('debit_amount', '>', 0)
            ->select('account_head', DB::raw('SUM(debit_amount) as total_expense'))
            ->groupBy('account_head')
            ->get();
    }
}
