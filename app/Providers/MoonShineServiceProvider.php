<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShine;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use App\MoonShine\Resources\MoonShineUser\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRole\MoonShineUserRoleResource;
use App\MoonShine\Resources\AccountResource;
use App\MoonShine\Resources\TransactionResource;
use App\MoonShine\Resources\JournalEntryResource;
use App\MoonShine\Pages\TrialBalancePage;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(CoreContract $core): void
    {
        $core
            ->resources([
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
                AccountResource::class,
                TransactionResource::class,
                JournalEntryResource::class,
            ])
            ->pages([
                ...$core->getConfig()->getPages(),
                TrialBalancePage::class,
            ])
        ;
    }
}