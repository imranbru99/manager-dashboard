<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManagerDashboardRecord;
use App\Models\ManagerDashboardParty;
use App\Models\ManagerDashboardCash;
use App\Models\ManagerDashboardCrew;
use App\Models\ManagerDashboardSupply;
use App\Models\ManagerDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manager Dashboard', (string) ManagerDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manager Dashboard', (string) ManagerDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Metrowest', (string) ManagerDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) ManagerDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manager Dashboard', (string) ManagerDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metrowest', (string) ManagerDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
