<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SupabaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SensorDataController extends Controller
{
    protected SupabaseService $supabaseService;

    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Get the latest sensor reading (Suhu, Kelembapan, Status, Time).
     * Endpoint: GET /api/latest
     */
    public function latest(): JsonResponse
    {
        $latest = $this->supabaseService->getLatestSensorData();

        return response()->json([
            'success' => true,
            'timestamp' => now()->toIso8601String(),
            'data' => $latest,
        ]);
    }

    /**
     * Get history sensor readings (default last 50 items) for Chart.js.
     * Endpoint: GET /api/history
     */
    public function history(Request $request): JsonResponse
    {
        $limit = (int) $request->input('limit', 50);
        $limit = min(100, max(10, $limit));

        $history = $this->supabaseService->getSensorHistory($limit);

        return response()->json([
            'success' => true,
            'count' => count($history),
            'data' => $history,
        ]);
    }

    /**
     * Fetch paginated/filtered data for live table reload.
     * Endpoint: GET /api/table
     */
    public function table(Request $request): JsonResponse
    {
        $page = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 10);
        $search = $request->input('search');
        $status = $request->input('status');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        $result = $this->supabaseService->getPaginatedHistory(
            page: $page,
            perPage: $perPage,
            search: $search,
            status: $status,
            sortBy: $sortBy,
            sortOrder: $sortOrder
        );

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }

    /**
     * Simulate sending new sensor data from ESP32.
     * Endpoint: POST /api/simulate
     */
    public function simulate(Request $request): JsonResponse
    {
        $request->validate([
            'device_id' => 'nullable|string|max:50',
            'temperature' => 'nullable|numeric|between:10,50',
            'humidity' => 'nullable|numeric|between:10,100',
            'status' => 'nullable|string|max:30',
        ]);

        $deviceId = $request->input('device_id', 'ESP32-JAMUR-01');
        $temperature = (float) $request->input('temperature', rand(230, 310) / 10);
        $humidity = (float) $request->input('humidity', rand(700, 920) / 10);
        $status = $request->input('status');

        $result = $this->supabaseService->insertSensorData($deviceId, $temperature, $humidity, $status);

        return response()->json($result, $result['success'] ? 201 : 400);
    }
}
