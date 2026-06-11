<?php

namespace App\MoonShine\Resources;

use App\Models\Account;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;

class AccountResource extends ModelResource
{
    protected string $model = Account::class;
    protected string $title = 'Счета';

    private function typeOptions(): array
    {
        return [
            'asset'     => 'Актив',
            'liability' => 'Пассив',
            'equity'    => 'Капитал',
            'revenue'   => 'Доход',
            'expense'   => 'Расход',
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Название', 'name')->required(),
                Text::make('Код', 'code')->required(),
                Select::make('Тип', 'type')->options($this->typeOptions())->required(),
                Switcher::make('Активен', 'is_active'),
            ]),
        ];
    }

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'name'),
            Text::make('Код', 'code'),
            Select::make('Тип', 'type')->options($this->typeOptions()),
            Switcher::make('Активен', 'is_active'),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'name'),
            Text::make('Код', 'code'),
            Select::make('Тип', 'type')->options($this->typeOptions()),
            Switcher::make('Активен', 'is_active'),
        ];
    }
}