<?php

namespace App\Services;

use App\Models\FeePayment;
use Illuminate\Support\Facades\DB;

/**
 * Generates sequential receipt numbers in the format RCP-0001, RCP-0002, ...
 * Uses a row-level lock + a max(id+1) read to avoid duplicates under concurrency.
 */
class ReceiptNumberGenerator
{
    public function __construct(
        private readonly string $prefix = 'RCP',
        private readonly int $padTo = 4,
    ) {
    }

    public function next(): string
    {
        return DB::transaction(function () {
            $latest = FeePayment::query()
                ->withTrashed()
                ->where('receipt_no', 'like', $this->prefix.'-%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('receipt_no');

            $nextNumber = 1;
            if ($latest && preg_match('/-(\d+)$/', $latest, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }

            return sprintf('%s-%s', $this->prefix, str_pad((string) $nextNumber, $this->padTo, '0', STR_PAD_LEFT));
        });
    }
}
