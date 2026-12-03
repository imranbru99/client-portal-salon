<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalSalonRecord;
use App\Models\ClientPortalSalonParty;
use App\Models\ClientPortalSalonCash;
use App\Models\ClientPortalSalonCrew;
use App\Models\ClientPortalSalonSupply;
use App\Models\ClientPortalSalonDiary;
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
                'name' => 'Willowfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000699',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-salon.test'],
            [
                'name' => 'Mateo Oliveira Willowfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000006991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-salon.test'],
            [
                'name' => 'Sofia Santos Willowfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000006992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowfield',
            'legal_name' => 'Willowfield Client Portal Salon',
            'tagline' => 'Client Portal Salon in Sao Paulo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '799 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000699',
            'company_email' => 'hello@client-portal-salon.test',
            'whatsapp' => '5500000699',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'WILL-0699',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Client Portal Salon record 1 · Mateo Oliveira Willowfield · Willowfield'],
            [
                'service_name' => 'Client Portal Salon record 1 · Mateo Oliveira Willowfield · Willowfield',
                'stylist_name' => 'Mateo Oliveira Willowfield',
                'retail_added' => true,
                'owner_name' => 'Mateo Oliveira Willowfield',
                'tax_amount' => 3721.00,
                'source_name' => 'Mateo Oliveira Willowfield'
            ]
        );
        ClientPortalSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Client Portal Salon record 2 · Sofia Santos Willowfield · Willowfield'],
            [
                'service_name' => 'Client Portal Salon record 2 · Sofia Santos Willowfield · Willowfield',
                'stylist_name' => 'Sofia Santos Willowfield',
                'retail_added' => false,
                'owner_name' => 'Sofia Santos Willowfield',
                'tax_amount' => 3745.00,
                'source_name' => 'Sofia Santos Willowfield'
            ]
        );
        ClientPortalSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Client Portal Salon record 3 · Camila Oliveira Willowfield · Willowfield'],
            [
                'service_name' => 'Client Portal Salon record 3 · Camila Oliveira Willowfield · Willowfield',
                'stylist_name' => 'Camila Oliveira Willowfield',
                'retail_added' => true,
                'owner_name' => 'Camila Oliveira Willowfield',
                'tax_amount' => 3769.00,
                'source_name' => 'Camila Oliveira Willowfield'
            ]
        );
        ClientPortalSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Client Portal Salon record 4 · Andre Santos Willowfield · Willowfield'],
            [
                'service_name' => 'Client Portal Salon record 4 · Andre Santos Willowfield · Willowfield',
                'stylist_name' => 'Andre Santos Willowfield',
                'retail_added' => false,
                'owner_name' => 'Andre Santos Willowfield',
                'tax_amount' => 3793.00,
                'source_name' => 'Andre Santos Willowfield'
            ]
        );
        ClientPortalSalonParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Salon party 1 · Lucia Oliveira Willowfield · Willowfield'],
            [
                'account_name' => 'Client Portal Salon party 1 · Lucia Oliveira Willowfield · Willowfield',
                'contact_name' => 'Lucia Oliveira Willowfield',
                'opened_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'approved_flag' => true,
                'renewal_on' => '2026-12-25'
            ]
        );
        ClientPortalSalonParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Salon party 2 · Diego Santos Willowfield · Willowfield'],
            [
                'account_name' => 'Client Portal Salon party 2 · Diego Santos Willowfield · Willowfield',
                'contact_name' => 'Diego Santos Willowfield',
                'opened_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'approved_flag' => false,
                'renewal_on' => '2026-12-26'
            ]
        );
        ClientPortalSalonParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Salon party 3 · Valentina Oliveira Willowfield · Willowfield'],
            [
                'account_name' => 'Client Portal Salon party 3 · Valentina Oliveira Willowfield · Willowfield',
                'contact_name' => 'Valentina Oliveira Willowfield',
                'opened_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'approved_flag' => true,
                'renewal_on' => '2026-12-27'
            ]
        );
        ClientPortalSalonParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Salon party 4 · Noah Santos Willowfield · Willowfield'],
            [
                'account_name' => 'Client Portal Salon party 4 · Noah Santos Willowfield · Willowfield',
                'contact_name' => 'Noah Santos Willowfield',
                'opened_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'approved_flag' => false,
                'renewal_on' => '2026-12-01'
            ]
        );
        ClientPortalSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Client Portal Salon cash 1 · Isabella Oliveira Willowfield · Willowfield'],
            [
                'payer_name' => 'Client Portal Salon cash 1 · Isabella Oliveira Willowfield · Willowfield',
                'due_on' => '2026-12-25',
                'method_name' => 'cash',
                'reference_code' => 'Sao Paulo Reference 1',
                'late_fee' => 3743.00,
                'approved_flag' => true
            ]
        );
        ClientPortalSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Client Portal Salon cash 2 · Leo Santos Willowfield · Willowfield'],
            [
                'payer_name' => 'Client Portal Salon cash 2 · Leo Santos Willowfield · Willowfield',
                'due_on' => '2026-12-26',
                'method_name' => 'card',
                'reference_code' => 'Sao Paulo Reference 2',
                'late_fee' => 3767.00,
                'approved_flag' => false
            ]
        );
        ClientPortalSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Client Portal Salon cash 3 · Maya Oliveira Willowfield · Willowfield'],
            [
                'payer_name' => 'Client Portal Salon cash 3 · Maya Oliveira Willowfield · Willowfield',
                'due_on' => '2026-12-27',
                'method_name' => 'transfer',
                'reference_code' => 'Sao Paulo Reference 3',
                'late_fee' => 3791.00,
                'approved_flag' => true
            ]
        );
        ClientPortalSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Client Portal Salon cash 4 · Owen Santos Willowfield · Willowfield'],
            [
                'payer_name' => 'Client Portal Salon cash 4 · Owen Santos Willowfield · Willowfield',
                'due_on' => '2026-12-01',
                'method_name' => 'credit',
                'reference_code' => 'Sao Paulo Reference 4',
                'late_fee' => 3815.00,
                'approved_flag' => false
            ]
        );
        ClientPortalSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Client Portal Salon crew 1 · Mateo Oliveira Willowfield · Willowfield'],
            [
                'role_title' => 'Client Portal Salon crew 1 · Mateo Oliveira Willowfield · Willowfield',
                'phone_no' => 'Sao Paulo Phone 1',
                'hired_on' => '2026-12-25',
                'active_crew' => true,
                'station_name' => 'Mateo Oliveira Willowfield',
                'overtime_ok' => true
            ]
        );
        ClientPortalSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Client Portal Salon crew 2 · Sofia Santos Willowfield · Willowfield'],
            [
                'role_title' => 'Client Portal Salon crew 2 · Sofia Santos Willowfield · Willowfield',
                'phone_no' => 'Sao Paulo Phone 2',
                'hired_on' => '2026-12-26',
                'active_crew' => false,
                'station_name' => 'Sofia Santos Willowfield',
                'overtime_ok' => false
            ]
        );
        ClientPortalSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Client Portal Salon crew 3 · Camila Oliveira Willowfield · Willowfield'],
            [
                'role_title' => 'Client Portal Salon crew 3 · Camila Oliveira Willowfield · Willowfield',
                'phone_no' => 'Sao Paulo Phone 3',
                'hired_on' => '2026-12-27',
                'active_crew' => true,
                'station_name' => 'Camila Oliveira Willowfield',
                'overtime_ok' => true
            ]
        );
        ClientPortalSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Client Portal Salon crew 4 · Andre Santos Willowfield · Willowfield'],
            [
                'role_title' => 'Client Portal Salon crew 4 · Andre Santos Willowfield · Willowfield',
                'phone_no' => 'Sao Paulo Phone 4',
                'hired_on' => '2026-12-01',
                'active_crew' => false,
                'station_name' => 'Andre Santos Willowfield',
                'overtime_ok' => false
            ]
        );
        ClientPortalSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Client Portal Salon supply 1 · Lucia Oliveira Willowfield · Willowfield'],
            [
                'item_name' => 'Client Portal Salon supply 1 · Lucia Oliveira Willowfield · Willowfield',
                'last_cost' => 3765.00,
                'next_delivery' => '2026-12-25',
                'min_order' => 71,
                'contract_until' => '2026-12-25',
                'quality_ok' => true
            ]
        );
        ClientPortalSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Client Portal Salon supply 2 · Diego Santos Willowfield · Willowfield'],
            [
                'item_name' => 'Client Portal Salon supply 2 · Diego Santos Willowfield · Willowfield',
                'last_cost' => 3789.00,
                'next_delivery' => '2026-12-26',
                'min_order' => 76,
                'contract_until' => '2026-12-26',
                'quality_ok' => false
            ]
        );
        ClientPortalSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Client Portal Salon supply 3 · Valentina Oliveira Willowfield · Willowfield'],
            [
                'item_name' => 'Client Portal Salon supply 3 · Valentina Oliveira Willowfield · Willowfield',
                'last_cost' => 3813.00,
                'next_delivery' => '2026-12-27',
                'min_order' => 81,
                'contract_until' => '2026-12-27',
                'quality_ok' => true
            ]
        );
        ClientPortalSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Client Portal Salon supply 4 · Noah Santos Willowfield · Willowfield'],
            [
                'item_name' => 'Client Portal Salon supply 4 · Noah Santos Willowfield · Willowfield',
                'last_cost' => 3837.00,
                'next_delivery' => '2026-12-01',
                'min_order' => 86,
                'contract_until' => '2026-12-01',
                'quality_ok' => false
            ]
        );
        ClientPortalSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Client Portal Salon diary 1 · Isabella Oliveira Willowfield · Willowfield'],
            [
                'location_name' => 'Client Portal Salon diary 1 · Isabella Oliveira Willowfield · Willowfield',
                'witness_name' => 'Isabella Oliveira Willowfield',
                'attachment_ref' => 'Sao Paulo File reference 1',
                'cost_impact' => 3776.00,
                'next_step' => 'Sao Paulo Next step 1',
                'happened_on' => '2026-12-25'
            ]
        );
        ClientPortalSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Client Portal Salon diary 2 · Leo Santos Willowfield · Willowfield'],
            [
                'location_name' => 'Client Portal Salon diary 2 · Leo Santos Willowfield · Willowfield',
                'witness_name' => 'Leo Santos Willowfield',
                'attachment_ref' => 'Sao Paulo File reference 2',
                'cost_impact' => 3800.00,
                'next_step' => 'Sao Paulo Next step 2',
                'happened_on' => '2026-12-26'
            ]
        );
        ClientPortalSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Client Portal Salon diary 3 · Maya Oliveira Willowfield · Willowfield'],
            [
                'location_name' => 'Client Portal Salon diary 3 · Maya Oliveira Willowfield · Willowfield',
                'witness_name' => 'Maya Oliveira Willowfield',
                'attachment_ref' => 'Sao Paulo File reference 3',
                'cost_impact' => 3824.00,
                'next_step' => 'Sao Paulo Next step 3',
                'happened_on' => '2026-12-27'
            ]
        );
        ClientPortalSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Client Portal Salon diary 4 · Owen Santos Willowfield · Willowfield'],
            [
                'location_name' => 'Client Portal Salon diary 4 · Owen Santos Willowfield · Willowfield',
                'witness_name' => 'Owen Santos Willowfield',
                'attachment_ref' => 'Sao Paulo File reference 4',
                'cost_impact' => 3848.00,
                'next_step' => 'Sao Paulo Next step 4',
                'happened_on' => '2026-12-01'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-salon-open'],
            [
                'title' => 'How Willowfield opens Client Portal Salon',
                'excerpt' => 'Willowfield keeps Client Portal Salon on one screen so a salon and wellness team in Sao Paulo can see jobs, stock, and cash together.',
                'body' => 'Willowfield in Sao Paulo runs Client Portal Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-salon-monday'],
            [
                'title' => 'Client Portal Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Client Portal Salon, then Money · Willowfield, then Diary · Willowfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
