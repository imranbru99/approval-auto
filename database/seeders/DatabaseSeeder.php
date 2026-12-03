<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ApprovalAutoRecord;
use App\Models\ApprovalAutoParty;
use App\Models\ApprovalAutoCash;
use App\Models\ApprovalAutoCrew;
use App\Models\ApprovalAutoSupply;
use App\Models\ApprovalAutoDiary;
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
                'name' => 'Brightbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000756',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@approval-auto.test'],
            [
                'name' => 'Elena Rossi Brightbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000007561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@approval-auto.test'],
            [
                'name' => 'Jonas Berg Brightbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000007562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightbarn',
            'legal_name' => 'Brightbarn Approval Auto',
            'tagline' => 'Approval Auto in Amsterdam',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '856 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000756',
            'company_email' => 'hello@approval-auto.test',
            'whatsapp' => '3100000756',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'BRIG-0756',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ApprovalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Approval Auto record 1 · Elena Rossi Brightbarn · Brightbarn'],
            [
                'job_card' => 'Approval Auto record 1 · Elena Rossi Brightbarn · Brightbarn',
                'plate_no' => 'Amsterdam Plate 1',
                'due_on' => '2026-12-01',
                'location_name' => 'Elena Rossi Brightbarn',
                'external_ref' => 'Amsterdam External reference 1',
                'renewal_on' => '2026-12-01'
            ]
        );
        ApprovalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Approval Auto record 2 · Jonas Berg Brightbarn · Brightbarn'],
            [
                'job_card' => 'Approval Auto record 2 · Jonas Berg Brightbarn · Brightbarn',
                'plate_no' => 'Amsterdam Plate 2',
                'due_on' => '2026-12-02',
                'location_name' => 'Jonas Berg Brightbarn',
                'external_ref' => 'Amsterdam External reference 2',
                'renewal_on' => '2026-12-02'
            ]
        );
        ApprovalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Approval Auto record 3 · Ines Rossi Brightbarn · Brightbarn'],
            [
                'job_card' => 'Approval Auto record 3 · Ines Rossi Brightbarn · Brightbarn',
                'plate_no' => 'Amsterdam Plate 3',
                'due_on' => '2026-12-03',
                'location_name' => 'Ines Rossi Brightbarn',
                'external_ref' => 'Amsterdam External reference 3',
                'renewal_on' => '2026-12-03'
            ]
        );
        ApprovalAutoRecord::query()->updateOrCreate(
            ['job_card' => 'Approval Auto record 4 · Hugo Berg Brightbarn · Brightbarn'],
            [
                'job_card' => 'Approval Auto record 4 · Hugo Berg Brightbarn · Brightbarn',
                'plate_no' => 'Amsterdam Plate 4',
                'due_on' => '2026-12-04',
                'location_name' => 'Hugo Berg Brightbarn',
                'external_ref' => 'Amsterdam External reference 4',
                'renewal_on' => '2026-12-04'
            ]
        );
        ApprovalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Approval Auto party 1 · Greta Rossi Brightbarn · Brightbarn'],
            [
                'account_name' => 'Approval Auto party 1 · Greta Rossi Brightbarn · Brightbarn',
                'contact_name' => 'Greta Rossi Brightbarn',
                'due_on' => '2026-12-01',
                'handler_name' => 'Greta Rossi Brightbarn',
                'window_start' => '2026-12-01 08:15:00',
                'tax_amount' => 4815.00
            ]
        );
        ApprovalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Approval Auto party 2 · Luca Berg Brightbarn · Brightbarn'],
            [
                'account_name' => 'Approval Auto party 2 · Luca Berg Brightbarn · Brightbarn',
                'contact_name' => 'Luca Berg Brightbarn',
                'due_on' => '2026-12-02',
                'handler_name' => 'Luca Berg Brightbarn',
                'window_start' => '2026-12-02 09:15:00',
                'tax_amount' => 4839.00
            ]
        );
        ApprovalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Approval Auto party 3 · Freya Rossi Brightbarn · Brightbarn'],
            [
                'account_name' => 'Approval Auto party 3 · Freya Rossi Brightbarn · Brightbarn',
                'contact_name' => 'Freya Rossi Brightbarn',
                'due_on' => '2026-12-03',
                'handler_name' => 'Freya Rossi Brightbarn',
                'window_start' => '2026-12-03 10:15:00',
                'tax_amount' => 63.00
            ]
        );
        ApprovalAutoParty::query()->updateOrCreate(
            ['account_name' => 'Approval Auto party 4 · Mateo Berg Brightbarn · Brightbarn'],
            [
                'account_name' => 'Approval Auto party 4 · Mateo Berg Brightbarn · Brightbarn',
                'contact_name' => 'Mateo Berg Brightbarn',
                'due_on' => '2026-12-04',
                'handler_name' => 'Mateo Berg Brightbarn',
                'window_start' => '2026-12-04 11:15:00',
                'tax_amount' => 87.00
            ]
        );
        ApprovalAutoCash::query()->updateOrCreate(
            ['currency_code' => 'Approval Auto cash 1 · Clara Rossi Brightbarn · Brightbarn'],
            [
                'currency_code' => 'Approval Auto cash 1 · Clara Rossi Brightbarn · Brightbarn',
                'issued_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'net_amount' => 4826.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        ApprovalAutoCash::query()->updateOrCreate(
            ['currency_code' => 'Approval Auto cash 2 · Soren Berg Brightbarn · Brightbarn'],
            [
                'currency_code' => 'Approval Auto cash 2 · Soren Berg Brightbarn · Brightbarn',
                'issued_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'net_amount' => 50.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        ApprovalAutoCash::query()->updateOrCreate(
            ['currency_code' => 'Approval Auto cash 3 · Petra Rossi Brightbarn · Brightbarn'],
            [
                'currency_code' => 'Approval Auto cash 3 · Petra Rossi Brightbarn · Brightbarn',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'net_amount' => 74.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        ApprovalAutoCash::query()->updateOrCreate(
            ['currency_code' => 'Approval Auto cash 4 · Nolan Berg Brightbarn · Brightbarn'],
            [
                'currency_code' => 'Approval Auto cash 4 · Nolan Berg Brightbarn · Brightbarn',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'net_amount' => 98.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        ApprovalAutoCrew::query()->updateOrCreate(
            ['badge_code' => 'Approval Auto crew 1 · Elena Rossi Brightbarn · Brightbarn'],
            [
                'badge_code' => 'Approval Auto crew 1 · Elena Rossi Brightbarn · Brightbarn',
                'shift_name' => 'open',
                'hourly_rate' => 4837.00,
                'hired_on' => '2026-12-01',
                'active_crew' => true,
                'review_on' => '2026-12-01'
            ]
        );
        ApprovalAutoCrew::query()->updateOrCreate(
            ['badge_code' => 'Approval Auto crew 2 · Jonas Berg Brightbarn · Brightbarn'],
            [
                'badge_code' => 'Approval Auto crew 2 · Jonas Berg Brightbarn · Brightbarn',
                'shift_name' => 'mid',
                'hourly_rate' => 61.00,
                'hired_on' => '2026-12-02',
                'active_crew' => false,
                'review_on' => '2026-12-02'
            ]
        );
        ApprovalAutoCrew::query()->updateOrCreate(
            ['badge_code' => 'Approval Auto crew 3 · Ines Rossi Brightbarn · Brightbarn'],
            [
                'badge_code' => 'Approval Auto crew 3 · Ines Rossi Brightbarn · Brightbarn',
                'shift_name' => 'close',
                'hourly_rate' => 85.00,
                'hired_on' => '2026-12-03',
                'active_crew' => true,
                'review_on' => '2026-12-03'
            ]
        );
        ApprovalAutoCrew::query()->updateOrCreate(
            ['badge_code' => 'Approval Auto crew 4 · Hugo Berg Brightbarn · Brightbarn'],
            [
                'badge_code' => 'Approval Auto crew 4 · Hugo Berg Brightbarn · Brightbarn',
                'shift_name' => 'night',
                'hourly_rate' => 109.00,
                'hired_on' => '2026-12-04',
                'active_crew' => false,
                'review_on' => '2026-12-04'
            ]
        );
        ApprovalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Approval Auto supply 1 · Greta Rossi Brightbarn · Brightbarn'],
            [
                'sku_code' => 'Approval Auto supply 1 · Greta Rossi Brightbarn · Brightbarn',
                'pack_qty' => 38,
                'next_delivery' => '2026-12-01',
                'min_order' => 38,
                'supply_note' => 'Approval Auto supply 1 · Greta Rossi Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 48.00 EUR. It belongs on the Suppliers · Approval Auto book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        ApprovalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Approval Auto supply 2 · Luca Berg Brightbarn · Brightbarn'],
            [
                'sku_code' => 'Approval Auto supply 2 · Luca Berg Brightbarn · Brightbarn',
                'pack_qty' => 43,
                'next_delivery' => '2026-12-02',
                'min_order' => 43,
                'supply_note' => 'Approval Auto supply 2 · Luca Berg Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 72.00 EUR. It belongs on the Suppliers · Approval Auto book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        ApprovalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Approval Auto supply 3 · Freya Rossi Brightbarn · Brightbarn'],
            [
                'sku_code' => 'Approval Auto supply 3 · Freya Rossi Brightbarn · Brightbarn',
                'pack_qty' => 48,
                'next_delivery' => '2026-12-03',
                'min_order' => 48,
                'supply_note' => 'Approval Auto supply 3 · Freya Rossi Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 96.00 EUR. It belongs on the Suppliers · Approval Auto book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        ApprovalAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'Approval Auto supply 4 · Mateo Berg Brightbarn · Brightbarn'],
            [
                'sku_code' => 'Approval Auto supply 4 · Mateo Berg Brightbarn · Brightbarn',
                'pack_qty' => 53,
                'next_delivery' => '2026-12-04',
                'min_order' => 53,
                'supply_note' => 'Approval Auto supply 4 · Mateo Berg Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 120.00 EUR. It belongs on the Suppliers · Approval Auto book and is not reused by another application.',
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        ApprovalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Auto diary 1 · Clara Rossi Brightbarn · Brightbarn'],
            [
                'owner_name' => 'Approval Auto diary 1 · Clara Rossi Brightbarn · Brightbarn',
                'witness_name' => 'Clara Rossi Brightbarn',
                'cost_impact' => 59.00,
                'public_flag' => true,
                'diary_note' => 'Approval Auto diary 1 · Clara Rossi Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 59.00 EUR. It belongs on the Diary · Brightbarn book and is not reused by another application.',
                'happened_at' => '2026-12-01 08:15:00'
            ]
        );
        ApprovalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Auto diary 2 · Soren Berg Brightbarn · Brightbarn'],
            [
                'owner_name' => 'Approval Auto diary 2 · Soren Berg Brightbarn · Brightbarn',
                'witness_name' => 'Soren Berg Brightbarn',
                'cost_impact' => 83.00,
                'public_flag' => false,
                'diary_note' => 'Approval Auto diary 2 · Soren Berg Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 83.00 EUR. It belongs on the Diary · Brightbarn book and is not reused by another application.',
                'happened_at' => '2026-12-02 09:15:00'
            ]
        );
        ApprovalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Auto diary 3 · Petra Rossi Brightbarn · Brightbarn'],
            [
                'owner_name' => 'Approval Auto diary 3 · Petra Rossi Brightbarn · Brightbarn',
                'witness_name' => 'Petra Rossi Brightbarn',
                'cost_impact' => 107.00,
                'public_flag' => true,
                'diary_note' => 'Approval Auto diary 3 · Petra Rossi Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 107.00 EUR. It belongs on the Diary · Brightbarn book and is not reused by another application.',
                'happened_at' => '2026-12-03 10:15:00'
            ]
        );
        ApprovalAutoDiary::query()->updateOrCreate(
            ['owner_name' => 'Approval Auto diary 4 · Nolan Berg Brightbarn · Brightbarn'],
            [
                'owner_name' => 'Approval Auto diary 4 · Nolan Berg Brightbarn · Brightbarn',
                'witness_name' => 'Nolan Berg Brightbarn',
                'cost_impact' => 131.00,
                'public_flag' => false,
                'diary_note' => 'Approval Auto diary 4 · Nolan Berg Brightbarn · Brightbarn is a automotive row for Brightbarn in Amsterdam, Netherlands. The amount on this row is 131.00 EUR. It belongs on the Diary · Brightbarn book and is not reused by another application.',
                'happened_at' => '2026-12-04 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'approval-auto-open'],
            [
                'title' => 'How Brightbarn opens Approval Auto',
                'excerpt' => 'Approval Auto at Brightbarn is how a Amsterdam garage opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Brightbarn in Amsterdam runs Approval Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'approval-auto-monday'],
            [
                'title' => 'Approval Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Approval Auto, then Money · Brightbarn, then Diary · Brightbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
