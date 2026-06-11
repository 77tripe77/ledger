<?php

namespace App\MoonShine\Pages;

use App\Models\Account;
use MoonShine\Laravel\Pages\Page;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\FlexibleRender;

class TrialBalancePage extends Page
{
    protected string $title = 'Оборотно-сальдовая ведомость';

    public function getBreadcrumbs(): array
    {
        return [
            '#' => $this->title,
        ];
    }

    public function url(): string
    {
        return route('moonshine.page', ['pageUri' => 'trial-balance-page']);
    }

    public function components(): array
    {
        $dateFrom = request('date_from');
        $dateTo   = request('date_to');
        $rows     = [];

        if ($dateFrom && $dateTo) {
            $accounts = Account::with(['journalEntries' => function ($query) use ($dateFrom, $dateTo) {
                $query->whereHas('transaction', function ($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('date', [$dateFrom, $dateTo]);
                });
            }])->get();

            foreach ($accounts as $account) {
                $debit   = $account->journalEntries->where('type', 'debit')->sum('amount');
                $credit  = $account->journalEntries->where('type', 'credit')->sum('amount');
                $balance = $debit - $credit;

                $rows[] = [
                    'Счёт'    => $account->name . ' (' . $account->code . ')',
                    'Дебет'   => number_format($debit, 2, '.', ' '),
                    'Кредит'  => number_format($credit, 2, '.', ' '),
                    'Остаток' => number_format($balance, 2, '.', ' '),
                ];
            }
        }

        $table = '';
        if (!empty($rows)) {
            $table .= '<table style="width:100%;border-collapse:collapse;">';
            $table .= '<thead><tr>';
            foreach (array_keys($rows[0]) as $col) {
                $table .= '<th style="padding:8px;border:1px solid #444;text-align:left">' . $col . '</th>';
            }
            $table .= '</tr></thead><tbody>';
            foreach ($rows as $row) {
                $table .= '<tr>';
                foreach ($row as $val) {
                    $table .= '<td style="padding:8px;border:1px solid #444">' . $val . '</td>';
                }
                $table .= '</tr>';
            }
            $table .= '</tbody></table>';
        } else {
            $table = '<p>Выберите период для отображения данных.</p>';
        }

        return [
            Box::make('Выберите период', [
                FlexibleRender::make('
                    <form method="GET" action="' . request()->url() . '" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap">
                        <div>
                            <label style="display:block;margin-bottom:4px">Дата от</label>
                            <input type="date" name="date_from" value="' . ($dateFrom ?? '') . '" style="padding:8px;border-radius:6px;border:1px solid #444;background:#1e1e2e;color:#fff">
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:4px">Дата до</label>
                            <input type="date" name="date_to" value="' . ($dateTo ?? '') . '" style="padding:8px;border-radius:6px;border:1px solid #444;background:#1e1e2e;color:#fff">
                        </div>
                        <button type="submit" style="padding:8px 16px;background:#7c3aed;color:#fff;border:none;border-radius:6px;cursor:pointer">Показать</button>
                    </form>
                '),
            ]),
            Box::make('Результат', [
                FlexibleRender::make($table),
            ]),
        ];
    }
}