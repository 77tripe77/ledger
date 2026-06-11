<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\ColorManager\Palettes\PurplePalette;
use MoonShine\ColorManager\ColorManager;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Contracts\ColorManager\PaletteContract;
use App\MoonShine\Resources\AccountResource;
use App\MoonShine\Resources\TransactionResource;
use App\MoonShine\Resources\JournalEntryResource;
use App\MoonShine\Pages\TrialBalancePage;
use MoonShine\MenuManager\MenuItem;

final class MoonShineLayout extends AppLayout
{
    protected ?string $palette = PurplePalette::class;

    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            ...parent::menu(),
            MenuItem::make(AccountResource::class, 'Счета'),
            MenuItem::make(TransactionResource::class, 'Транзакции'),
            MenuItem::make(JournalEntryResource::class, 'Проводки'),
            MenuItem::make(TrialBalancePage::class, 'Оборотно-сальдовая ведомость'),
        ];
    }

    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);
    }
}