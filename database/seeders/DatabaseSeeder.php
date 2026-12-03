<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomInventoryRecord;
use App\Models\RoomInventoryParty;
use App\Models\RoomInventoryCash;
use App\Models\RoomInventoryCrew;
use App\Models\RoomInventorySupply;
use App\Models\RoomInventoryDiary;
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
                'name' => 'Harbormill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000552',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@room-inventory.test'],
            [
                'name' => 'Elena Novak Harbormill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000005521',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@room-inventory.test'],
            [
                'name' => 'Jonas Vogel Harbormill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000005522',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harbormill',
            'legal_name' => 'Harbormill Room Inventory',
            'tagline' => 'Room Inventory in Auckland',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '652 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000552',
            'company_email' => 'hello@room-inventory.test',
            'whatsapp' => '6400000552',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'HARB-0552',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RoomInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Room Inventory record 1 · Elena Novak Harbormill · Harbormill'],
            [
                'sku_code' => 'Room Inventory record 1 · Elena Novak Harbormill · Harbormill',
                'bin_code' => 'Auckland Bin 1',
                'on_hand' => 14,
                'priority_band' => 'low',
                'money_amount' => 928.00,
                'renewal_on' => '2026-12-13'
            ]
        );
        RoomInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Room Inventory record 2 · Jonas Vogel Harbormill · Harbormill'],
            [
                'sku_code' => 'Room Inventory record 2 · Jonas Vogel Harbormill · Harbormill',
                'bin_code' => 'Auckland Bin 2',
                'on_hand' => 19,
                'priority_band' => 'normal',
                'money_amount' => 952.00,
                'renewal_on' => '2026-12-14'
            ]
        );
        RoomInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Room Inventory record 3 · Ines Novak Harbormill · Harbormill'],
            [
                'sku_code' => 'Room Inventory record 3 · Ines Novak Harbormill · Harbormill',
                'bin_code' => 'Auckland Bin 3',
                'on_hand' => 24,
                'priority_band' => 'high',
                'money_amount' => 976.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        RoomInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Room Inventory record 4 · Hugo Vogel Harbormill · Harbormill'],
            [
                'sku_code' => 'Room Inventory record 4 · Hugo Vogel Harbormill · Harbormill',
                'bin_code' => 'Auckland Bin 4',
                'on_hand' => 29,
                'priority_band' => 'urgent',
                'money_amount' => 1000.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        RoomInventoryParty::query()->updateOrCreate(
            ['guest_name' => 'Room Inventory party 1 · Greta Novak Harbormill · Harbormill'],
            [
                'guest_name' => 'Room Inventory party 1 · Greta Novak Harbormill · Harbormill',
                'folio_no' => 'Auckland Folio 1',
                'nights' => 14,
                'owner_name' => 'Greta Novak Harbormill',
                'channel_name' => 'Greta Novak Harbormill',
                'handler_name' => 'Greta Novak Harbormill'
            ]
        );
        RoomInventoryParty::query()->updateOrCreate(
            ['guest_name' => 'Room Inventory party 2 · Luca Vogel Harbormill · Harbormill'],
            [
                'guest_name' => 'Room Inventory party 2 · Luca Vogel Harbormill · Harbormill',
                'folio_no' => 'Auckland Folio 2',
                'nights' => 19,
                'owner_name' => 'Luca Vogel Harbormill',
                'channel_name' => 'Luca Vogel Harbormill',
                'handler_name' => 'Luca Vogel Harbormill'
            ]
        );
        RoomInventoryParty::query()->updateOrCreate(
            ['guest_name' => 'Room Inventory party 3 · Freya Novak Harbormill · Harbormill'],
            [
                'guest_name' => 'Room Inventory party 3 · Freya Novak Harbormill · Harbormill',
                'folio_no' => 'Auckland Folio 3',
                'nights' => 24,
                'owner_name' => 'Freya Novak Harbormill',
                'channel_name' => 'Freya Novak Harbormill',
                'handler_name' => 'Freya Novak Harbormill'
            ]
        );
        RoomInventoryParty::query()->updateOrCreate(
            ['guest_name' => 'Room Inventory party 4 · Mateo Vogel Harbormill · Harbormill'],
            [
                'guest_name' => 'Room Inventory party 4 · Mateo Vogel Harbormill · Harbormill',
                'folio_no' => 'Auckland Folio 4',
                'nights' => 29,
                'owner_name' => 'Mateo Vogel Harbormill',
                'channel_name' => 'Mateo Vogel Harbormill',
                'handler_name' => 'Mateo Vogel Harbormill'
            ]
        );
        RoomInventoryCash::query()->updateOrCreate(
            ['money_title' => 'Room Inventory cash 1 · Clara Novak Harbormill · Harbormill'],
            [
                'money_title' => 'Room Inventory cash 1 · Clara Novak Harbormill · Harbormill',
                'issued_on' => '2026-12-13',
                'method_name' => 'cash',
                'reference_code' => 'Auckland Reference 1',
                'currency_code' => 'Auckland Currency 1',
                'approved_flag' => true
            ]
        );
        RoomInventoryCash::query()->updateOrCreate(
            ['money_title' => 'Room Inventory cash 2 · Soren Vogel Harbormill · Harbormill'],
            [
                'money_title' => 'Room Inventory cash 2 · Soren Vogel Harbormill · Harbormill',
                'issued_on' => '2026-12-14',
                'method_name' => 'card',
                'reference_code' => 'Auckland Reference 2',
                'currency_code' => 'Auckland Currency 2',
                'approved_flag' => false
            ]
        );
        RoomInventoryCash::query()->updateOrCreate(
            ['money_title' => 'Room Inventory cash 3 · Petra Novak Harbormill · Harbormill'],
            [
                'money_title' => 'Room Inventory cash 3 · Petra Novak Harbormill · Harbormill',
                'issued_on' => '2026-12-15',
                'method_name' => 'transfer',
                'reference_code' => 'Auckland Reference 3',
                'currency_code' => 'Auckland Currency 3',
                'approved_flag' => true
            ]
        );
        RoomInventoryCash::query()->updateOrCreate(
            ['money_title' => 'Room Inventory cash 4 · Nolan Vogel Harbormill · Harbormill'],
            [
                'money_title' => 'Room Inventory cash 4 · Nolan Vogel Harbormill · Harbormill',
                'issued_on' => '2026-12-16',
                'method_name' => 'credit',
                'reference_code' => 'Auckland Reference 4',
                'currency_code' => 'Auckland Currency 4',
                'approved_flag' => false
            ]
        );
        RoomInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Room Inventory crew 1 · Elena Novak Harbormill · Harbormill'],
            [
                'crew_name' => 'Room Inventory crew 1 · Elena Novak Harbormill · Harbormill',
                'hourly_rate' => 961.00,
                'phone_no' => 'Auckland Phone 1',
                'hired_on' => '2026-12-13',
                'overtime_ok' => true,
                'crew_note' => 'Room Inventory crew 1 · Elena Novak Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 961.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        RoomInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Room Inventory crew 2 · Jonas Vogel Harbormill · Harbormill'],
            [
                'crew_name' => 'Room Inventory crew 2 · Jonas Vogel Harbormill · Harbormill',
                'hourly_rate' => 985.00,
                'phone_no' => 'Auckland Phone 2',
                'hired_on' => '2026-12-14',
                'overtime_ok' => false,
                'crew_note' => 'Room Inventory crew 2 · Jonas Vogel Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 985.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        RoomInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Room Inventory crew 3 · Ines Novak Harbormill · Harbormill'],
            [
                'crew_name' => 'Room Inventory crew 3 · Ines Novak Harbormill · Harbormill',
                'hourly_rate' => 1009.00,
                'phone_no' => 'Auckland Phone 3',
                'hired_on' => '2026-12-15',
                'overtime_ok' => true,
                'crew_note' => 'Room Inventory crew 3 · Ines Novak Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 1009.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        RoomInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Room Inventory crew 4 · Hugo Vogel Harbormill · Harbormill'],
            [
                'crew_name' => 'Room Inventory crew 4 · Hugo Vogel Harbormill · Harbormill',
                'hourly_rate' => 1033.00,
                'phone_no' => 'Auckland Phone 4',
                'hired_on' => '2026-12-16',
                'overtime_ok' => false,
                'crew_note' => 'Room Inventory crew 4 · Hugo Vogel Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 1033.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        RoomInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Room Inventory supply 1 · Greta Novak Harbormill · Harbormill'],
            [
                'supplier_name' => 'Room Inventory supply 1 · Greta Novak Harbormill · Harbormill',
                'pack_qty' => 14,
                'lead_days' => 14,
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'contract_until' => '2026-12-13'
            ]
        );
        RoomInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Room Inventory supply 2 · Luca Vogel Harbormill · Harbormill'],
            [
                'supplier_name' => 'Room Inventory supply 2 · Luca Vogel Harbormill · Harbormill',
                'pack_qty' => 19,
                'lead_days' => 19,
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'contract_until' => '2026-12-14'
            ]
        );
        RoomInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Room Inventory supply 3 · Freya Novak Harbormill · Harbormill'],
            [
                'supplier_name' => 'Room Inventory supply 3 · Freya Novak Harbormill · Harbormill',
                'pack_qty' => 24,
                'lead_days' => 24,
                'next_delivery' => '2026-12-15',
                'preferred' => true,
                'contract_until' => '2026-12-15'
            ]
        );
        RoomInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Room Inventory supply 4 · Mateo Vogel Harbormill · Harbormill'],
            [
                'supplier_name' => 'Room Inventory supply 4 · Mateo Vogel Harbormill · Harbormill',
                'pack_qty' => 29,
                'lead_days' => 29,
                'next_delivery' => '2026-12-16',
                'preferred' => false,
                'contract_until' => '2026-12-16'
            ]
        );
        RoomInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Room Inventory diary 1 · Clara Novak Harbormill · Harbormill'],
            [
                'entry_title' => 'Room Inventory diary 1 · Clara Novak Harbormill · Harbormill',
                'owner_name' => 'Clara Novak Harbormill',
                'closed_flag' => true,
                'entry_body' => 'Room Inventory diary 1 · Clara Novak Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 983.00 NZD. It belongs on the Diary · Harbormill book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 1',
                'minutes_spent' => 14
            ]
        );
        RoomInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Room Inventory diary 2 · Soren Vogel Harbormill · Harbormill'],
            [
                'entry_title' => 'Room Inventory diary 2 · Soren Vogel Harbormill · Harbormill',
                'owner_name' => 'Soren Vogel Harbormill',
                'closed_flag' => false,
                'entry_body' => 'Room Inventory diary 2 · Soren Vogel Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 1007.00 NZD. It belongs on the Diary · Harbormill book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 2',
                'minutes_spent' => 19
            ]
        );
        RoomInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Room Inventory diary 3 · Petra Novak Harbormill · Harbormill'],
            [
                'entry_title' => 'Room Inventory diary 3 · Petra Novak Harbormill · Harbormill',
                'owner_name' => 'Petra Novak Harbormill',
                'closed_flag' => true,
                'entry_body' => 'Room Inventory diary 3 · Petra Novak Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 1031.00 NZD. It belongs on the Diary · Harbormill book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 3',
                'minutes_spent' => 24
            ]
        );
        RoomInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Room Inventory diary 4 · Nolan Vogel Harbormill · Harbormill'],
            [
                'entry_title' => 'Room Inventory diary 4 · Nolan Vogel Harbormill · Harbormill',
                'owner_name' => 'Nolan Vogel Harbormill',
                'closed_flag' => false,
                'entry_body' => 'Room Inventory diary 4 · Nolan Vogel Harbormill · Harbormill is a hospitality row for Harbormill in Auckland, New Zealand. The amount on this row is 1055.00 NZD. It belongs on the Diary · Harbormill book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 4',
                'minutes_spent' => 29
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'room-inventory-open'],
            [
                'title' => 'How Harbormill opens Room Inventory',
                'excerpt' => 'For hospitality in Auckland, Harbormill uses Room Inventory instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Harbormill in Auckland runs Room Inventory from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'room-inventory-monday'],
            [
                'title' => 'Room Inventory Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Room Inventory, then Money · Harbormill, then Diary · Harbormill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
