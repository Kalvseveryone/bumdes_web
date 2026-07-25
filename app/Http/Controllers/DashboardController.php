<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected SupabaseService $supabaseService;

    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Render main IoT Mushroom Monitoring Dashboard.
     */
    public function index()
    {
        $latestData  = $this->supabaseService->getLatestSensorData();
        $historyData = $this->supabaseService->getSensorHistory(50);
        $isConfigured = $this->supabaseService->isConfigured();
        $dataSource   = $this->supabaseService->getDataSource();

        return view('dashboard', compact('latestData', 'historyData', 'isConfigured', 'dataSource'));
    }
}
