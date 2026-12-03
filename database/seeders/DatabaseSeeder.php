<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyWholesaleReviewRecord;
use App\Models\WeeklyWholesaleReviewParty;
use App\Models\WeeklyWholesaleReviewCash;
use App\Models\WeeklyWholesaleReviewCrew;
use App\Models\WeeklyWholesaleReviewSupply;
use App\Models\WeeklyWholesaleReviewDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Willowbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000799',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-wholesale-review.test'],
            [
                'name' => 'Elena Costa Willowbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000007991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-wholesale-review.test'],
            [
                'name' => 'Jonas Moreau Willowbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000007992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowbarn',
            'legal_name' => 'Willowbarn Weekly Wholesale Review',
            'tagline' => 'Weekly Wholesale Review in Madrid',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '899 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000799',
            'company_email' => 'hello@weekly-wholesale-review.test',
            'whatsapp' => '3400000799',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'WILL-0799',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyWholesaleReviewRecord::query()->updateOrCreate(
            ['order_no' => 'Weekly Wholesale Review record 1 · Elena Costa Willowbarn · Willowbarn'],
            [
                'order_no' => 'Weekly Wholesale Review record 1 · Elena Costa Willowbarn · Willowbarn',
                'account_name' => 'Elena Costa Willowbarn',
                'priority_band' => 'low',
                'approved_flag' => true,
                'external_ref' => 'Madrid External reference 1',
                'renewal_on' => '2026-12-17'
            ]
        );
        WeeklyWholesaleReviewRecord::query()->updateOrCreate(
            ['order_no' => 'Weekly Wholesale Review record 2 · Jonas Moreau Willowbarn · Willowbarn'],
            [
                'order_no' => 'Weekly Wholesale Review record 2 · Jonas Moreau Willowbarn · Willowbarn',
                'account_name' => 'Jonas Moreau Willowbarn',
                'priority_band' => 'normal',
                'approved_flag' => false,
                'external_ref' => 'Madrid External reference 2',
                'renewal_on' => '2026-12-18'
            ]
        );
        WeeklyWholesaleReviewRecord::query()->updateOrCreate(
            ['order_no' => 'Weekly Wholesale Review record 3 · Ines Costa Willowbarn · Willowbarn'],
            [
                'order_no' => 'Weekly Wholesale Review record 3 · Ines Costa Willowbarn · Willowbarn',
                'account_name' => 'Ines Costa Willowbarn',
                'priority_band' => 'high',
                'approved_flag' => true,
                'external_ref' => 'Madrid External reference 3',
                'renewal_on' => '2026-12-19'
            ]
        );
        WeeklyWholesaleReviewRecord::query()->updateOrCreate(
            ['order_no' => 'Weekly Wholesale Review record 4 · Hugo Moreau Willowbarn · Willowbarn'],
            [
                'order_no' => 'Weekly Wholesale Review record 4 · Hugo Moreau Willowbarn · Willowbarn',
                'account_name' => 'Hugo Moreau Willowbarn',
                'priority_band' => 'urgent',
                'approved_flag' => false,
                'external_ref' => 'Madrid External reference 4',
                'renewal_on' => '2026-12-20'
            ]
        );
        WeeklyWholesaleReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Wholesale Review party 1 · Greta Costa Willowbarn · Willowbarn'],
            [
                'account_name' => 'Weekly Wholesale Review party 1 · Greta Costa Willowbarn · Willowbarn',
                'contact_name' => 'Greta Costa Willowbarn',
                'channel_name' => 'Greta Costa Willowbarn',
                'quantity_count' => 81,
                'window_end' => '2026-12-17 08:15:00',
                'condition_note' => 'Weekly Wholesale Review party 1 · Greta Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 832.00 EUR. It belongs on the Accounts · Weekly Wholesale Review book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Wholesale Review party 2 · Luca Moreau Willowbarn · Willowbarn'],
            [
                'account_name' => 'Weekly Wholesale Review party 2 · Luca Moreau Willowbarn · Willowbarn',
                'contact_name' => 'Luca Moreau Willowbarn',
                'channel_name' => 'Luca Moreau Willowbarn',
                'quantity_count' => 86,
                'window_end' => '2026-12-18 09:15:00',
                'condition_note' => 'Weekly Wholesale Review party 2 · Luca Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 856.00 EUR. It belongs on the Accounts · Weekly Wholesale Review book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Wholesale Review party 3 · Freya Costa Willowbarn · Willowbarn'],
            [
                'account_name' => 'Weekly Wholesale Review party 3 · Freya Costa Willowbarn · Willowbarn',
                'contact_name' => 'Freya Costa Willowbarn',
                'channel_name' => 'Freya Costa Willowbarn',
                'quantity_count' => 91,
                'window_end' => '2026-12-19 10:15:00',
                'condition_note' => 'Weekly Wholesale Review party 3 · Freya Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 880.00 EUR. It belongs on the Accounts · Weekly Wholesale Review book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Wholesale Review party 4 · Mateo Moreau Willowbarn · Willowbarn'],
            [
                'account_name' => 'Weekly Wholesale Review party 4 · Mateo Moreau Willowbarn · Willowbarn',
                'contact_name' => 'Mateo Moreau Willowbarn',
                'channel_name' => 'Mateo Moreau Willowbarn',
                'quantity_count' => 6,
                'window_end' => '2026-12-20 11:15:00',
                'condition_note' => 'Weekly Wholesale Review party 4 · Mateo Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 904.00 EUR. It belongs on the Accounts · Weekly Wholesale Review book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly Wholesale Review cash 1 · Clara Costa Willowbarn · Willowbarn'],
            [
                'currency_code' => 'Weekly Wholesale Review cash 1 · Clara Costa Willowbarn · Willowbarn',
                'approved_flag' => true,
                'money_note' => 'Weekly Wholesale Review cash 1 · Clara Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 843.00 EUR. It belongs on the Money · Willowbarn book and is not reused by another application.',
                'issued_on' => '2026-12-17',
                'net_amount' => 843.00,
                'receipt_sent' => true
            ]
        );
        WeeklyWholesaleReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly Wholesale Review cash 2 · Soren Moreau Willowbarn · Willowbarn'],
            [
                'currency_code' => 'Weekly Wholesale Review cash 2 · Soren Moreau Willowbarn · Willowbarn',
                'approved_flag' => false,
                'money_note' => 'Weekly Wholesale Review cash 2 · Soren Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 867.00 EUR. It belongs on the Money · Willowbarn book and is not reused by another application.',
                'issued_on' => '2026-12-18',
                'net_amount' => 867.00,
                'receipt_sent' => false
            ]
        );
        WeeklyWholesaleReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly Wholesale Review cash 3 · Petra Costa Willowbarn · Willowbarn'],
            [
                'currency_code' => 'Weekly Wholesale Review cash 3 · Petra Costa Willowbarn · Willowbarn',
                'approved_flag' => true,
                'money_note' => 'Weekly Wholesale Review cash 3 · Petra Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 891.00 EUR. It belongs on the Money · Willowbarn book and is not reused by another application.',
                'issued_on' => '2026-12-19',
                'net_amount' => 891.00,
                'receipt_sent' => true
            ]
        );
        WeeklyWholesaleReviewCash::query()->updateOrCreate(
            ['currency_code' => 'Weekly Wholesale Review cash 4 · Nolan Moreau Willowbarn · Willowbarn'],
            [
                'currency_code' => 'Weekly Wholesale Review cash 4 · Nolan Moreau Willowbarn · Willowbarn',
                'approved_flag' => false,
                'money_note' => 'Weekly Wholesale Review cash 4 · Nolan Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 915.00 EUR. It belongs on the Money · Willowbarn book and is not reused by another application.',
                'issued_on' => '2026-12-20',
                'net_amount' => 915.00,
                'receipt_sent' => false
            ]
        );
        WeeklyWholesaleReviewCrew::query()->updateOrCreate(
            ['language_name' => 'Weekly Wholesale Review crew 1 · Elena Costa Willowbarn · Willowbarn'],
            [
                'language_name' => 'Weekly Wholesale Review crew 1 · Elena Costa Willowbarn · Willowbarn',
                'shift_name' => 'open',
                'hired_on' => '2026-12-17',
                'active_crew' => true,
                'review_on' => '2026-12-17',
                'crew_note' => 'Weekly Wholesale Review crew 1 · Elena Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 854.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewCrew::query()->updateOrCreate(
            ['language_name' => 'Weekly Wholesale Review crew 2 · Jonas Moreau Willowbarn · Willowbarn'],
            [
                'language_name' => 'Weekly Wholesale Review crew 2 · Jonas Moreau Willowbarn · Willowbarn',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-18',
                'active_crew' => false,
                'review_on' => '2026-12-18',
                'crew_note' => 'Weekly Wholesale Review crew 2 · Jonas Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 878.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewCrew::query()->updateOrCreate(
            ['language_name' => 'Weekly Wholesale Review crew 3 · Ines Costa Willowbarn · Willowbarn'],
            [
                'language_name' => 'Weekly Wholesale Review crew 3 · Ines Costa Willowbarn · Willowbarn',
                'shift_name' => 'close',
                'hired_on' => '2026-12-19',
                'active_crew' => true,
                'review_on' => '2026-12-19',
                'crew_note' => 'Weekly Wholesale Review crew 3 · Ines Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 902.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewCrew::query()->updateOrCreate(
            ['language_name' => 'Weekly Wholesale Review crew 4 · Hugo Moreau Willowbarn · Willowbarn'],
            [
                'language_name' => 'Weekly Wholesale Review crew 4 · Hugo Moreau Willowbarn · Willowbarn',
                'shift_name' => 'night',
                'hired_on' => '2026-12-20',
                'active_crew' => false,
                'review_on' => '2026-12-20',
                'crew_note' => 'Weekly Wholesale Review crew 4 · Hugo Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 926.00 EUR. It belongs on the Crew · Madrid book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Wholesale Review supply 1 · Greta Costa Willowbarn · Willowbarn'],
            [
                'sku_code' => 'Weekly Wholesale Review supply 1 · Greta Costa Willowbarn · Willowbarn',
                'next_delivery' => '2026-12-17',
                'preferred' => true,
                'contract_until' => '2026-12-17',
                'warehouse_name' => 'Greta Costa Willowbarn',
                'currency_code' => 'Madrid Currency 1'
            ]
        );
        WeeklyWholesaleReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Wholesale Review supply 2 · Luca Moreau Willowbarn · Willowbarn'],
            [
                'sku_code' => 'Weekly Wholesale Review supply 2 · Luca Moreau Willowbarn · Willowbarn',
                'next_delivery' => '2026-12-18',
                'preferred' => false,
                'contract_until' => '2026-12-18',
                'warehouse_name' => 'Luca Moreau Willowbarn',
                'currency_code' => 'Madrid Currency 2'
            ]
        );
        WeeklyWholesaleReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Wholesale Review supply 3 · Freya Costa Willowbarn · Willowbarn'],
            [
                'sku_code' => 'Weekly Wholesale Review supply 3 · Freya Costa Willowbarn · Willowbarn',
                'next_delivery' => '2026-12-19',
                'preferred' => true,
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Freya Costa Willowbarn',
                'currency_code' => 'Madrid Currency 3'
            ]
        );
        WeeklyWholesaleReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Wholesale Review supply 4 · Mateo Moreau Willowbarn · Willowbarn'],
            [
                'sku_code' => 'Weekly Wholesale Review supply 4 · Mateo Moreau Willowbarn · Willowbarn',
                'next_delivery' => '2026-12-20',
                'preferred' => false,
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Mateo Moreau Willowbarn',
                'currency_code' => 'Madrid Currency 4'
            ]
        );
        WeeklyWholesaleReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Wholesale Review diary 1 · Clara Costa Willowbarn · Willowbarn'],
            [
                'witness_name' => 'Weekly Wholesale Review diary 1 · Clara Costa Willowbarn · Willowbarn',
                'minutes_spent' => 81,
                'cost_impact' => 876.00,
                'diary_note' => 'Weekly Wholesale Review diary 1 · Clara Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 876.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.',
                'happened_at' => '2026-12-17 08:15:00',
                'entry_body' => 'Weekly Wholesale Review diary 1 · Clara Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 876.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Wholesale Review diary 2 · Soren Moreau Willowbarn · Willowbarn'],
            [
                'witness_name' => 'Weekly Wholesale Review diary 2 · Soren Moreau Willowbarn · Willowbarn',
                'minutes_spent' => 86,
                'cost_impact' => 900.00,
                'diary_note' => 'Weekly Wholesale Review diary 2 · Soren Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 900.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.',
                'happened_at' => '2026-12-18 09:15:00',
                'entry_body' => 'Weekly Wholesale Review diary 2 · Soren Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 900.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Wholesale Review diary 3 · Petra Costa Willowbarn · Willowbarn'],
            [
                'witness_name' => 'Weekly Wholesale Review diary 3 · Petra Costa Willowbarn · Willowbarn',
                'minutes_spent' => 91,
                'cost_impact' => 924.00,
                'diary_note' => 'Weekly Wholesale Review diary 3 · Petra Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 924.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.',
                'happened_at' => '2026-12-19 10:15:00',
                'entry_body' => 'Weekly Wholesale Review diary 3 · Petra Costa Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 924.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.'
            ]
        );
        WeeklyWholesaleReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Wholesale Review diary 4 · Nolan Moreau Willowbarn · Willowbarn'],
            [
                'witness_name' => 'Weekly Wholesale Review diary 4 · Nolan Moreau Willowbarn · Willowbarn',
                'minutes_spent' => 6,
                'cost_impact' => 948.00,
                'diary_note' => 'Weekly Wholesale Review diary 4 · Nolan Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 948.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.',
                'happened_at' => '2026-12-20 11:15:00',
                'entry_body' => 'Weekly Wholesale Review diary 4 · Nolan Moreau Willowbarn · Willowbarn is a wholesale row for Willowbarn in Madrid, Spain. The amount on this row is 948.00 EUR. It belongs on the Diary · Willowbarn book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-wholesale-review-open'],
            [
                'title' => 'How Willowbarn opens Weekly Wholesale Review',
                'excerpt' => 'Willowbarn\'s Weekly Wholesale Review is the wholesale record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Willowbarn in Madrid runs Weekly Wholesale Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-wholesale-review-monday'],
            [
                'title' => 'Weekly Wholesale Review Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Weekly Wholesale Review, then Money · Willowbarn, then Diary · Willowbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
