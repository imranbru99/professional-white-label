<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalWhiteLabelRecord;
use App\Models\ProfessionalWhiteLabelParty;
use App\Models\ProfessionalWhiteLabelCash;
use App\Models\ProfessionalWhiteLabelCrew;
use App\Models\ProfessionalWhiteLabelSupply;
use App\Models\ProfessionalWhiteLabelDiary;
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
                'name' => 'Keelgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000637',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-white-label.test'],
            [
                'name' => 'Hana Tran Keelgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000006371',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-white-label.test'],
            [
                'name' => 'Kenji Nguyen Keelgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000006372',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelgate',
            'legal_name' => 'Keelgate Professional White Label',
            'tagline' => 'Professional White Label in Singapore',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '737 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000637',
            'company_email' => 'hello@professional-white-label.test',
            'whatsapp' => '6500000637',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'KEEL-0637',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalWhiteLabelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional White Label record 1 · Hana Tran Keelgate · Keelgate'],
            [
                'matter_code' => 'Professional White Label record 1 · Hana Tran Keelgate · Keelgate',
                'opened_on' => '2026-12-17',
                'hours_logged' => 2543.00,
                'fee_amount' => 2543.00,
                'tax_amount' => 2543.00,
                'renewal_on' => '2026-12-17'
            ]
        );
        ProfessionalWhiteLabelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional White Label record 2 · Kenji Nguyen Keelgate · Keelgate'],
            [
                'matter_code' => 'Professional White Label record 2 · Kenji Nguyen Keelgate · Keelgate',
                'opened_on' => '2026-12-18',
                'hours_logged' => 2567.00,
                'fee_amount' => 2567.00,
                'tax_amount' => 2567.00,
                'renewal_on' => '2026-12-18'
            ]
        );
        ProfessionalWhiteLabelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional White Label record 3 · Mei Tran Keelgate · Keelgate'],
            [
                'matter_code' => 'Professional White Label record 3 · Mei Tran Keelgate · Keelgate',
                'opened_on' => '2026-12-19',
                'hours_logged' => 2591.00,
                'fee_amount' => 2591.00,
                'tax_amount' => 2591.00,
                'renewal_on' => '2026-12-19'
            ]
        );
        ProfessionalWhiteLabelRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional White Label record 4 · Sora Nguyen Keelgate · Keelgate'],
            [
                'matter_code' => 'Professional White Label record 4 · Sora Nguyen Keelgate · Keelgate',
                'opened_on' => '2026-12-20',
                'hours_logged' => 2615.00,
                'fee_amount' => 2615.00,
                'tax_amount' => 2615.00,
                'renewal_on' => '2026-12-20'
            ]
        );
        ProfessionalWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Professional White Label party 1 · Minh Tran Keelgate · Keelgate'],
            [
                'account_name' => 'Professional White Label party 1 · Minh Tran Keelgate · Keelgate',
                'contact_name' => 'Minh Tran Keelgate',
                'reference_code' => 'Singapore Reference 1',
                'handler_name' => 'Minh Tran Keelgate',
                'approved_flag' => true,
                'sequence_no' => 9
            ]
        );
        ProfessionalWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Professional White Label party 2 · Aya Nguyen Keelgate · Keelgate'],
            [
                'account_name' => 'Professional White Label party 2 · Aya Nguyen Keelgate · Keelgate',
                'contact_name' => 'Aya Nguyen Keelgate',
                'reference_code' => 'Singapore Reference 2',
                'handler_name' => 'Aya Nguyen Keelgate',
                'approved_flag' => false,
                'sequence_no' => 14
            ]
        );
        ProfessionalWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Professional White Label party 3 · Wei Tran Keelgate · Keelgate'],
            [
                'account_name' => 'Professional White Label party 3 · Wei Tran Keelgate · Keelgate',
                'contact_name' => 'Wei Tran Keelgate',
                'reference_code' => 'Singapore Reference 3',
                'handler_name' => 'Wei Tran Keelgate',
                'approved_flag' => true,
                'sequence_no' => 19
            ]
        );
        ProfessionalWhiteLabelParty::query()->updateOrCreate(
            ['account_name' => 'Professional White Label party 4 · Haruto Nguyen Keelgate · Keelgate'],
            [
                'account_name' => 'Professional White Label party 4 · Haruto Nguyen Keelgate · Keelgate',
                'contact_name' => 'Haruto Nguyen Keelgate',
                'reference_code' => 'Singapore Reference 4',
                'handler_name' => 'Haruto Nguyen Keelgate',
                'approved_flag' => false,
                'sequence_no' => 24
            ]
        );
        ProfessionalWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Professional White Label cash 1 · Linh Tran Keelgate · Keelgate'],
            [
                'payer_name' => 'Professional White Label cash 1 · Linh Tran Keelgate · Keelgate',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'tax_amount' => 2565.00,
                'paid_amount' => 2565.00,
                'money_note' => 'Professional White Label cash 1 · Linh Tran Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2565.00 SGD. It belongs on the Money · Keelgate book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Professional White Label cash 2 · Jiwoo Nguyen Keelgate · Keelgate'],
            [
                'payer_name' => 'Professional White Label cash 2 · Jiwoo Nguyen Keelgate · Keelgate',
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'tax_amount' => 2589.00,
                'paid_amount' => 2589.00,
                'money_note' => 'Professional White Label cash 2 · Jiwoo Nguyen Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2589.00 SGD. It belongs on the Money · Keelgate book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Professional White Label cash 3 · An Tran Keelgate · Keelgate'],
            [
                'payer_name' => 'Professional White Label cash 3 · An Tran Keelgate · Keelgate',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'tax_amount' => 2613.00,
                'paid_amount' => 2613.00,
                'money_note' => 'Professional White Label cash 3 · An Tran Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2613.00 SGD. It belongs on the Money · Keelgate book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCash::query()->updateOrCreate(
            ['payer_name' => 'Professional White Label cash 4 · Riku Nguyen Keelgate · Keelgate'],
            [
                'payer_name' => 'Professional White Label cash 4 · Riku Nguyen Keelgate · Keelgate',
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'tax_amount' => 2637.00,
                'paid_amount' => 2637.00,
                'money_note' => 'Professional White Label cash 4 · Riku Nguyen Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2637.00 SGD. It belongs on the Money · Keelgate book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional White Label crew 1 · Hana Tran Keelgate · Keelgate'],
            [
                'role_title' => 'Professional White Label crew 1 · Hana Tran Keelgate · Keelgate',
                'shift_name' => 'open',
                'hourly_rate' => 2576.00,
                'skill_name' => 'Hana Tran Keelgate',
                'badge_code' => 'Singapore Badge 1',
                'crew_note' => 'Professional White Label crew 1 · Hana Tran Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2576.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional White Label crew 2 · Kenji Nguyen Keelgate · Keelgate'],
            [
                'role_title' => 'Professional White Label crew 2 · Kenji Nguyen Keelgate · Keelgate',
                'shift_name' => 'mid',
                'hourly_rate' => 2600.00,
                'skill_name' => 'Kenji Nguyen Keelgate',
                'badge_code' => 'Singapore Badge 2',
                'crew_note' => 'Professional White Label crew 2 · Kenji Nguyen Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2600.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional White Label crew 3 · Mei Tran Keelgate · Keelgate'],
            [
                'role_title' => 'Professional White Label crew 3 · Mei Tran Keelgate · Keelgate',
                'shift_name' => 'close',
                'hourly_rate' => 2624.00,
                'skill_name' => 'Mei Tran Keelgate',
                'badge_code' => 'Singapore Badge 3',
                'crew_note' => 'Professional White Label crew 3 · Mei Tran Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2624.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelCrew::query()->updateOrCreate(
            ['role_title' => 'Professional White Label crew 4 · Sora Nguyen Keelgate · Keelgate'],
            [
                'role_title' => 'Professional White Label crew 4 · Sora Nguyen Keelgate · Keelgate',
                'shift_name' => 'night',
                'hourly_rate' => 2648.00,
                'skill_name' => 'Sora Nguyen Keelgate',
                'badge_code' => 'Singapore Badge 4',
                'crew_note' => 'Professional White Label crew 4 · Sora Nguyen Keelgate · Keelgate is a professional services row for Keelgate in Singapore, Singapore. The amount on this row is 2648.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.'
            ]
        );
        ProfessionalWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional White Label supply 1 · Minh Tran Keelgate · Keelgate'],
            [
                'item_name' => 'Professional White Label supply 1 · Minh Tran Keelgate · Keelgate',
                'sku_code' => 'Singapore Supplier SKU 1',
                'last_cost' => 2587.00,
                'preferred' => true,
                'warehouse_name' => 'Minh Tran Keelgate',
                'currency_code' => 'Singapore Currency 1'
            ]
        );
        ProfessionalWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional White Label supply 2 · Aya Nguyen Keelgate · Keelgate'],
            [
                'item_name' => 'Professional White Label supply 2 · Aya Nguyen Keelgate · Keelgate',
                'sku_code' => 'Singapore Supplier SKU 2',
                'last_cost' => 2611.00,
                'preferred' => false,
                'warehouse_name' => 'Aya Nguyen Keelgate',
                'currency_code' => 'Singapore Currency 2'
            ]
        );
        ProfessionalWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional White Label supply 3 · Wei Tran Keelgate · Keelgate'],
            [
                'item_name' => 'Professional White Label supply 3 · Wei Tran Keelgate · Keelgate',
                'sku_code' => 'Singapore Supplier SKU 3',
                'last_cost' => 2635.00,
                'preferred' => true,
                'warehouse_name' => 'Wei Tran Keelgate',
                'currency_code' => 'Singapore Currency 3'
            ]
        );
        ProfessionalWhiteLabelSupply::query()->updateOrCreate(
            ['item_name' => 'Professional White Label supply 4 · Haruto Nguyen Keelgate · Keelgate'],
            [
                'item_name' => 'Professional White Label supply 4 · Haruto Nguyen Keelgate · Keelgate',
                'sku_code' => 'Singapore Supplier SKU 4',
                'last_cost' => 2659.00,
                'preferred' => false,
                'warehouse_name' => 'Haruto Nguyen Keelgate',
                'currency_code' => 'Singapore Currency 4'
            ]
        );
        ProfessionalWhiteLabelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Professional White Label diary 1 · Linh Tran Keelgate · Keelgate'],
            [
                'attachment_ref' => 'Professional White Label diary 1 · Linh Tran Keelgate · Keelgate',
                'cost_impact' => 2598.00,
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 08:15:00',
                'follow_up_on' => '2026-12-17',
                'severity' => 'info'
            ]
        );
        ProfessionalWhiteLabelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Professional White Label diary 2 · Jiwoo Nguyen Keelgate · Keelgate'],
            [
                'attachment_ref' => 'Professional White Label diary 2 · Jiwoo Nguyen Keelgate · Keelgate',
                'cost_impact' => 2622.00,
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 09:15:00',
                'follow_up_on' => '2026-12-18',
                'severity' => 'watch'
            ]
        );
        ProfessionalWhiteLabelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Professional White Label diary 3 · An Tran Keelgate · Keelgate'],
            [
                'attachment_ref' => 'Professional White Label diary 3 · An Tran Keelgate · Keelgate',
                'cost_impact' => 2646.00,
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 10:15:00',
                'follow_up_on' => '2026-12-19',
                'severity' => 'act'
            ]
        );
        ProfessionalWhiteLabelDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Professional White Label diary 4 · Riku Nguyen Keelgate · Keelgate'],
            [
                'attachment_ref' => 'Professional White Label diary 4 · Riku Nguyen Keelgate · Keelgate',
                'cost_impact' => 2670.00,
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 11:15:00',
                'follow_up_on' => '2026-12-20',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-white-label-open'],
            [
                'title' => 'How Keelgate opens Professional White Label',
                'excerpt' => 'Open Keelgate when the office in Singapore needs Professional White Label handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Keelgate in Singapore runs Professional White Label from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-white-label-monday'],
            [
                'title' => 'Professional White Label Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional White Label, then Money · Keelgate, then Diary · Keelgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
