<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionNotificationRecord;
use App\Models\ConstructionNotificationParty;
use App\Models\ConstructionNotificationCash;
use App\Models\ConstructionNotificationCrew;
use App\Models\ConstructionNotificationSupply;
use App\Models\ConstructionNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Notification', (string) ConstructionNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Notification', (string) ConstructionNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightyard', (string) ConstructionNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) ConstructionNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Notification', (string) ConstructionNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightyard', (string) ConstructionNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
