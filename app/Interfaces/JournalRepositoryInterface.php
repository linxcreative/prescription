<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface JournalRepositoryInterface extends BaseRepositoryInterface
{
    public function generateVoucherNo(): string;
    public function getByDateRange(string $from, string $to): Collection;
    public function getByTransactionType(string $type): Collection;
    public function getByReference(string $referenceType, int $referenceId): Collection;
}
