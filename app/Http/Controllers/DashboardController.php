<?php

namespace App\Http\Controllers;

use App\Models\FinancialReport;

class DashboardController extends Controller
{
    public function index()
    {
        $report = FinancialReport::latest()->first();

        return view('dashboard.index', compact('report'));
    }
}