<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyWholesaleReviewRecord;
use App\Models\WeeklyWholesaleReviewParty;
use App\Models\WeeklyWholesaleReviewCash;
use App\Models\WeeklyWholesaleReviewCrew;
use App\Models\WeeklyWholesaleReviewSupply;
use App\Models\WeeklyWholesaleReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Wholesale Review', (string) WeeklyWholesaleReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Wholesale Review', (string) WeeklyWholesaleReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowbarn', (string) WeeklyWholesaleReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) WeeklyWholesaleReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Wholesale Review', (string) WeeklyWholesaleReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowbarn', (string) WeeklyWholesaleReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
