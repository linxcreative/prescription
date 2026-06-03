<?php

namespace App\Repositories;

use App\Interfaces\ExpenseRepositoryInterface;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Collection;

class ExpenseRepository extends BaseRepository implements ExpenseRepositoryInterface
{
    public function __construct(Expense $model)
    {
        parent::__construct($model);
    }

    public function generateExpenseNo(): string
    {
        $lastExpense = $this->model->orderBy('id', 'desc')->first();

        if (!$lastExpense) {
            return 'EXP-0001';
        }

        $lastNo = $lastExpense->expense_no;
        $number = (int) substr($lastNo, 4);
        $newNumber = $number + 1;

        return 'EXP-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getExpensesByDate(string $date): Collection
    {
        return $this->model
            ->whereDate('expense_date', $date)
            ->with('expenseHead')
            ->get();
    }

    public function getExpensesByDateRange(string $from, string $to): Collection
    {
        return $this->model
            ->whereBetween('expense_date', [$from, $to])
            ->with('expenseHead')
            ->get();
    }
}
