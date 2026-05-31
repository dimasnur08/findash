<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinancialReport;

class FinancialReportSeeder extends Seeder
{
    public function run(): void
    {
        FinancialReport::create([
            'company_name' => 'PT Maju Bersama',
            'year' => 2024,
            'total_assets' => 25400000,
            'total_liabilities' => 10200000,
            'total_equity' => 15200000,
            'revenue' => 30000000,
            'net_profit' => 3200000,
        ]);
    }
}