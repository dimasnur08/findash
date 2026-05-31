<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialReport extends Model
{
    protected $fillable = [
        'company_name',
        'year',
        'total_assets',
        'total_liabilities',
        'total_equity',
        'revenue',
        'net_profit'
    ];
}