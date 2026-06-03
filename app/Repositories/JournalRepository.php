<?php

namespace App\Repositories;

use App\Interfaces\JournalRepositoryInterface;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Collection;

class JournalRepository extends BaseRepository implements JournalRepositoryInterface
{
    public function __construct(Journal $model)
    {
        parent::__construct($model);
    }

    public function generateVoucherNo(): string
    {
        $lastJournal = $this->model->orderBy('id', 'desc')->first();

        if (!$lastJournal) {
            return 'V-0001';
        }

        $lastNo = $lastJournal->voucher_no;
        $number = (int) substr($lastNo, 2);
        $newNumber = $number + 1;

        return 'V-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getByDateRange(string $from, string $to): Collection
    {
        return $this->model
            ->whereBetween('voucher_date', [$from, $to])
            ->orderBy('voucher_date')
            ->get();
    }

    public function getByTransactionType(string $type): Collection
    {
        return $this->model
            ->where('transaction_type', $type)
            ->orderBy('voucher_date', 'desc')
            ->get();
    }

    public function getByReference(string $referenceType, int $referenceId): Collection
    {
        return $this->model
            ->where('reference_type', $referenceType)
            ->where('reference_id', $referenceId)
            ->get();
    }
}
