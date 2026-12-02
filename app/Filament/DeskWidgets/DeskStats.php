<?php

namespace App\Filament\DeskWidgets;

use App\Models\FranchiseRetailManagerRecord;
use App\Models\FranchiseRetailManagerParty;
use App\Models\FranchiseRetailManagerCash;
use App\Models\FranchiseRetailManagerCrew;
use App\Models\FranchiseRetailManagerSupply;
use App\Models\FranchiseRetailManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Franchise Retail Manager', (string) FranchiseRetailManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Franchise Retail Manager', (string) FranchiseRetailManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternlane', (string) FranchiseRetailManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Taipei', (string) FranchiseRetailManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Franchise Retail Manager', (string) FranchiseRetailManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternlane', (string) FranchiseRetailManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TWD') . ' · live diary rows')->color('primary'),
        ];
    }
}
