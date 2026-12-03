<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportTrainingRecord;
use App\Models\TransportTrainingParty;
use App\Models\TransportTrainingCash;
use App\Models\TransportTrainingCrew;
use App\Models\TransportTrainingSupply;
use App\Models\TransportTrainingDiary;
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
                'name' => 'Vividline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000498',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-training.test'],
            [
                'name' => 'Hana Kim Vividline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000004981',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-training.test'],
            [
                'name' => 'Kenji Park Vividline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000004982',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividline',
            'legal_name' => 'Vividline Transport Training',
            'tagline' => 'Transport Training in Taipei',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '598 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000498',
            'company_email' => 'hello@transport-training.test',
            'whatsapp' => '88600000498',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'VIVI-0498',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportTrainingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Training record 1 · Hana Kim Vividline · Vividline'],
            [
                'unit_code' => 'Transport Training record 1 · Hana Kim Vividline · Vividline',
                'plate_no' => 'Taipei Plate 1',
                'delivered' => true,
                'priority_band' => 'low',
                'money_amount' => 4702.00,
                'approved_flag' => true
            ]
        );
        TransportTrainingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Training record 2 · Kenji Park Vividline · Vividline'],
            [
                'unit_code' => 'Transport Training record 2 · Kenji Park Vividline · Vividline',
                'plate_no' => 'Taipei Plate 2',
                'delivered' => false,
                'priority_band' => 'normal',
                'money_amount' => 4726.00,
                'approved_flag' => false
            ]
        );
        TransportTrainingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Training record 3 · Mei Kim Vividline · Vividline'],
            [
                'unit_code' => 'Transport Training record 3 · Mei Kim Vividline · Vividline',
                'plate_no' => 'Taipei Plate 3',
                'delivered' => true,
                'priority_band' => 'high',
                'money_amount' => 4750.00,
                'approved_flag' => true
            ]
        );
        TransportTrainingRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Training record 4 · Sora Park Vividline · Vividline'],
            [
                'unit_code' => 'Transport Training record 4 · Sora Park Vividline · Vividline',
                'plate_no' => 'Taipei Plate 4',
                'delivered' => false,
                'priority_band' => 'urgent',
                'money_amount' => 4774.00,
                'approved_flag' => false
            ]
        );
        TransportTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Training party 1 · Minh Kim Vividline · Vividline'],
            [
                'account_name' => 'Transport Training party 1 · Minh Kim Vividline · Vividline',
                'contact_name' => 'Minh Kim Vividline',
                'credit_ok' => true,
                'channel_name' => 'Minh Kim Vividline',
                'balance_due' => 4713.00,
                'approved_flag' => true
            ]
        );
        TransportTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Training party 2 · Aya Park Vividline · Vividline'],
            [
                'account_name' => 'Transport Training party 2 · Aya Park Vividline · Vividline',
                'contact_name' => 'Aya Park Vividline',
                'credit_ok' => false,
                'channel_name' => 'Aya Park Vividline',
                'balance_due' => 4737.00,
                'approved_flag' => false
            ]
        );
        TransportTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Training party 3 · Wei Kim Vividline · Vividline'],
            [
                'account_name' => 'Transport Training party 3 · Wei Kim Vividline · Vividline',
                'contact_name' => 'Wei Kim Vividline',
                'credit_ok' => true,
                'channel_name' => 'Wei Kim Vividline',
                'balance_due' => 4761.00,
                'approved_flag' => true
            ]
        );
        TransportTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Transport Training party 4 · Haruto Park Vividline · Vividline'],
            [
                'account_name' => 'Transport Training party 4 · Haruto Park Vividline · Vividline',
                'contact_name' => 'Haruto Park Vividline',
                'credit_ok' => false,
                'channel_name' => 'Haruto Park Vividline',
                'balance_due' => 4785.00,
                'approved_flag' => false
            ]
        );
        TransportTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Training cash 1 · Linh Kim Vividline · Vividline'],
            [
                'money_title' => 'Transport Training cash 1 · Linh Kim Vividline · Vividline',
                'payer_name' => 'Linh Kim Vividline',
                'tax_amount' => 4724.00,
                'paid_amount' => 4724.00,
                'currency_code' => 'Taipei Currency 1',
                'money_note' => 'Transport Training cash 1 · Linh Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4724.00 TWD. It belongs on the Money · Vividline book and is not reused by another application.'
            ]
        );
        TransportTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Training cash 2 · Jiwoo Park Vividline · Vividline'],
            [
                'money_title' => 'Transport Training cash 2 · Jiwoo Park Vividline · Vividline',
                'payer_name' => 'Jiwoo Park Vividline',
                'tax_amount' => 4748.00,
                'paid_amount' => 4748.00,
                'currency_code' => 'Taipei Currency 2',
                'money_note' => 'Transport Training cash 2 · Jiwoo Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4748.00 TWD. It belongs on the Money · Vividline book and is not reused by another application.'
            ]
        );
        TransportTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Training cash 3 · An Kim Vividline · Vividline'],
            [
                'money_title' => 'Transport Training cash 3 · An Kim Vividline · Vividline',
                'payer_name' => 'An Kim Vividline',
                'tax_amount' => 4772.00,
                'paid_amount' => 4772.00,
                'currency_code' => 'Taipei Currency 3',
                'money_note' => 'Transport Training cash 3 · An Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4772.00 TWD. It belongs on the Money · Vividline book and is not reused by another application.'
            ]
        );
        TransportTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Transport Training cash 4 · Riku Park Vividline · Vividline'],
            [
                'money_title' => 'Transport Training cash 4 · Riku Park Vividline · Vividline',
                'payer_name' => 'Riku Park Vividline',
                'tax_amount' => 4796.00,
                'paid_amount' => 4796.00,
                'currency_code' => 'Taipei Currency 4',
                'money_note' => 'Transport Training cash 4 · Riku Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4796.00 TWD. It belongs on the Money · Vividline book and is not reused by another application.'
            ]
        );
        TransportTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Training crew 1 · Hana Kim Vividline · Vividline'],
            [
                'crew_name' => 'Transport Training crew 1 · Hana Kim Vividline · Vividline',
                'role_title' => 'Taipei Role title 1',
                'hours_week' => 50,
                'station_name' => 'Hana Kim Vividline',
                'badge_code' => 'Taipei Badge 1',
                'crew_note' => 'Transport Training crew 1 · Hana Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4735.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.'
            ]
        );
        TransportTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Training crew 2 · Kenji Park Vividline · Vividline'],
            [
                'crew_name' => 'Transport Training crew 2 · Kenji Park Vividline · Vividline',
                'role_title' => 'Taipei Role title 2',
                'hours_week' => 55,
                'station_name' => 'Kenji Park Vividline',
                'badge_code' => 'Taipei Badge 2',
                'crew_note' => 'Transport Training crew 2 · Kenji Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4759.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.'
            ]
        );
        TransportTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Training crew 3 · Mei Kim Vividline · Vividline'],
            [
                'crew_name' => 'Transport Training crew 3 · Mei Kim Vividline · Vividline',
                'role_title' => 'Taipei Role title 3',
                'hours_week' => 60,
                'station_name' => 'Mei Kim Vividline',
                'badge_code' => 'Taipei Badge 3',
                'crew_note' => 'Transport Training crew 3 · Mei Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4783.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.'
            ]
        );
        TransportTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Training crew 4 · Sora Park Vividline · Vividline'],
            [
                'crew_name' => 'Transport Training crew 4 · Sora Park Vividline · Vividline',
                'role_title' => 'Taipei Role title 4',
                'hours_week' => 65,
                'station_name' => 'Sora Park Vividline',
                'badge_code' => 'Taipei Badge 4',
                'crew_note' => 'Transport Training crew 4 · Sora Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4807.00 TWD. It belongs on the Crew · Taipei book and is not reused by another application.'
            ]
        );
        TransportTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Training supply 1 · Minh Kim Vividline · Vividline'],
            [
                'supplier_name' => 'Transport Training supply 1 · Minh Kim Vividline · Vividline',
                'item_name' => 'Minh Kim Vividline',
                'contact_name' => 'Minh Kim Vividline',
                'supply_note' => 'Transport Training supply 1 · Minh Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4746.00 TWD. It belongs on the Suppliers · Transport Training book and is not reused by another application.',
                'tax_number' => 'Taipei Tax number 1',
                'currency_code' => 'Taipei Currency 1'
            ]
        );
        TransportTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Training supply 2 · Aya Park Vividline · Vividline'],
            [
                'supplier_name' => 'Transport Training supply 2 · Aya Park Vividline · Vividline',
                'item_name' => 'Aya Park Vividline',
                'contact_name' => 'Aya Park Vividline',
                'supply_note' => 'Transport Training supply 2 · Aya Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4770.00 TWD. It belongs on the Suppliers · Transport Training book and is not reused by another application.',
                'tax_number' => 'Taipei Tax number 2',
                'currency_code' => 'Taipei Currency 2'
            ]
        );
        TransportTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Training supply 3 · Wei Kim Vividline · Vividline'],
            [
                'supplier_name' => 'Transport Training supply 3 · Wei Kim Vividline · Vividline',
                'item_name' => 'Wei Kim Vividline',
                'contact_name' => 'Wei Kim Vividline',
                'supply_note' => 'Transport Training supply 3 · Wei Kim Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4794.00 TWD. It belongs on the Suppliers · Transport Training book and is not reused by another application.',
                'tax_number' => 'Taipei Tax number 3',
                'currency_code' => 'Taipei Currency 3'
            ]
        );
        TransportTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Training supply 4 · Haruto Park Vividline · Vividline'],
            [
                'supplier_name' => 'Transport Training supply 4 · Haruto Park Vividline · Vividline',
                'item_name' => 'Haruto Park Vividline',
                'contact_name' => 'Haruto Park Vividline',
                'supply_note' => 'Transport Training supply 4 · Haruto Park Vividline · Vividline is a transport row for Vividline in Taipei, Taiwan. The amount on this row is 4818.00 TWD. It belongs on the Suppliers · Transport Training book and is not reused by another application.',
                'tax_number' => 'Taipei Tax number 4',
                'currency_code' => 'Taipei Currency 4'
            ]
        );
        TransportTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Training diary 1 · Linh Kim Vividline · Vividline'],
            [
                'entry_title' => 'Transport Training diary 1 · Linh Kim Vividline · Vividline',
                'happened_at' => '2026-12-13 08:15:00',
                'owner_name' => 'Linh Kim Vividline',
                'follow_up_on' => '2026-12-13',
                'cost_impact' => 4757.00,
                'next_step' => 'Taipei Next step 1'
            ]
        );
        TransportTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Training diary 2 · Jiwoo Park Vividline · Vividline'],
            [
                'entry_title' => 'Transport Training diary 2 · Jiwoo Park Vividline · Vividline',
                'happened_at' => '2026-12-14 09:15:00',
                'owner_name' => 'Jiwoo Park Vividline',
                'follow_up_on' => '2026-12-14',
                'cost_impact' => 4781.00,
                'next_step' => 'Taipei Next step 2'
            ]
        );
        TransportTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Training diary 3 · An Kim Vividline · Vividline'],
            [
                'entry_title' => 'Transport Training diary 3 · An Kim Vividline · Vividline',
                'happened_at' => '2026-12-15 10:15:00',
                'owner_name' => 'An Kim Vividline',
                'follow_up_on' => '2026-12-15',
                'cost_impact' => 4805.00,
                'next_step' => 'Taipei Next step 3'
            ]
        );
        TransportTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Training diary 4 · Riku Park Vividline · Vividline'],
            [
                'entry_title' => 'Transport Training diary 4 · Riku Park Vividline · Vividline',
                'happened_at' => '2026-12-16 11:15:00',
                'owner_name' => 'Riku Park Vividline',
                'follow_up_on' => '2026-12-16',
                'cost_impact' => 4829.00,
                'next_step' => 'Taipei Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-training-open'],
            [
                'title' => 'How Vividline opens Transport Training',
                'excerpt' => 'In Taipei, Vividline runs Transport Training as the daily book of the fleet, from the first quote to the paid invoice.',
                'body' => 'Vividline in Taipei runs Transport Training from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-training-monday'],
            [
                'title' => 'Transport Training Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Training, then Money · Vividline, then Diary · Vividline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
