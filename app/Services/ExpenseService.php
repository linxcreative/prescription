<?php

namespace App\Services;

use App\Interfaces\ExpenseHeadRepositoryInterface;
use App\Interfaces\ExpenseRepositoryInterface;
use App\Interfaces\JournalRepositoryInterface;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ExpenseService
{
    public function __construct(
        protected ExpenseRepositoryInterface $expenseRepository,
        protected ExpenseHeadRepositoryInterface $expenseHeadRepository,
        protected JournalRepositoryInterface $journalRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->expenseRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->expenseRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->expenseRepository->find($id);
    }

    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $data['expense_no'] = $this->expenseRepository->generateExpenseNo();
            $expense = $this->expenseRepository->create($data);

            $expenseHead = $this->expenseHeadRepository->find($data['expense_head_id']);

            $this->journalRepository->create([
                'voucher_no' => $this->journalRepository->generateVoucherNo(),
                'voucher_date' => $data['expense_date'],
                'transaction_type' => Journal::EXPENSE,
                'account_head' => $expenseHead?->name ?? 'Expense Account',
                'debit_amount' => $data['amount'],
                'credit_amount' => 0,
                'reference_type' => 'Expense',
                'reference_id' => $expense->id,
                'remarks' => $data['remarks'] ?? 'Expense recorded',
            ]);

            $this->journalRepository->create([
                'voucher_no' => $this->journalRepository->generateVoucherNo(),
                'voucher_date' => $data['expense_date'],
                'transaction_type' => Journal::EXPENSE,
                'account_head' => 'Cash Account',
                'debit_amount' => 0,
                'credit_amount' => $data['amount'],
                'reference_type' => 'Expense',
                'reference_id' => $expense->id,
                'remarks' => $data['remarks'] ?? 'Expense recorded',
            ]);

            return $expense;
        });
    }

    public function update(int $id, array $data): Model
    {
        return $this->expenseRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->expenseRepository->delete($id);
    }

    public function getByDate(string $date): Collection
    {
        return $this->expenseRepository->getExpensesByDate($date);
    }

    public function getByDateRange(string $from, string $to): Collection
    {
        return $this->expenseRepository->getExpensesByDateRange($from, $to);
    }
}
