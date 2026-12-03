<?php

namespace Database\Seeders;

use App\Models\ComplianceRule;
use App\Models\FirmSetting;
use App\Models\GstReturnType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionSeeder extends Seeder
{
    /**
     * Seed essential lookup data and the initial Super Admin for a single-firm production deployment.
     */
    public function run(): void
    {
        $firmSettings = [
            'firm_name' => config('brand.name', 'WebRajya').' Accounting & Advisory',
            'firm_tagline' => 'Accounting, Tax & Assurance Advisors',
            'firm_email' => env('MAIL_FROM_ADDRESS', 'office@example.com'),
            'firm_phone' => '',
            'firm_address' => '',
            'firm_pan' => '',
            'firm_gstin' => '',
            'invoice_prefix' => 'INV',
            'default_cgst_rate' => '9',
            'default_sgst_rate' => '9',
            'default_igst_rate' => '18',
        ];

        foreach ($firmSettings as $key => $value) {
            if (FirmSetting::getValue($key) === null) {
                FirmSetting::setValue($key, $value, 'firm');
            }
        }

        $returnTypes = [
            ['code' => 'GSTR-1', 'name' => 'Outward Supplies Return', 'frequency' => 'monthly', 'default_due_day' => 11, 'default_due_month_offset' => 1, 'description' => 'Monthly B2B/B2C sales summary'],
            ['code' => 'GSTR-3B', 'name' => 'Monthly Summary Return', 'frequency' => 'monthly', 'default_due_day' => 20, 'default_due_month_offset' => 1, 'description' => 'Tax liability & ITC summary'],
            ['code' => 'GSTR-9', 'name' => 'Annual GST Return', 'frequency' => 'annual', 'default_due_day' => 31, 'default_due_month_offset' => 9, 'description' => 'Annual consolidated GST return'],
            ['code' => 'CMP-08', 'name' => 'Composition Quarterly Statement', 'frequency' => 'quarterly', 'default_due_day' => 18, 'default_due_month_offset' => 1, 'description' => 'Quarterly tax payment for composition dealers'],
        ];

        foreach ($returnTypes as $type) {
            GstReturnType::firstOrCreate(['code' => $type['code']], $type);
        }

        $rules = [
            ['name' => 'GSTR-1 Monthly Filing', 'compliance_type' => 'gst', 'frequency' => 'monthly', 'due_day' => 11, 'month_offset' => 1, 'reminder_days_before' => 4, 'description' => 'Configurable monthly outward supplies return'],
            ['name' => 'GSTR-3B Monthly Tax Payment & Return', 'compliance_type' => 'gst', 'frequency' => 'monthly', 'due_day' => 20, 'month_offset' => 1, 'reminder_days_before' => 5, 'description' => 'Configurable monthly summary return'],
            ['name' => 'Monthly TDS Challan Deposit', 'compliance_type' => 'tds', 'frequency' => 'monthly', 'due_day' => 7, 'month_offset' => 1, 'reminder_days_before' => 3, 'description' => 'Deposit deducted TDS via Challan 281'],
            ['name' => 'Quarterly Advance Tax Installment', 'compliance_type' => 'advance_tax', 'frequency' => 'quarterly', 'due_day' => 15, 'due_month' => 12, 'month_offset' => 0, 'reminder_days_before' => 7, 'description' => '75% cumulative advance tax'],
            ['name' => 'ROC Annual Filing (AOC-4 / MGT-7)', 'compliance_type' => 'roc', 'frequency' => 'annual', 'due_day' => 30, 'due_month' => 11, 'month_offset' => 0, 'reminder_days_before' => 15, 'description' => 'MCA annual financial & return filing'],
        ];

        foreach ($rules as $rule) {
            ComplianceRule::firstOrCreate(['name' => $rule['name']], $rule);
        }

        if (User::where('role', User::ROLE_SUPER_ADMIN)->doesntExist()) {
            $adminEmail = env('ADMIN_EMAIL', 'admin@firm.in');
            $adminPassword = env('ADMIN_PASSWORD');

            if (! $adminPassword) {
                $this->command?->warn('ADMIN_PASSWORD not set in .env; skipping default Super Admin creation.');
                return;
            }

            User::create([
                'name' => env('ADMIN_NAME', 'Managing Partner'),
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_SUPER_ADMIN,
                'employee_code' => 'EMP-001',
                'designation' => 'Managing Partner',
                'department' => 'Practice Leadership',
                'avatar_color' => '#1e3a5f',
                'is_active' => true,
            ]);
        }
    }
}
