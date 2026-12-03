<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewManagerPropertyRecord;
use App\Models\ReviewManagerPropertyParty;
use App\Models\ReviewManagerPropertyCash;
use App\Models\ReviewManagerPropertyCrew;
use App\Models\ReviewManagerPropertySupply;
use App\Models\ReviewManagerPropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Review Manager Property', (string) ReviewManagerPropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Review Manager Property', (string) ReviewManagerPropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividtable', (string) ReviewManagerPropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) ReviewManagerPropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Review Manager Property', (string) ReviewManagerPropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividtable', (string) ReviewManagerPropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
