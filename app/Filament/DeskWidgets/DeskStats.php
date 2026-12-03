<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalWhiteLabelRecord;
use App\Models\ProfessionalWhiteLabelParty;
use App\Models\ProfessionalWhiteLabelCash;
use App\Models\ProfessionalWhiteLabelCrew;
use App\Models\ProfessionalWhiteLabelSupply;
use App\Models\ProfessionalWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional White Label', (string) ProfessionalWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional White Label', (string) ProfessionalWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Keelgate', (string) ProfessionalWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) ProfessionalWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional White Label', (string) ProfessionalWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keelgate', (string) ProfessionalWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
