<?php

namespace App\MoonShine\Resources;

use App\Models\Transaction;
use App\Services\LedgerService;
use App\MoonShine\Handlers\ExportTransactionsHandler;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Select;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Support\ListOf;

class TransactionResource extends ModelResource
{
    protected string $model = Transaction::class;
    protected string $title = 'Транзакции';

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Date::make('Дата', 'date')->required(),
                Text::make('Описание', 'description'),
                HasMany::make('Проводки', 'journalEntries', resource: JournalEntryResource::class),
            ]),
        ];
    }

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Date::make('Дата', 'date'),
            Text::make('Описание', 'description'),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Date::make('Дата', 'date'),
            Text::make('Описание', 'description'),
            HasMany::make('Проводки', 'journalEntries', resource: JournalEntryResource::class),
        ];
    }

    protected function filters(): iterable
    {
        return [
            Date::make('Дата', 'date'),
            Select::make('Счёт', 'journalEntries.account_id')
                ->options(
                    \App\Models\Account::pluck('name', 'id')->toArray()
                ),
        ];
    }

    protected function handlers(): ListOf
    {
        return parent::handlers()->add(
            ExportTransactionsHandler::make()
        );
    }

    protected function beforeSave(Transaction $item): void
    {
        $entries = request()->input('journalEntries', []);

        if (!empty($entries)) {
            $service = new LedgerService();
            $service->validateEntries($entries);
        }
    }
}