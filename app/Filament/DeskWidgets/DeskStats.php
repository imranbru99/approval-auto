<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApprovalAutoRecord;
use App\Models\ApprovalAutoParty;
use App\Models\ApprovalAutoCash;
use App\Models\ApprovalAutoCrew;
use App\Models\ApprovalAutoSupply;
use App\Models\ApprovalAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Approval Auto', (string) ApprovalAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Approval Auto', (string) ApprovalAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightbarn', (string) ApprovalAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) ApprovalAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Approval Auto', (string) ApprovalAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightbarn', (string) ApprovalAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
