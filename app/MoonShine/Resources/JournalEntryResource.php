<?php

namespace App\MoonShine\Resources;

use App\Models\JournalEntry;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class JournalEntryResource extends ModelResource
{
    protected string $model = JournalEntry::class;
    protected string $title = 'Проводки';

    private function typeOptions(): array
    {
        return [
            'debit'  => 'Дебет',
            'credit' => 'Кредит',
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Счёт', 'account', resource: AccountResource::class)->required(),
                Number::make('Сумма', 'amount')->required(),
                Select::make('Тип', 'type')->options($this->typeOptions())->required(),
            ]),
        ];
    }

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Счёт', 'account', resource: AccountResource::class),
            Number::make('Сумма', 'amount'),
            Select::make('Тип', 'type')->options($this->typeOptions()),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Счёт', 'account', resource: AccountResource::class),
            Number::make('Сумма', 'amount'),
            Select::make('Тип', 'type')->options($this->typeOptions()),
        ];
    }
}