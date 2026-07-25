<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getDashboardStats(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $currentYear = Carbon::now()->startOfYear();

        $totalRevenue = Order::whereIn('status', ['delivered', 'shipped', 'processing'])->sum('total');
        $monthRevenue = Order::whereIn('status', ['delivered', 'shipped', 'processing'])
            ->where('created_at', '>=', $currentMonth)
            ->sum('total');
        $lastMonthRevenue = Order::whereIn('status', ['delivered', 'shipped', 'processing'])
            ->whereBetween('created_at', [$lastMonth, $currentMonth])
            ->sum('total');
        $revenueGrowth = $lastMonthRevenue > 0 ? round((($monthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;

        $totalOrders = Order::count();
        $monthOrders = Order::where('created_at', '>=', $currentMonth)->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '>', 0)
            ->whereColumn('stock', '<=', 'stock_alert_threshold')
            ->count();
        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        $totalCustomers = User::where('role', 'customer')->count();
        $newCustomers = User::where('role', 'customer')
            ->where('created_at', '>=', $currentMonth)
            ->count();

        $avgOrderValue = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

        return [
            'total_revenue' => $totalRevenue,
            'month_revenue' => $monthRevenue,
            'revenue_growth' => $revenueGrowth,
            'total_orders' => $totalOrders,
            'month_orders' => $monthOrders,
            'pending_orders' => $pendingOrders,
            'total_products' => $totalProducts,
            'low_stock_products' => $lowStockProducts,
            'out_of_stock_products' => $outOfStockProducts,
            'total_customers' => $totalCustomers,
            'new_customers' => $newCustomers,
            'avg_order_value' => $avgOrderValue,
        ];
    }

    public function getRevenueChart(int $days = 30): array
    {
        $startDate = Carbon::now()->subDays($days);

        $revenue = Order::whereIn('status', ['delivered', 'shipped', 'processing'])
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = collect();
        for ($i = $days; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates->push([
                'date' => $date,
                'revenue' => 0,
                'orders' => 0,
            ]);
        }

        $revenueByDate = $revenue->keyBy('date');

        return $dates->map(function ($item) use ($revenueByDate) {
            if ($revenueByDate->has($item['date'])) {
                $item['revenue'] = (float) $revenueByDate[$item['date']]->revenue;
                $item['orders'] = (int) $revenueByDate[$item['date']]->orders;
            }
            return $item;
        })->toArray();
    }

    public function getTopProducts(int $limit = 10): array
    {
        return Product::select('products.*')
            ->selectRaw('COUNT(order_items.id) as total_sold')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['delivered', 'shipped', 'processing'])
            ->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public function getOrdersByStatus(): array
    {
        return Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    public function getRevenueByCategory(): array
    {
        return Category::select('categories.name')
            ->selectRaw('COALESCE(SUM(order_items.subtotal), 0) as revenue')
            ->selectRaw('COALESCE(COUNT(order_items.id), 0) as items_sold')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['delivered', 'shipped', 'processing'])
            ->orWhereNull('orders.id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->get()
            ->toArray();
    }

    public function getMonthlyComparison(int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) Order::whereIn('status', ['delivered', 'shipped', 'processing'])
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('total'),
                'orders' => Order::whereBetween('created_at', [$monthStart, $monthEnd])->count(),
                'customers' => User::where('role', 'customer')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count(),
            ];
        }

        return $data;
    }
}
