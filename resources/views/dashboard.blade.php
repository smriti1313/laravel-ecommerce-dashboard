<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .kpi-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .kpi-card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        .kpi-card .value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .filters {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .filters form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .filters label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
        }
        .filters input,
        .filters select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .filters button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .filters button:hover {
            background: #0056b3;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .chart-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .chart-card h3 {
            margin-bottom: 15px;
            font-size: 18px;
        }
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cfe2ff; color: #084298; }
        .status-completed { background: #d1e7dd; color: #0f5132; }
        .status-cancelled { background: #f8d7da; color: #842029; }
        .status-refunded { background: #e2e3e5; color: #41464b; }
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .pagination a {
            padding: 8px 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .pagination a:hover {
            background: #0056b3;
        }
        .pagination .disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>E-commerce Orders & Returns Dashboard</h1>
        </div>

        <!-- KPI Cards -->
        <div class="kpi-grid">
            <div class="kpi-card">
                <h3>Total Revenue</h3>
                <div class="value">${{ number_format($kpis['total_revenue'], 2) }}</div>
            </div>
            <div class="kpi-card">
                <h3>Total Orders</h3>
                <div class="value">{{ number_format($kpis['total_orders']) }}</div>
            </div>
            <div class="kpi-card">
                <h3>Avg Order Value</h3>
                <div class="value">${{ number_format($kpis['avg_order_value'], 2) }}</div>
            </div>
            <div class="kpi-card">
                <h3>Top Branch</h3>
                <div class="value">{{ $kpis['top_branch']?->name ?? 'N/A' }}</div>
            </div>
            <div class="kpi-card">
                <h3>Completion Rate</h3>
                <div class="value">{{ number_format($kpis['completion_rate'], 1) }}%</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET" action="{{ route('dashboard') }}">
                <div>
                    <label>Date From</label>
                    <input type="date" name="date_from" value="{{ $request->date_from }}">
                </div>
                <div>
                    <label>Date To</label>
                    <input type="date" name="date_to" value="{{ $request->date_to }}">
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $request->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $request->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $request->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="refunded" {{ $request->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div>
                    <label>Branch</label>
                    <select name="branch_id">
                        <option value="">All</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ $request->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Min Amount</label>
                    <input type="number" name="min_amount" step="0.01" value="{{ $request->min_amount }}" placeholder="0.00">
                </div>
                <div>
                    <label>Max Amount</label>
                    <input type="number" name="max_amount" step="0.01" value="{{ $request->max_amount }}" placeholder="0.00">
                </div>
                <div>
                    <label>Category</label>
                    <select name="category">
                        <option value="">All</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ $request->category == $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Search</label>
                    <input type="text" name="search" value="{{ $request->search }}" placeholder="Order #, Customer name/email">
                </div>
                <div>
                    <label>Sort By</label>
                    <select name="sort_by">
                        <option value="ordered_at" {{ $request->sort_by == 'ordered_at' ? 'selected' : '' }}>Date</option>
                        <option value="total" {{ $request->sort_by == 'total' ? 'selected' : '' }}>Amount</option>
                        <option value="order_number" {{ $request->sort_by == 'order_number' ? 'selected' : '' }}>Order Number</option>
                    </select>
                </div>
                <div>
                    <label>Direction</label>
                    <select name="direction">
                        <option value="desc" {{ $request->direction == 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ $request->direction == 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>
                <div>
                    <label>&nbsp;</label>
                    <button type="submit">Apply Filters</button>
                </div>
            </form>
        </div>

        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <h3>Revenue Over Time</h3>
                <canvas id="revenueChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Orders by Status</h3>
                <canvas id="statusChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Revenue by Category</h3>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="table-container">
            <h2>Orders ({{ $orders->total() }} total)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->customer->full_name }}<br><small>{{ $order->customer->email }}</small></td>
                            <td>{{ $order->branch->name }}</td>
                            <td><span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td>{{ $order->ordered_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">No orders found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($orders->hasPages())
                <div class="pagination">
                    @if(!$orders->onFirstPage())
                        <a href="{{ $orders->appends(request()->query())->previousPageUrl() }}">Previous</a>
                    @endif
                    
                    @foreach($orders->getUrlRange(1, min(10, $orders->lastPage())) as $page => $url)
                        @if($page == $orders->currentPage())
                            <span style="padding: 8px 12px; background: #0056b3; color: white; border-radius: 4px;">{{ $page }}</span>
                        @else
                            <a href="{{ $orders->appends(request()->query())->url($page) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    
                    @if($orders->hasMorePages())
                        <a href="{{ $orders->appends(request()->query())->nextPageUrl() }}">Next</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script>
        // Revenue Over Time Chart
        @if($chartData['time_series']->count() > 0)
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['time_series']->pluck('date')) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($chartData['time_series']->pluck('revenue')) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        @else
        document.getElementById('revenueChart').parentElement.innerHTML = '<p>No data available</p>';
        @endif

        // Status Breakdown Chart
        @if($chartData['status_breakdown']->count() > 0)
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartData['status_breakdown']->pluck('status')) !!},
                datasets: [{
                    data: {!! json_encode($chartData['status_breakdown']->pluck('count')) !!},
                    backgroundColor: [
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(153, 102, 255, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });
        @else
        document.getElementById('statusChart').parentElement.innerHTML = '<p>No data available</p>';
        @endif

        // Category Breakdown Chart
        @if($chartData['category_breakdown']->count() > 0)
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartData['category_breakdown']->pluck('category')) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($chartData['category_breakdown']->pluck('revenue')) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.8)'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        @else
        document.getElementById('categoryChart').parentElement.innerHTML = '<p>No data available</p>';
        @endif
    </script>
</body>
</html>

