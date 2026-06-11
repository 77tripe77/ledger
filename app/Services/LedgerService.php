<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class LedgerService
{
    public function validateEntries(array $entries): void
    {
        if (count($entries) < 2) {
            throw ValidationException::withMessages([
                'entries' => 'Транзакция должна содержать минимум 2 проводки!',
            ]);
        }

        $debit  = 0;
        $credit = 0;

        foreach ($entries as $entry) {
            if ($entry['type'] === 'debit') {
                $debit += $entry['amount'];
            } else {
                $credit += $entry['amount'];
            }
        }

        if ($debit !== $credit) {
            throw ValidationException::withMessages([
                'entries' => 'Сумма дебета должна равняться сумме кредита!',
            ]);
        }
    }
}