<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardFilterRequest;
use App\Models\Order;
use App\Models\Branch;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(DashboardFilterRequest $request)
    {
        $query = Order::with(['customer', 'branch', 'items.product']);

        // Apply filters
        $query = $this->applyFilters($query, $request);

        // Get KPIs
        $kpis = $this->getKPIs($request);

        // Get chart data
        $chartData = $this->getChartData($request);

        // Get paginated orders
        $sortBy = $request->input('sort_by', 'ordered_at');
        $direction = $request->input('direction', 'desc');
        
        // Prefix sort column with table name to avoid ambiguity
        $sortColumn = in_array($sortBy, ['ordered_at', 'total', 'order_number', 'customer_id']) 
            ? 'orders.' . $sortBy 
            : $sortBy;
        
        $orders = $query->orderBy($sortColumn, $direction)
            ->paginate(25)
            ->withQueryString();

        // Get filter options
        $branches = Branch::active()->orderBy('name')->get();
        $categories = Product::distinct()->pluck('category')->sort()->values();

        return view('dashboard', compact('orders', 'kpis', 'chartData', 'branches', 'categories', 'request'));
    }

    protected function applyFilters($query, DashboardFilterRequest $request)
    {
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('orders.ordered_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('orders.ordered_at', '<=', $request->date_to);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('orders.status', $request->status);
        }

        // Branch filter
        if ($request->filled('branch_id')) {
            $query->where('orders.branch_id', $request->branch_id);
        }

        // Amount range filter
        if ($request->filled('min_amount')) {
            $query->where('orders.total', '>=', $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('orders.total', '<=', $request->max_amount);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        return $query;
    }

    protected function getKPIs(DashboardFilterRequest $request)
    {
        $baseQuery = Order::query();
        $baseQuery = $this->applyFilters($baseQuery, $request);

        $totalRevenue = (clone $baseQuery)->sum('orders.total');
        $totalOrders = (clone $baseQuery)->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        
        $topBranch = (clone $baseQuery)
            ->select('branches.name', DB::raw('SUM(orders.total) as revenue'))
            ->join('branches', 'orders.branch_id', '=', 'branches.id')
            ->groupBy('branches.id', 'branches.name')
            ->orderBy('revenue', 'desc')
            ->first();

        $completedOrders = (clone $baseQuery)->where('orders.status', 'completed')->count();
        $completionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;

        return [
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'avg_order_value' => $avgOrderValue,
            'top_branch' => $topBranch,
            'completion_rate' => $completionRate,
        ];
    }

    protected function getChartData(DashboardFilterRequest $request)
    {
        $baseQuery = Order::query();
        $baseQuery = $this->applyFilters($baseQuery, $request);

        // Time series data (revenue per day)
        $timeSeriesQuery = (clone $baseQuery)
            ->select(
                DB::raw('DATE(orders.ordered_at) as date'),
                DB::raw('SUM(orders.total) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc');

        $timeSeriesData = $timeSeriesQuery->get();

        // Status breakdown
        $statusBreakdown = (clone $baseQuery)
            ->select('orders.status', DB::raw('COUNT(*) as count'), DB::raw('SUM(orders.total) as revenue'))
            ->groupBy('orders.status')
            ->get();

        // Category breakdown
        $categoryBreakdown = (clone $baseQuery)
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.category', DB::raw('SUM(order_items.total) as revenue'), DB::raw('COUNT(DISTINCT orders.id) as orders'))
            ->groupBy('products.category')
            ->orderBy('revenue', 'desc')
            ->get();

        return [
            'time_series' => $timeSeriesData,
            'status_breakdown' => $statusBreakdown,
            'category_breakdown' => $categoryBreakdown,
        ];
    }
}
