<?php

namespace App\MoonShine\Handlers;

use App\Models\Transaction;
use MoonShine\Laravel\Handlers\Handler;
use MoonShine\Contracts\UI\ActionButtonContract;
use MoonShine\UI\Components\ActionButton;
use Symfony\Component\HttpFoundation\Response;

class ExportTransactionsHandler extends Handler
{
    public function __construct()
    {
        parent::__construct('Экспорт CSV');
    }

    public function handle(): Response
    {
        $transactions = Transaction::with('journalEntries.account')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="transactions.csv"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, ['ID', 'Дата', 'Описание', 'Счёт', 'Тип', 'Сумма'], ';');

            foreach ($transactions as $transaction) {
                foreach ($transaction->journalEntries as $entry) {
                    fputcsv($file, [
                        $transaction->id,
                        $transaction->date->format('d.m.Y'),
                        $transaction->description,
                        $entry->account->name ?? '-',
                        $entry->type === 'debit' ? 'Дебет' : 'Кредит',
                        $entry->amount,
                    ], ';');
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function getButton(): ActionButtonContract
    {
        $url = url('/admin/resource/transaction-resource/handler/export-transactions-handler');

        return ActionButton::make('Экспорт CSV', $url);
    }
}