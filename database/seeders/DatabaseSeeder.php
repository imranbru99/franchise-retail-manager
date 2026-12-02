<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FranchiseRetailManagerRecord;
use App\Models\FranchiseRetailManagerParty;
use App\Models\FranchiseRetailManagerCash;
use App\Models\FranchiseRetailManagerCrew;
use App\Models\FranchiseRetailManagerSupply;
use App\Models\FranchiseRetailManagerDiary;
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
                'name' => 'Lanternlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000038',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@franchise-retail-manager.test'],
            [
                'name' => 'Hana Kim Lanternlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000000381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@franchise-retail-manager.test'],
            [
                'name' => 'Kenji Park Lanternlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000000382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternlane',
            'legal_name' => 'Lanternlane Franchise Retail Manager',
            'tagline' => 'Franchise Retail Manager in Taipei',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '138 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000038',
            'company_email' => 'hello@franchise-retail-manager.test',
            'whatsapp' => '88600000038',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'LANT-0038',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FranchiseRetailManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Franchise Retail Manager record 1 · Hana Kim · Lanternlane'],
            [
                'counter_name' => 'Franchise Retail Manager record 1 · Hana Kim · Lanternlane',
                'sku_code' => 'Taipei SKU 1',
                'aisle_code' => 'Taipei Aisle 1',
                'sold_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'handler_name' => 'Hana Kim'
            ]
        );
        FranchiseRetailManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Franchise Retail Manager record 2 · Kenji Park · Lanternlane'],
            [
                'counter_name' => 'Franchise Retail Manager record 2 · Kenji Park · Lanternlane',
                'sku_code' => 'Taipei SKU 2',
                'aisle_code' => 'Taipei Aisle 2',
                'sold_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'handler_name' => 'Kenji Park'
            ]
        );
        FranchiseRetailManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Franchise Retail Manager record 3 · Mei Kim · Lanternlane'],
            [
                'counter_name' => 'Franchise Retail Manager record 3 · Mei Kim · Lanternlane',
                'sku_code' => 'Taipei SKU 3',
                'aisle_code' => 'Taipei Aisle 3',
                'sold_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'handler_name' => 'Mei Kim'
            ]
        );
        FranchiseRetailManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Franchise Retail Manager record 4 · Sora Park · Lanternlane'],
            [
                'counter_name' => 'Franchise Retail Manager record 4 · Sora Park · Lanternlane',
                'sku_code' => 'Taipei SKU 4',
                'aisle_code' => 'Taipei Aisle 4',
                'sold_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'handler_name' => 'Sora Park'
            ]
        );
        FranchiseRetailManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Franchise Retail Manager party 1 · Minh Kim · Lanternlane'],
            [
                'shopper_name' => 'Franchise Retail Manager party 1 · Minh Kim · Lanternlane',
                'loyalty_code' => 'Taipei Loyalty code 1',
                'visit_count' => 40,
                'preferred_aisle' => 'Taipei Preferred aisle 1',
                'account_note' => 'Franchise Retail Manager party 1 · Minh Kim · Lanternlane is a retail row for Lanternlane in Taipei, Taiwan. The amount on this row is 773.00 TWD. It belongs on the Accounts · Franchise Retail Manager book and is not reused by another application.',
                'handler_name' => 'Minh Kim'
            ]
        );
        FranchiseRetailManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Franchise Retail Manager party 2 · Aya Park · Lanternlane'],
            [
                'shopper_name' => 'Franchise Retail Manager party 2 · Aya Park · Lanternlane',
                'loyalty_code' => 'Taipei Loyalty code 2',
                'visit_count' => 45,
                'preferred_aisle' => 'Taipei Preferred aisle 2',
                'account_note' => 'Franchise Retail Manager party 2 · Aya Park · Lanternlane is a retail row for Lanternlane in Taipei, Taiwan. The amount on this row is 797.00 TWD. It belongs on the Accounts · Franchise Retail Manager book and is not reused by another application.',
                'handler_name' => 'Aya Park'
            ]
        );
        FranchiseRetailManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Franchise Retail Manager party 3 · Wei Kim · Lanternlane'],
            [
                'shopper_name' => 'Franchise Retail Manager party 3 · Wei Kim · Lanternlane',
                'loyalty_code' => 'Taipei Loyalty code 3',
                'visit_count' => 50,
                'preferred_aisle' => 'Taipei Preferred aisle 3',
                'account_note' => 'Franchise Retail Manager party 3 · Wei Kim · Lanternlane is a retail row for Lanternlane in Taipei, Taiwan. The amount on this row is 821.00 TWD. It belongs on the Accounts · Franchise Retail Manager book and is not reused by another application.',
                'handler_name' => 'Wei Kim'
            ]
        );
        FranchiseRetailManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Franchise Retail Manager party 4 · Haruto Park · Lanternlane'],
            [
                'shopper_name' => 'Franchise Retail Manager party 4 · Haruto Park · Lanternlane',
                'loyalty_code' => 'Taipei Loyalty code 4',
                'visit_count' => 55,
                'preferred_aisle' => 'Taipei Preferred aisle 4',
                'account_note' => 'Franchise Retail Manager party 4 · Haruto Park · Lanternlane is a retail row for Lanternlane in Taipei, Taiwan. The amount on this row is 845.00 TWD. It belongs on the Accounts · Franchise Retail Manager book and is not reused by another application.',
                'handler_name' => 'Haruto Park'
            ]
        );
        FranchiseRetailManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Retail Manager cash 1 · Linh Kim · Lanternlane'],
            [
                'money_title' => 'Franchise Retail Manager cash 1 · Linh Kim · Lanternlane',
                'payer_name' => 'Linh Kim',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'currency_code' => 'Taipei Currency 1',
                'approved_flag' => true
            ]
        );
        FranchiseRetailManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Retail Manager cash 2 · Jiwoo Park · Lanternlane'],
            [
                'money_title' => 'Franchise Retail Manager cash 2 · Jiwoo Park · Lanternlane',
                'payer_name' => 'Jiwoo Park',
                'method_name' => 'card',
                'money_state' => 'sent',
                'currency_code' => 'Taipei Currency 2',
                'approved_flag' => false
            ]
        );
        FranchiseRetailManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Retail Manager cash 3 · An Kim · Lanternlane'],
            [
                'money_title' => 'Franchise Retail Manager cash 3 · An Kim · Lanternlane',
                'payer_name' => 'An Kim',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'currency_code' => 'Taipei Currency 3',
                'approved_flag' => true
            ]
        );
        FranchiseRetailManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Retail Manager cash 4 · Riku Park · Lanternlane'],
            [
                'money_title' => 'Franchise Retail Manager cash 4 · Riku Park · Lanternlane',
                'payer_name' => 'Riku Park',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'currency_code' => 'Taipei Currency 4',
                'approved_flag' => false
            ]
        );
        FranchiseRetailManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Retail Manager crew 1 · Hana Kim Lanternlane · Lanternlane'],
            [
                'crew_name' => 'Franchise Retail Manager crew 1 · Hana Kim Lanternlane · Lanternlane',
                'shift_name' => 'open',
                'hourly_rate' => 795.00,
                'phone_no' => 'Taipei Phone 1',
                'active_crew' => true,
                'review_on' => '2026-12-12'
            ]
        );
        FranchiseRetailManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Retail Manager crew 2 · Kenji Park Lanternlane · Lanternlane'],
            [
                'crew_name' => 'Franchise Retail Manager crew 2 · Kenji Park Lanternlane · Lanternlane',
                'shift_name' => 'mid',
                'hourly_rate' => 819.00,
                'phone_no' => 'Taipei Phone 2',
                'active_crew' => false,
                'review_on' => '2026-12-13'
            ]
        );
        FranchiseRetailManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Retail Manager crew 3 · Mei Kim Lanternlane · Lanternlane'],
            [
                'crew_name' => 'Franchise Retail Manager crew 3 · Mei Kim Lanternlane · Lanternlane',
                'shift_name' => 'close',
                'hourly_rate' => 843.00,
                'phone_no' => 'Taipei Phone 3',
                'active_crew' => true,
                'review_on' => '2026-12-14'
            ]
        );
        FranchiseRetailManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Retail Manager crew 4 · Sora Park Lanternlane · Lanternlane'],
            [
                'crew_name' => 'Franchise Retail Manager crew 4 · Sora Park Lanternlane · Lanternlane',
                'shift_name' => 'night',
                'hourly_rate' => 867.00,
                'phone_no' => 'Taipei Phone 4',
                'active_crew' => false,
                'review_on' => '2026-12-15'
            ]
        );
        FranchiseRetailManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Retail Manager supply 1 · Minh Kim Lanternlane · Lanternlane'],
            [
                'supplier_name' => 'Franchise Retail Manager supply 1 · Minh Kim Lanternlane · Lanternlane',
                'sku_code' => 'Taipei Supplier SKU 1',
                'pack_qty' => 40,
                'preferred' => true,
                'contract_until' => '2026-12-12',
                'tax_number' => 'Taipei Tax number 1'
            ]
        );
        FranchiseRetailManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Retail Manager supply 2 · Aya Park Lanternlane · Lanternlane'],
            [
                'supplier_name' => 'Franchise Retail Manager supply 2 · Aya Park Lanternlane · Lanternlane',
                'sku_code' => 'Taipei Supplier SKU 2',
                'pack_qty' => 45,
                'preferred' => false,
                'contract_until' => '2026-12-13',
                'tax_number' => 'Taipei Tax number 2'
            ]
        );
        FranchiseRetailManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Retail Manager supply 3 · Wei Kim Lanternlane · Lanternlane'],
            [
                'supplier_name' => 'Franchise Retail Manager supply 3 · Wei Kim Lanternlane · Lanternlane',
                'sku_code' => 'Taipei Supplier SKU 3',
                'pack_qty' => 50,
                'preferred' => true,
                'contract_until' => '2026-12-14',
                'tax_number' => 'Taipei Tax number 3'
            ]
        );
        FranchiseRetailManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Retail Manager supply 4 · Haruto Park Lanternlane · Lanternlane'],
            [
                'supplier_name' => 'Franchise Retail Manager supply 4 · Haruto Park Lanternlane · Lanternlane',
                'sku_code' => 'Taipei Supplier SKU 4',
                'pack_qty' => 55,
                'preferred' => false,
                'contract_until' => '2026-12-15',
                'tax_number' => 'Taipei Tax number 4'
            ]
        );
        FranchiseRetailManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Retail Manager diary 1 · Linh Kim Lanternlane · Lanternlane'],
            [
                'entry_title' => 'Franchise Retail Manager diary 1 · Linh Kim Lanternlane · Lanternlane',
                'happened_at' => '2026-12-12 08:15:00',
                'location_name' => 'Linh Kim Lanternlane',
                'closed_flag' => true,
                'witness_name' => 'Linh Kim Lanternlane',
                'public_flag' => true
            ]
        );
        FranchiseRetailManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Retail Manager diary 2 · Jiwoo Park Lanternlane · Lanternlane'],
            [
                'entry_title' => 'Franchise Retail Manager diary 2 · Jiwoo Park Lanternlane · Lanternlane',
                'happened_at' => '2026-12-13 09:15:00',
                'location_name' => 'Jiwoo Park Lanternlane',
                'closed_flag' => false,
                'witness_name' => 'Jiwoo Park Lanternlane',
                'public_flag' => false
            ]
        );
        FranchiseRetailManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Retail Manager diary 3 · An Kim Lanternlane · Lanternlane'],
            [
                'entry_title' => 'Franchise Retail Manager diary 3 · An Kim Lanternlane · Lanternlane',
                'happened_at' => '2026-12-14 10:15:00',
                'location_name' => 'An Kim Lanternlane',
                'closed_flag' => true,
                'witness_name' => 'An Kim Lanternlane',
                'public_flag' => true
            ]
        );
        FranchiseRetailManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Retail Manager diary 4 · Riku Park Lanternlane · Lanternlane'],
            [
                'entry_title' => 'Franchise Retail Manager diary 4 · Riku Park Lanternlane · Lanternlane',
                'happened_at' => '2026-12-15 11:15:00',
                'location_name' => 'Riku Park Lanternlane',
                'closed_flag' => false,
                'witness_name' => 'Riku Park Lanternlane',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'franchise-retail-manager-open'],
            [
                'title' => 'How Lanternlane opens Franchise Retail Manager',
                'excerpt' => 'Taipei is where Lanternlane put Franchise Retail Manager. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Lanternlane in Taipei runs Franchise Retail Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'franchise-retail-manager-monday'],
            [
                'title' => 'Franchise Retail Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Franchise Retail Manager, then Money · Lanternlane, then Diary · Lanternlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
