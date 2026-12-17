<?php

namespace App\Http\Controllers;

use App\Services\ReportService;

class ReportController extends Controller
{
    public function index(ReportService $service)
    {
        $report = $service->forRole(auth()->user()->role);

        return view('reports.index', compact('report'));
    }

    public function userSummary(ReportService $service)
    {
        $report = $service->forRole('user');

        return view('reports.index', compact('report'));
    }
}
