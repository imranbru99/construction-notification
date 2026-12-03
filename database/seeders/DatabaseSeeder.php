<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionNotificationRecord;
use App\Models\ConstructionNotificationParty;
use App\Models\ConstructionNotificationCash;
use App\Models\ConstructionNotificationCrew;
use App\Models\ConstructionNotificationSupply;
use App\Models\ConstructionNotificationDiary;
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
                'name' => 'Brightyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000256',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-notification.test'],
            [
                'name' => 'Omar Qureshi Brightyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000002561',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-notification.test'],
            [
                'name' => 'Layla Haddad Brightyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000002562',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightyard',
            'legal_name' => 'Brightyard Construction Notification',
            'tagline' => 'Construction Notification in Riyadh',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '356 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000256',
            'company_email' => 'hello@construction-notification.test',
            'whatsapp' => '96600000256',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'BRIG-0256',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionNotificationRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Notification record 1 · Omar Qureshi Brightyard · Brightyard'],
            [
                'job_code' => 'Construction Notification record 1 · Omar Qureshi Brightyard · Brightyard',
                'site_name' => 'Omar Qureshi Brightyard',
                'cost_to_date' => 104.00,
                'report_on' => '2026-12-14',
                'safe_to_work' => true,
                'window_start' => '2026-12-14 08:15:00'
            ]
        );
        ConstructionNotificationRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Notification record 2 · Layla Haddad Brightyard · Brightyard'],
            [
                'job_code' => 'Construction Notification record 2 · Layla Haddad Brightyard · Brightyard',
                'site_name' => 'Layla Haddad Brightyard',
                'cost_to_date' => 128.00,
                'report_on' => '2026-12-15',
                'safe_to_work' => false,
                'window_start' => '2026-12-15 09:15:00'
            ]
        );
        ConstructionNotificationRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Notification record 3 · Hassan Qureshi Brightyard · Brightyard'],
            [
                'job_code' => 'Construction Notification record 3 · Hassan Qureshi Brightyard · Brightyard',
                'site_name' => 'Hassan Qureshi Brightyard',
                'cost_to_date' => 152.00,
                'report_on' => '2026-12-16',
                'safe_to_work' => true,
                'window_start' => '2026-12-16 10:15:00'
            ]
        );
        ConstructionNotificationRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Notification record 4 · Yara Haddad Brightyard · Brightyard'],
            [
                'job_code' => 'Construction Notification record 4 · Yara Haddad Brightyard · Brightyard',
                'site_name' => 'Yara Haddad Brightyard',
                'cost_to_date' => 176.00,
                'report_on' => '2026-12-17',
                'safe_to_work' => false,
                'window_start' => '2026-12-17 11:15:00'
            ]
        );
        ConstructionNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Construction Notification party 1 · Karim Qureshi Brightyard · Brightyard'],
            [
                'account_name' => 'Construction Notification party 1 · Karim Qureshi Brightyard · Brightyard',
                'contact_name' => 'Karim Qureshi Brightyard',
                'open_balance' => 115.00,
                'since_on' => '2026-12-14',
                'location_name' => 'Karim Qureshi Brightyard',
                'handler_name' => 'Karim Qureshi Brightyard'
            ]
        );
        ConstructionNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Construction Notification party 2 · Hiba Haddad Brightyard · Brightyard'],
            [
                'account_name' => 'Construction Notification party 2 · Hiba Haddad Brightyard · Brightyard',
                'contact_name' => 'Hiba Haddad Brightyard',
                'open_balance' => 139.00,
                'since_on' => '2026-12-15',
                'location_name' => 'Hiba Haddad Brightyard',
                'handler_name' => 'Hiba Haddad Brightyard'
            ]
        );
        ConstructionNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Construction Notification party 3 · Samir Qureshi Brightyard · Brightyard'],
            [
                'account_name' => 'Construction Notification party 3 · Samir Qureshi Brightyard · Brightyard',
                'contact_name' => 'Samir Qureshi Brightyard',
                'open_balance' => 163.00,
                'since_on' => '2026-12-16',
                'location_name' => 'Samir Qureshi Brightyard',
                'handler_name' => 'Samir Qureshi Brightyard'
            ]
        );
        ConstructionNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Construction Notification party 4 · Dina Haddad Brightyard · Brightyard'],
            [
                'account_name' => 'Construction Notification party 4 · Dina Haddad Brightyard · Brightyard',
                'contact_name' => 'Dina Haddad Brightyard',
                'open_balance' => 187.00,
                'since_on' => '2026-12-17',
                'location_name' => 'Dina Haddad Brightyard',
                'handler_name' => 'Dina Haddad Brightyard'
            ]
        );
        ConstructionNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Notification cash 1 · Rashid Qureshi Brightyard · Brightyard'],
            [
                'payer_name' => 'Construction Notification cash 1 · Rashid Qureshi Brightyard · Brightyard',
                'tax_amount' => 126.00,
                'paid_amount' => 126.00,
                'reference_code' => 'Riyadh Reference 1',
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        ConstructionNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Notification cash 2 · Salma Haddad Brightyard · Brightyard'],
            [
                'payer_name' => 'Construction Notification cash 2 · Salma Haddad Brightyard · Brightyard',
                'tax_amount' => 150.00,
                'paid_amount' => 150.00,
                'reference_code' => 'Riyadh Reference 2',
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        ConstructionNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Notification cash 3 · Farid Qureshi Brightyard · Brightyard'],
            [
                'payer_name' => 'Construction Notification cash 3 · Farid Qureshi Brightyard · Brightyard',
                'tax_amount' => 174.00,
                'paid_amount' => 174.00,
                'reference_code' => 'Riyadh Reference 3',
                'receipt_sent' => true,
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        ConstructionNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Notification cash 4 · Amira Haddad Brightyard · Brightyard'],
            [
                'payer_name' => 'Construction Notification cash 4 · Amira Haddad Brightyard · Brightyard',
                'tax_amount' => 198.00,
                'paid_amount' => 198.00,
                'reference_code' => 'Riyadh Reference 4',
                'receipt_sent' => false,
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        ConstructionNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Notification crew 1 · Omar Qureshi Brightyard · Brightyard'],
            [
                'role_title' => 'Construction Notification crew 1 · Omar Qureshi Brightyard · Brightyard',
                'hired_on' => '2026-12-14',
                'skill_name' => 'Omar Qureshi Brightyard',
                'overtime_ok' => true,
                'badge_code' => 'Riyadh Badge 1',
                'crew_note' => 'Construction Notification crew 1 · Omar Qureshi Brightyard · Brightyard is a construction row for Brightyard in Riyadh, Saudi Arabia. The amount on this row is 137.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        ConstructionNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Notification crew 2 · Layla Haddad Brightyard · Brightyard'],
            [
                'role_title' => 'Construction Notification crew 2 · Layla Haddad Brightyard · Brightyard',
                'hired_on' => '2026-12-15',
                'skill_name' => 'Layla Haddad Brightyard',
                'overtime_ok' => false,
                'badge_code' => 'Riyadh Badge 2',
                'crew_note' => 'Construction Notification crew 2 · Layla Haddad Brightyard · Brightyard is a construction row for Brightyard in Riyadh, Saudi Arabia. The amount on this row is 161.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        ConstructionNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Notification crew 3 · Hassan Qureshi Brightyard · Brightyard'],
            [
                'role_title' => 'Construction Notification crew 3 · Hassan Qureshi Brightyard · Brightyard',
                'hired_on' => '2026-12-16',
                'skill_name' => 'Hassan Qureshi Brightyard',
                'overtime_ok' => true,
                'badge_code' => 'Riyadh Badge 3',
                'crew_note' => 'Construction Notification crew 3 · Hassan Qureshi Brightyard · Brightyard is a construction row for Brightyard in Riyadh, Saudi Arabia. The amount on this row is 185.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        ConstructionNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Notification crew 4 · Yara Haddad Brightyard · Brightyard'],
            [
                'role_title' => 'Construction Notification crew 4 · Yara Haddad Brightyard · Brightyard',
                'hired_on' => '2026-12-17',
                'skill_name' => 'Yara Haddad Brightyard',
                'overtime_ok' => false,
                'badge_code' => 'Riyadh Badge 4',
                'crew_note' => 'Construction Notification crew 4 · Yara Haddad Brightyard · Brightyard is a construction row for Brightyard in Riyadh, Saudi Arabia. The amount on this row is 209.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.'
            ]
        );
        ConstructionNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Notification supply 1 · Karim Qureshi Brightyard · Brightyard'],
            [
                'item_name' => 'Construction Notification supply 1 · Karim Qureshi Brightyard · Brightyard',
                'next_delivery' => '2026-12-14',
                'min_order' => 78,
                'quality_ok' => true,
                'tax_number' => 'Riyadh Tax number 1',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        ConstructionNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Notification supply 2 · Hiba Haddad Brightyard · Brightyard'],
            [
                'item_name' => 'Construction Notification supply 2 · Hiba Haddad Brightyard · Brightyard',
                'next_delivery' => '2026-12-15',
                'min_order' => 83,
                'quality_ok' => false,
                'tax_number' => 'Riyadh Tax number 2',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        ConstructionNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Notification supply 3 · Samir Qureshi Brightyard · Brightyard'],
            [
                'item_name' => 'Construction Notification supply 3 · Samir Qureshi Brightyard · Brightyard',
                'next_delivery' => '2026-12-16',
                'min_order' => 88,
                'quality_ok' => true,
                'tax_number' => 'Riyadh Tax number 3',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        ConstructionNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Notification supply 4 · Dina Haddad Brightyard · Brightyard'],
            [
                'item_name' => 'Construction Notification supply 4 · Dina Haddad Brightyard · Brightyard',
                'next_delivery' => '2026-12-17',
                'min_order' => 3,
                'quality_ok' => false,
                'tax_number' => 'Riyadh Tax number 4',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        ConstructionNotificationDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Notification diary 1 · Rashid Qureshi Brightyard · Brightyard'],
            [
                'witness_name' => 'Construction Notification diary 1 · Rashid Qureshi Brightyard · Brightyard',
                'attachment_ref' => 'Riyadh File reference 1',
                'cost_impact' => 159.00,
                'public_flag' => true,
                'next_step' => 'Riyadh Next step 1',
                'happened_on' => '2026-12-14'
            ]
        );
        ConstructionNotificationDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Notification diary 2 · Salma Haddad Brightyard · Brightyard'],
            [
                'witness_name' => 'Construction Notification diary 2 · Salma Haddad Brightyard · Brightyard',
                'attachment_ref' => 'Riyadh File reference 2',
                'cost_impact' => 183.00,
                'public_flag' => false,
                'next_step' => 'Riyadh Next step 2',
                'happened_on' => '2026-12-15'
            ]
        );
        ConstructionNotificationDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Notification diary 3 · Farid Qureshi Brightyard · Brightyard'],
            [
                'witness_name' => 'Construction Notification diary 3 · Farid Qureshi Brightyard · Brightyard',
                'attachment_ref' => 'Riyadh File reference 3',
                'cost_impact' => 207.00,
                'public_flag' => true,
                'next_step' => 'Riyadh Next step 3',
                'happened_on' => '2026-12-16'
            ]
        );
        ConstructionNotificationDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Notification diary 4 · Amira Haddad Brightyard · Brightyard'],
            [
                'witness_name' => 'Construction Notification diary 4 · Amira Haddad Brightyard · Brightyard',
                'attachment_ref' => 'Riyadh File reference 4',
                'cost_impact' => 231.00,
                'public_flag' => false,
                'next_step' => 'Riyadh Next step 4',
                'happened_on' => '2026-12-17'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-notification-open'],
            [
                'title' => 'How Brightyard opens Construction Notification',
                'excerpt' => 'For construction in Riyadh, Brightyard uses Construction Notification instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Brightyard in Riyadh runs Construction Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-notification-monday'],
            [
                'title' => 'Construction Notification Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Notification, then Money · Brightyard, then Diary · Brightyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
