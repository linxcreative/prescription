<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface ExpenseRepositoryInterface extends BaseRepositoryInterface
{
    public function generateExpenseNo(): string;
    public function getExpensesByDate(string $date): Collection;
    public function getExpensesByDateRange(string $from, string $to): Collection;
}
