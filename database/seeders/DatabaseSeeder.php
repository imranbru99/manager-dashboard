<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManagerDashboardRecord;
use App\Models\ManagerDashboardParty;
use App\Models\ManagerDashboardCash;
use App\Models\ManagerDashboardCrew;
use App\Models\ManagerDashboardSupply;
use App\Models\ManagerDashboardDiary;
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
                'name' => 'Metrowest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000969',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manager-dashboard.test'],
            [
                'name' => 'Amina Begum Metrowest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000009691',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manager-dashboard.test'],
            [
                'name' => 'Yusuf Islam Metrowest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000009692',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metrowest',
            'legal_name' => 'Metrowest Manager Dashboard',
            'tagline' => 'Manager Dashboard in Karachi',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '1069 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000969',
            'company_email' => 'hello@manager-dashboard.test',
            'whatsapp' => '9200000969',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'METR-0969',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManagerDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Manager Dashboard record 1 · Amina Begum Metrowest · Metrowest'],
            [
                'job_title' => 'Manager Dashboard record 1 · Amina Begum Metrowest · Metrowest',
                'booked_for' => '2026-12-25 08:15:00',
                'due_on' => '2026-12-25',
                'reference_code' => 'Karachi Reference 1',
                'balance_due' => 4051.00,
                'condition_note' => 'Manager Dashboard record 1 · Amina Begum Metrowest · Metrowest is a local business row for Metrowest in Karachi, Pakistan. The amount on this row is 4051.00 PKR. It belongs on the Manager Dashboard book and is not reused by another application.'
            ]
        );
        ManagerDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Manager Dashboard record 2 · Yusuf Islam Metrowest · Metrowest'],
            [
                'job_title' => 'Manager Dashboard record 2 · Yusuf Islam Metrowest · Metrowest',
                'booked_for' => '2026-12-26 09:15:00',
                'due_on' => '2026-12-26',
                'reference_code' => 'Karachi Reference 2',
                'balance_due' => 4075.00,
                'condition_note' => 'Manager Dashboard record 2 · Yusuf Islam Metrowest · Metrowest is a local business row for Metrowest in Karachi, Pakistan. The amount on this row is 4075.00 PKR. It belongs on the Manager Dashboard book and is not reused by another application.'
            ]
        );
        ManagerDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Manager Dashboard record 3 · Noor Begum Metrowest · Metrowest'],
            [
                'job_title' => 'Manager Dashboard record 3 · Noor Begum Metrowest · Metrowest',
                'booked_for' => '2026-12-27 10:15:00',
                'due_on' => '2026-12-27',
                'reference_code' => 'Karachi Reference 3',
                'balance_due' => 4099.00,
                'condition_note' => 'Manager Dashboard record 3 · Noor Begum Metrowest · Metrowest is a local business row for Metrowest in Karachi, Pakistan. The amount on this row is 4099.00 PKR. It belongs on the Manager Dashboard book and is not reused by another application.'
            ]
        );
        ManagerDashboardRecord::query()->updateOrCreate(
            ['job_title' => 'Manager Dashboard record 4 · Farid Islam Metrowest · Metrowest'],
            [
                'job_title' => 'Manager Dashboard record 4 · Farid Islam Metrowest · Metrowest',
                'booked_for' => '2026-12-01 11:15:00',
                'due_on' => '2026-12-01',
                'reference_code' => 'Karachi Reference 4',
                'balance_due' => 4123.00,
                'condition_note' => 'Manager Dashboard record 4 · Farid Islam Metrowest · Metrowest is a local business row for Metrowest in Karachi, Pakistan. The amount on this row is 4123.00 PKR. It belongs on the Manager Dashboard book and is not reused by another application.'
            ]
        );
        ManagerDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manager Dashboard party 1 · Hana Begum Metrowest · Metrowest'],
            [
                'account_name' => 'Manager Dashboard party 1 · Hana Begum Metrowest · Metrowest',
                'phone_no' => 'Karachi Phone 1',
                'city_name' => 'Hana Begum Metrowest',
                'channel_name' => 'Hana Begum Metrowest',
                'tax_amount' => 4062.00,
                'source_name' => 'Hana Begum Metrowest'
            ]
        );
        ManagerDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manager Dashboard party 2 · Imran Islam Metrowest · Metrowest'],
            [
                'account_name' => 'Manager Dashboard party 2 · Imran Islam Metrowest · Metrowest',
                'phone_no' => 'Karachi Phone 2',
                'city_name' => 'Imran Islam Metrowest',
                'channel_name' => 'Imran Islam Metrowest',
                'tax_amount' => 4086.00,
                'source_name' => 'Imran Islam Metrowest'
            ]
        );
        ManagerDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manager Dashboard party 3 · Sadia Begum Metrowest · Metrowest'],
            [
                'account_name' => 'Manager Dashboard party 3 · Sadia Begum Metrowest · Metrowest',
                'phone_no' => 'Karachi Phone 3',
                'city_name' => 'Sadia Begum Metrowest',
                'channel_name' => 'Sadia Begum Metrowest',
                'tax_amount' => 4110.00,
                'source_name' => 'Sadia Begum Metrowest'
            ]
        );
        ManagerDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Manager Dashboard party 4 · Rahim Islam Metrowest · Metrowest'],
            [
                'account_name' => 'Manager Dashboard party 4 · Rahim Islam Metrowest · Metrowest',
                'phone_no' => 'Karachi Phone 4',
                'city_name' => 'Rahim Islam Metrowest',
                'channel_name' => 'Rahim Islam Metrowest',
                'tax_amount' => 4134.00,
                'source_name' => 'Rahim Islam Metrowest'
            ]
        );
        ManagerDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Manager Dashboard cash 1 · Lamia Begum Metrowest · Metrowest'],
            [
                'money_title' => 'Manager Dashboard cash 1 · Lamia Begum Metrowest · Metrowest',
                'payer_name' => 'Lamia Begum Metrowest',
                'tax_amount' => 4073.00,
                'paid_amount' => 4073.00,
                'currency_code' => 'Karachi Currency 1',
                'approved_flag' => true
            ]
        );
        ManagerDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Manager Dashboard cash 2 · Kabir Islam Metrowest · Metrowest'],
            [
                'money_title' => 'Manager Dashboard cash 2 · Kabir Islam Metrowest · Metrowest',
                'payer_name' => 'Kabir Islam Metrowest',
                'tax_amount' => 4097.00,
                'paid_amount' => 4097.00,
                'currency_code' => 'Karachi Currency 2',
                'approved_flag' => false
            ]
        );
        ManagerDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Manager Dashboard cash 3 · Nusrat Begum Metrowest · Metrowest'],
            [
                'money_title' => 'Manager Dashboard cash 3 · Nusrat Begum Metrowest · Metrowest',
                'payer_name' => 'Nusrat Begum Metrowest',
                'tax_amount' => 4121.00,
                'paid_amount' => 4121.00,
                'currency_code' => 'Karachi Currency 3',
                'approved_flag' => true
            ]
        );
        ManagerDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Manager Dashboard cash 4 · Tariq Islam Metrowest · Metrowest'],
            [
                'money_title' => 'Manager Dashboard cash 4 · Tariq Islam Metrowest · Metrowest',
                'payer_name' => 'Tariq Islam Metrowest',
                'tax_amount' => 4145.00,
                'paid_amount' => 4145.00,
                'currency_code' => 'Karachi Currency 4',
                'approved_flag' => false
            ]
        );
        ManagerDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Manager Dashboard crew 1 · Amina Begum Metrowest · Metrowest'],
            [
                'crew_name' => 'Manager Dashboard crew 1 · Amina Begum Metrowest · Metrowest',
                'role_title' => 'Karachi Role title 1',
                'hours_week' => 71,
                'station_name' => 'Amina Begum Metrowest',
                'overtime_ok' => true,
                'language_name' => 'Amina Begum Metrowest'
            ]
        );
        ManagerDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Manager Dashboard crew 2 · Yusuf Islam Metrowest · Metrowest'],
            [
                'crew_name' => 'Manager Dashboard crew 2 · Yusuf Islam Metrowest · Metrowest',
                'role_title' => 'Karachi Role title 2',
                'hours_week' => 76,
                'station_name' => 'Yusuf Islam Metrowest',
                'overtime_ok' => false,
                'language_name' => 'Yusuf Islam Metrowest'
            ]
        );
        ManagerDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Manager Dashboard crew 3 · Noor Begum Metrowest · Metrowest'],
            [
                'crew_name' => 'Manager Dashboard crew 3 · Noor Begum Metrowest · Metrowest',
                'role_title' => 'Karachi Role title 3',
                'hours_week' => 81,
                'station_name' => 'Noor Begum Metrowest',
                'overtime_ok' => true,
                'language_name' => 'Noor Begum Metrowest'
            ]
        );
        ManagerDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Manager Dashboard crew 4 · Farid Islam Metrowest · Metrowest'],
            [
                'crew_name' => 'Manager Dashboard crew 4 · Farid Islam Metrowest · Metrowest',
                'role_title' => 'Karachi Role title 4',
                'hours_week' => 86,
                'station_name' => 'Farid Islam Metrowest',
                'overtime_ok' => false,
                'language_name' => 'Farid Islam Metrowest'
            ]
        );
        ManagerDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Manager Dashboard supply 1 · Hana Begum Metrowest · Metrowest'],
            [
                'supplier_name' => 'Manager Dashboard supply 1 · Hana Begum Metrowest · Metrowest',
                'item_name' => 'Hana Begum Metrowest',
                'contact_name' => 'Hana Begum Metrowest',
                'warehouse_name' => 'Hana Begum Metrowest',
                'tax_number' => 'Karachi Tax number 1',
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        ManagerDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Manager Dashboard supply 2 · Imran Islam Metrowest · Metrowest'],
            [
                'supplier_name' => 'Manager Dashboard supply 2 · Imran Islam Metrowest · Metrowest',
                'item_name' => 'Imran Islam Metrowest',
                'contact_name' => 'Imran Islam Metrowest',
                'warehouse_name' => 'Imran Islam Metrowest',
                'tax_number' => 'Karachi Tax number 2',
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        ManagerDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Manager Dashboard supply 3 · Sadia Begum Metrowest · Metrowest'],
            [
                'supplier_name' => 'Manager Dashboard supply 3 · Sadia Begum Metrowest · Metrowest',
                'item_name' => 'Sadia Begum Metrowest',
                'contact_name' => 'Sadia Begum Metrowest',
                'warehouse_name' => 'Sadia Begum Metrowest',
                'tax_number' => 'Karachi Tax number 3',
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        ManagerDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Manager Dashboard supply 4 · Rahim Islam Metrowest · Metrowest'],
            [
                'supplier_name' => 'Manager Dashboard supply 4 · Rahim Islam Metrowest · Metrowest',
                'item_name' => 'Rahim Islam Metrowest',
                'contact_name' => 'Rahim Islam Metrowest',
                'warehouse_name' => 'Rahim Islam Metrowest',
                'tax_number' => 'Karachi Tax number 4',
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        ManagerDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Manager Dashboard diary 1 · Lamia Begum Metrowest · Metrowest'],
            [
                'entry_title' => 'Manager Dashboard diary 1 · Lamia Begum Metrowest · Metrowest',
                'happened_at' => '2026-12-25 08:15:00',
                'owner_name' => 'Lamia Begum Metrowest',
                'follow_up_on' => '2026-12-25',
                'cost_impact' => 4106.00,
                'public_flag' => true
            ]
        );
        ManagerDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Manager Dashboard diary 2 · Kabir Islam Metrowest · Metrowest'],
            [
                'entry_title' => 'Manager Dashboard diary 2 · Kabir Islam Metrowest · Metrowest',
                'happened_at' => '2026-12-26 09:15:00',
                'owner_name' => 'Kabir Islam Metrowest',
                'follow_up_on' => '2026-12-26',
                'cost_impact' => 4130.00,
                'public_flag' => false
            ]
        );
        ManagerDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Manager Dashboard diary 3 · Nusrat Begum Metrowest · Metrowest'],
            [
                'entry_title' => 'Manager Dashboard diary 3 · Nusrat Begum Metrowest · Metrowest',
                'happened_at' => '2026-12-27 10:15:00',
                'owner_name' => 'Nusrat Begum Metrowest',
                'follow_up_on' => '2026-12-27',
                'cost_impact' => 4154.00,
                'public_flag' => true
            ]
        );
        ManagerDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Manager Dashboard diary 4 · Tariq Islam Metrowest · Metrowest'],
            [
                'entry_title' => 'Manager Dashboard diary 4 · Tariq Islam Metrowest · Metrowest',
                'happened_at' => '2026-12-01 11:15:00',
                'owner_name' => 'Tariq Islam Metrowest',
                'follow_up_on' => '2026-12-01',
                'cost_impact' => 4178.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manager-dashboard-open'],
            [
                'title' => 'How Metrowest opens Manager Dashboard',
                'excerpt' => 'Manager Dashboard is the operating desk Metrowest uses in Karachi for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Metrowest in Karachi runs Manager Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manager-dashboard-monday'],
            [
                'title' => 'Manager Dashboard Monday checklist',
                'category' => 'local business',
                'body' => 'Open Manager Dashboard, then Money · Metrowest, then Diary · Metrowest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
