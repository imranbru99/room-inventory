<?php

namespace App\Filament\DeskWidgets;

use App\Models\RoomInventoryRecord;
use App\Models\RoomInventoryParty;
use App\Models\RoomInventoryCash;
use App\Models\RoomInventoryCrew;
use App\Models\RoomInventorySupply;
use App\Models\RoomInventoryDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Room Inventory', (string) RoomInventoryRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Room Inventory', (string) RoomInventoryParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Harbormill', (string) RoomInventoryCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) RoomInventoryCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Room Inventory', (string) RoomInventorySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Harbormill', (string) RoomInventoryDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
