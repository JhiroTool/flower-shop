<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index(): View
    {
        $stats = $this->analyticsService->getDashboardStats();
        $revenueChart = $this->analyticsService->getRevenueChart(30);
        $ordersByStatus = $this->analyticsService->getOrdersByStatus();
        $topProducts = $this->analyticsService->getTopProducts(5);
        $monthlyComparison = $this->analyticsService->getMonthlyComparison(6);

        return view('admin.dashboard', compact(
            'stats',
            'revenueChart',
            'ordersByStatus',
            'topProducts',
            'monthlyComparison'
        ));
    }

    public function apiStats(): JsonResponse
    {
        $stats = $this->analyticsService->getDashboardStats();
        $revenueChart = $this->analyticsService->getRevenueChart(30);
        $ordersByStatus = $this->analyticsService->getOrdersByStatus();

        return $this->respondWithSuccess('Dashboard stats retrieved', [
            'stats' => $stats,
            'revenue_chart' => $revenueChart,
            'orders_by_status' => $ordersByStatus,
        ]);
    }
}
