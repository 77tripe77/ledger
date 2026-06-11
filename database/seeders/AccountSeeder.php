<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::create(['name' => 'Касса', 'code' => '1001', 'type' => 'asset', 'is_active' => true]);
        Account::create(['name' => 'Банк', 'code' => '1002', 'type' => 'asset', 'is_active' => true]);
        Account::create(['name' => 'Расходы на аренду', 'code' => '2001', 'type' => 'expense', 'is_active' => true]);
        Account::create(['name' => 'Доходы от продаж', 'code' => '3001', 'type' => 'revenue', 'is_active' => true]);
    }
}