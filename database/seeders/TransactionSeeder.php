<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\JournalEntry;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $t1 = Transaction::create(['date' => '2024-06-01', 'description' => 'Оплата аренды']);
        JournalEntry::create(['transaction_id' => $t1->id, 'account_id' => 3, 'amount' => 10000, 'type' => 'debit']);
        JournalEntry::create(['transaction_id' => $t1->id, 'account_id' => 1, 'amount' => 10000, 'type' => 'credit']);

        $t2 = Transaction::create(['date' => '2024-06-02', 'description' => 'Выручка от продаж']);
        JournalEntry::create(['transaction_id' => $t2->id, 'account_id' => 2, 'amount' => 50000, 'type' => 'debit']);
        JournalEntry::create(['transaction_id' => $t2->id, 'account_id' => 4, 'amount' => 50000, 'type' => 'credit']);
    }
}