<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ReviewManagerPropertyRecord;
use App\Models\ReviewManagerPropertyParty;
use App\Models\ReviewManagerPropertyCash;
use App\Models\ReviewManagerPropertyCrew;
use App\Models\ReviewManagerPropertySupply;
use App\Models\ReviewManagerPropertyDiary;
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
                'name' => 'Vividtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000448',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@review-manager-property.test'],
            [
                'name' => 'Amara Bello Vividtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000004481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@review-manager-property.test'],
            [
                'name' => 'Chika Diallo Vividtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000004482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividtable',
            'legal_name' => 'Vividtable Review Manager Property',
            'tagline' => 'Review Manager Property in Addis Ababa',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '548 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000448',
            'company_email' => 'hello@review-manager-property.test',
            'whatsapp' => '25100000448',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'VIVI-0448',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ReviewManagerPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Review Manager Property record 1 · Amara Bello Vividtable · Vividtable'],
            [
                'property_code' => 'Review Manager Property record 1 · Amara Bello Vividtable · Vividtable',
                'address_line' => 'Addis Ababa Address 1',
                'available_on' => '2026-12-17',
                'property_note' => 'Review Manager Property record 1 · Amara Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3752.00 ETB. It belongs on the Review Manager Property book and is not reused by another application.',
                'viewing_on' => '2026-12-17',
                'sequence_no' => 90
            ]
        );
        ReviewManagerPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Review Manager Property record 2 · Chika Diallo Vividtable · Vividtable'],
            [
                'property_code' => 'Review Manager Property record 2 · Chika Diallo Vividtable · Vividtable',
                'address_line' => 'Addis Ababa Address 2',
                'available_on' => '2026-12-18',
                'property_note' => 'Review Manager Property record 2 · Chika Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3776.00 ETB. It belongs on the Review Manager Property book and is not reused by another application.',
                'viewing_on' => '2026-12-18',
                'sequence_no' => 5
            ]
        );
        ReviewManagerPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Review Manager Property record 3 · Kwame Bello Vividtable · Vividtable'],
            [
                'property_code' => 'Review Manager Property record 3 · Kwame Bello Vividtable · Vividtable',
                'address_line' => 'Addis Ababa Address 3',
                'available_on' => '2026-12-19',
                'property_note' => 'Review Manager Property record 3 · Kwame Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3800.00 ETB. It belongs on the Review Manager Property book and is not reused by another application.',
                'viewing_on' => '2026-12-19',
                'sequence_no' => 10
            ]
        );
        ReviewManagerPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Review Manager Property record 4 · Amina Diallo Vividtable · Vividtable'],
            [
                'property_code' => 'Review Manager Property record 4 · Amina Diallo Vividtable · Vividtable',
                'address_line' => 'Addis Ababa Address 4',
                'available_on' => '2026-12-20',
                'property_note' => 'Review Manager Property record 4 · Amina Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3824.00 ETB. It belongs on the Review Manager Property book and is not reused by another application.',
                'viewing_on' => '2026-12-20',
                'sequence_no' => 15
            ]
        );
        ReviewManagerPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Property party 1 · Jelani Bello Vividtable · Vividtable'],
            [
                'account_name' => 'Review Manager Property party 1 · Jelani Bello Vividtable · Vividtable',
                'contact_name' => 'Jelani Bello Vividtable',
                'credit_ok' => true,
                'account_note' => 'Review Manager Property party 1 · Jelani Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3763.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.',
                'channel_name' => 'Jelani Bello Vividtable',
                'condition_note' => 'Review Manager Property party 1 · Jelani Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3763.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Property party 2 · Zuri Diallo Vividtable · Vividtable'],
            [
                'account_name' => 'Review Manager Property party 2 · Zuri Diallo Vividtable · Vividtable',
                'contact_name' => 'Zuri Diallo Vividtable',
                'credit_ok' => false,
                'account_note' => 'Review Manager Property party 2 · Zuri Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3787.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.',
                'channel_name' => 'Zuri Diallo Vividtable',
                'condition_note' => 'Review Manager Property party 2 · Zuri Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3787.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Property party 3 · Kofi Bello Vividtable · Vividtable'],
            [
                'account_name' => 'Review Manager Property party 3 · Kofi Bello Vividtable · Vividtable',
                'contact_name' => 'Kofi Bello Vividtable',
                'credit_ok' => true,
                'account_note' => 'Review Manager Property party 3 · Kofi Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3811.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.',
                'channel_name' => 'Kofi Bello Vividtable',
                'condition_note' => 'Review Manager Property party 3 · Kofi Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3811.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertyParty::query()->updateOrCreate(
            ['account_name' => 'Review Manager Property party 4 · Ayo Diallo Vividtable · Vividtable'],
            [
                'account_name' => 'Review Manager Property party 4 · Ayo Diallo Vividtable · Vividtable',
                'contact_name' => 'Ayo Diallo Vividtable',
                'credit_ok' => false,
                'account_note' => 'Review Manager Property party 4 · Ayo Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3835.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.',
                'channel_name' => 'Ayo Diallo Vividtable',
                'condition_note' => 'Review Manager Property party 4 · Ayo Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3835.00 ETB. It belongs on the Accounts · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Property cash 1 · Imani Bello Vividtable · Vividtable'],
            [
                'currency_code' => 'Review Manager Property cash 1 · Imani Bello Vividtable · Vividtable',
                'approved_flag' => true,
                'money_note' => 'Review Manager Property cash 1 · Imani Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3774.00 ETB. It belongs on the Money · Vividtable book and is not reused by another application.',
                'paid_amount' => 3774.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-17'
            ]
        );
        ReviewManagerPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Property cash 2 · Thabo Diallo Vividtable · Vividtable'],
            [
                'currency_code' => 'Review Manager Property cash 2 · Thabo Diallo Vividtable · Vividtable',
                'approved_flag' => false,
                'money_note' => 'Review Manager Property cash 2 · Thabo Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3798.00 ETB. It belongs on the Money · Vividtable book and is not reused by another application.',
                'paid_amount' => 3798.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-18'
            ]
        );
        ReviewManagerPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Property cash 3 · Nia Bello Vividtable · Vividtable'],
            [
                'currency_code' => 'Review Manager Property cash 3 · Nia Bello Vividtable · Vividtable',
                'approved_flag' => true,
                'money_note' => 'Review Manager Property cash 3 · Nia Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3822.00 ETB. It belongs on the Money · Vividtable book and is not reused by another application.',
                'paid_amount' => 3822.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-19'
            ]
        );
        ReviewManagerPropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Review Manager Property cash 4 · Sefu Diallo Vividtable · Vividtable'],
            [
                'currency_code' => 'Review Manager Property cash 4 · Sefu Diallo Vividtable · Vividtable',
                'approved_flag' => false,
                'money_note' => 'Review Manager Property cash 4 · Sefu Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3846.00 ETB. It belongs on the Money · Vividtable book and is not reused by another application.',
                'paid_amount' => 3846.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-20'
            ]
        );
        ReviewManagerPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Property crew 1 · Amara Bello Vividtable · Vividtable'],
            [
                'station_name' => 'Review Manager Property crew 1 · Amara Bello Vividtable · Vividtable',
                'skill_name' => 'Amara Bello Vividtable',
                'overtime_ok' => true,
                'badge_code' => 'Addis Ababa Badge 1',
                'emergency_name' => 'Amara Bello Vividtable',
                'language_name' => 'Amara Bello Vividtable'
            ]
        );
        ReviewManagerPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Property crew 2 · Chika Diallo Vividtable · Vividtable'],
            [
                'station_name' => 'Review Manager Property crew 2 · Chika Diallo Vividtable · Vividtable',
                'skill_name' => 'Chika Diallo Vividtable',
                'overtime_ok' => false,
                'badge_code' => 'Addis Ababa Badge 2',
                'emergency_name' => 'Chika Diallo Vividtable',
                'language_name' => 'Chika Diallo Vividtable'
            ]
        );
        ReviewManagerPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Property crew 3 · Kwame Bello Vividtable · Vividtable'],
            [
                'station_name' => 'Review Manager Property crew 3 · Kwame Bello Vividtable · Vividtable',
                'skill_name' => 'Kwame Bello Vividtable',
                'overtime_ok' => true,
                'badge_code' => 'Addis Ababa Badge 3',
                'emergency_name' => 'Kwame Bello Vividtable',
                'language_name' => 'Kwame Bello Vividtable'
            ]
        );
        ReviewManagerPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'Review Manager Property crew 4 · Amina Diallo Vividtable · Vividtable'],
            [
                'station_name' => 'Review Manager Property crew 4 · Amina Diallo Vividtable · Vividtable',
                'skill_name' => 'Amina Diallo Vividtable',
                'overtime_ok' => false,
                'badge_code' => 'Addis Ababa Badge 4',
                'emergency_name' => 'Amina Diallo Vividtable',
                'language_name' => 'Amina Diallo Vividtable'
            ]
        );
        ReviewManagerPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Property supply 1 · Jelani Bello Vividtable · Vividtable'],
            [
                'supplier_name' => 'Review Manager Property supply 1 · Jelani Bello Vividtable · Vividtable',
                'item_name' => 'Jelani Bello Vividtable',
                'sku_code' => 'Addis Ababa Supplier SKU 1',
                'last_cost' => 3796.00,
                'warehouse_name' => 'Jelani Bello Vividtable',
                'supply_note' => 'Review Manager Property supply 1 · Jelani Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3796.00 ETB. It belongs on the Suppliers · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Property supply 2 · Zuri Diallo Vividtable · Vividtable'],
            [
                'supplier_name' => 'Review Manager Property supply 2 · Zuri Diallo Vividtable · Vividtable',
                'item_name' => 'Zuri Diallo Vividtable',
                'sku_code' => 'Addis Ababa Supplier SKU 2',
                'last_cost' => 3820.00,
                'warehouse_name' => 'Zuri Diallo Vividtable',
                'supply_note' => 'Review Manager Property supply 2 · Zuri Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3820.00 ETB. It belongs on the Suppliers · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Property supply 3 · Kofi Bello Vividtable · Vividtable'],
            [
                'supplier_name' => 'Review Manager Property supply 3 · Kofi Bello Vividtable · Vividtable',
                'item_name' => 'Kofi Bello Vividtable',
                'sku_code' => 'Addis Ababa Supplier SKU 3',
                'last_cost' => 3844.00,
                'warehouse_name' => 'Kofi Bello Vividtable',
                'supply_note' => 'Review Manager Property supply 3 · Kofi Bello Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3844.00 ETB. It belongs on the Suppliers · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertySupply::query()->updateOrCreate(
            ['supplier_name' => 'Review Manager Property supply 4 · Ayo Diallo Vividtable · Vividtable'],
            [
                'supplier_name' => 'Review Manager Property supply 4 · Ayo Diallo Vividtable · Vividtable',
                'item_name' => 'Ayo Diallo Vividtable',
                'sku_code' => 'Addis Ababa Supplier SKU 4',
                'last_cost' => 3868.00,
                'warehouse_name' => 'Ayo Diallo Vividtable',
                'supply_note' => 'Review Manager Property supply 4 · Ayo Diallo Vividtable · Vividtable is a real estate row for Vividtable in Addis Ababa, Ethiopia. The amount on this row is 3868.00 ETB. It belongs on the Suppliers · Review Manager Property book and is not reused by another application.'
            ]
        );
        ReviewManagerPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Property diary 1 · Imani Bello Vividtable · Vividtable'],
            [
                'entry_title' => 'Review Manager Property diary 1 · Imani Bello Vividtable · Vividtable',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 08:15:00',
                'severity' => 'info',
                'cost_impact' => 3807.00,
                'next_step' => 'Addis Ababa Next step 1'
            ]
        );
        ReviewManagerPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Property diary 2 · Thabo Diallo Vividtable · Vividtable'],
            [
                'entry_title' => 'Review Manager Property diary 2 · Thabo Diallo Vividtable · Vividtable',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 09:15:00',
                'severity' => 'watch',
                'cost_impact' => 3831.00,
                'next_step' => 'Addis Ababa Next step 2'
            ]
        );
        ReviewManagerPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Property diary 3 · Nia Bello Vividtable · Vividtable'],
            [
                'entry_title' => 'Review Manager Property diary 3 · Nia Bello Vividtable · Vividtable',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 10:15:00',
                'severity' => 'act',
                'cost_impact' => 3855.00,
                'next_step' => 'Addis Ababa Next step 3'
            ]
        );
        ReviewManagerPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'Review Manager Property diary 4 · Sefu Diallo Vividtable · Vividtable'],
            [
                'entry_title' => 'Review Manager Property diary 4 · Sefu Diallo Vividtable · Vividtable',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 11:15:00',
                'severity' => 'stop',
                'cost_impact' => 3879.00,
                'next_step' => 'Addis Ababa Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'review-manager-property-open'],
            [
                'title' => 'How Vividtable opens Review Manager Property',
                'excerpt' => 'Vividtable in Addis Ababa: For real estate in Addis Ababa, Vividtable uses Review Manager Property instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Vividtable in Addis Ababa runs Review Manager Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'review-manager-property-monday'],
            [
                'title' => 'Review Manager Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Review Manager Property, then Money · Vividtable, then Diary · Vividtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
