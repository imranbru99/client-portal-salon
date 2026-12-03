<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalSalonRecord;
use App\Models\ClientPortalSalonParty;
use App\Models\ClientPortalSalonCash;
use App\Models\ClientPortalSalonCrew;
use App\Models\ClientPortalSalonSupply;
use App\Models\ClientPortalSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Salon', (string) ClientPortalSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Salon', (string) ClientPortalSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowfield', (string) ClientPortalSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) ClientPortalSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Salon', (string) ClientPortalSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowfield', (string) ClientPortalSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
