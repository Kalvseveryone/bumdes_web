<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    protected SupabaseService $supabaseService;

    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Display full sensor history log page with search, status filter & pagination.
     */
    public function index(Request $request)
    {
        $page = (int) $request->input('page', 1);
        $perPage = (int) $request->input('per_page', 15);
        $search = $request->input('search');
        $status = $request->input('status');
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');

        $paginatedResult = $this->supabaseService->getPaginatedHistory(
            page: $page,
            perPage: $perPage,
            search: $search,
            status: $status,
            sortBy: $sortBy,
            sortOrder: $sortOrder
        );

        $isConfigured = $this->supabaseService->isConfigured();
        $dataSource   = $this->supabaseService->getDataSource();

        return view('history', compact('paginatedResult', 'search', 'status', 'sortBy', 'sortOrder', 'isConfigured', 'dataSource'));
    }
}
