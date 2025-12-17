# E-commerce Orders & Returns Dashboard - Setup Guide

## Overview
This Laravel project demonstrates Faker/Factories/Seeders, query filtering, and dashboard charts. It's an e-commerce system for managing orders and returns with a comprehensive dashboard.

## Quick Start

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Update your `.env` file with your database credentials:
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Or use MySQL/PostgreSQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Run Migrations and Seeders
```bash
php artisan migrate:fresh --seed
```

This will create:
- 10 branches
- 5,000 customers
- 500 products
- 30,000 orders
- ~60,000 order items
- 30,000 payments
- ~5,000 returns

**Note:** Seeding may take a few minutes due to the large dataset.

### 5. Start the Server
```bash
php artisan serve
```

### 6. Access the Dashboard
Open your browser and navigate to:
```
http://localhost:8000/dashboard
```

## Project Structure

### Models
- `User` - Admin users
- `Branch` - Store branches/locations
- `Customer` - Customer information
- `Product` - Product catalog
- `Order` - Customer orders
- `OrderItem` - Items within orders
- `Payment` - Payment transactions
- `OrderReturn` - Return requests

### Key Features

#### 1. Factories & Seeders
- All models have factories with realistic Faker data
- Efficient bulk seeding using chunking to avoid N+1 queries
- Configurable dataset sizes

#### 2. Query Filtering
- Date range filtering (from/to)
- Status filtering (pending, processing, completed, cancelled, refunded)
- Branch filtering
- Amount range filtering (min/max)
- Category filtering
- Keyword search (order number, customer name/email)
- Sorting (by date, amount, order number)

#### 3. Dashboard Features
- **KPI Cards:**
  - Total Revenue
  - Total Orders
  - Average Order Value
  - Top Branch
  - Completion Rate

- **Charts:**
  - Revenue Over Time (line chart)
  - Orders by Status (doughnut chart)
  - Revenue by Category (bar chart)

- **Orders Table:**
  - Paginated results (25 per page)
  - Sortable columns
  - Status badges with color coding

## Example URLs with Filters

### Filter by Date Range
```
/dashboard?date_from=2024-01-01&date_to=2024-12-31
```

### Filter by Status
```
/dashboard?status=completed
```

### Filter by Branch
```
/dashboard?branch_id=1
```

### Filter by Amount Range
```
/dashboard?min_amount=100&max_amount=500
```

### Filter by Category
```
/dashboard?category=Electronics
```

### Search Orders
```
/dashboard?search=ORD-1234
```

### Combined Filters
```
/dashboard?status=completed&branch_id=1&date_from=2024-01-01&min_amount=50
```

### Sorting
```
/dashboard?sort_by=total&direction=desc
```

## Extending the Project

### Adding a New Filter

1. **Update the Form Request** (`app/Http/Requests/DashboardFilterRequest.php`):
```php
'new_filter' => ['nullable', 'string'],
```

2. **Add to Controller** (`app/Http/Controllers/DashboardController.php`):
```php
protected function applyFilters($query, DashboardFilterRequest $request)
{
    // ... existing filters ...
    
    if ($request->filled('new_filter')) {
        $query->where('column', $request->new_filter);
    }
    
    return $query;
}
```

3. **Add to View** (`resources/views/dashboard.blade.php`):
```html
<div>
    <label>New Filter</label>
    <input type="text" name="new_filter" value="{{ $request->new_filter }}">
</div>
```

### Adding a New Chart

1. **Add Chart Data in Controller**:
```php
protected function getChartData(DashboardFilterRequest $request)
{
    // ... existing charts ...
    
    $newChartData = (clone $baseQuery)
        ->select('column', DB::raw('COUNT(*) as count'))
        ->groupBy('column')
        ->get();
    
    return [
        // ... existing data ...
        'new_chart' => $newChartData,
    ];
}
```

2. **Add Chart to View**:
```html
<div class="chart-card">
    <h3>New Chart</h3>
    <canvas id="newChart"></canvas>
</div>

<script>
    const newCtx = document.getElementById('newChart').getContext('2d');
    new Chart(newCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['new_chart']->pluck('column')) !!},
            datasets: [{
                label: 'Count',
                data: {!! json_encode($chartData['new_chart']->pluck('count')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.8)'
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
```

### Adding a New Query Scope

In your model (e.g., `app/Models/Order.php`):
```php
public function scopeByCustomFilter($query, $value)
{
    return $query->where('column', $value);
}
```

Then use it in the controller:
```php
$query->byCustomFilter($request->custom_filter);
```

## Files Created/Modified

### Migrations
- `database/migrations/2025_12_17_033638_create_branches_table.php`
- `database/migrations/2025_12_17_033645_create_customers_table.php`
- `database/migrations/2025_12_17_033647_create_products_table.php`
- `database/migrations/2025_12_17_033648_create_orders_table.php`
- `database/migrations/2025_12_17_033650_create_order_items_table.php`
- `database/migrations/2025_12_17_033652_create_payments_table.php`
- `database/migrations/2025_12_17_033654_create_returns_table.php`

### Models
- `app/Models/Branch.php`
- `app/Models/Customer.php`
- `app/Models/Product.php`
- `app/Models/Order.php`
- `app/Models/OrderItem.php`
- `app/Models/Payment.php`
- `app/Models/OrderReturn.php`

### Factories
- `database/factories/BranchFactory.php`
- `database/factories/CustomerFactory.php`
- `database/factories/ProductFactory.php`
- `database/factories/OrderFactory.php`
- `database/factories/OrderItemFactory.php`
- `database/factories/PaymentFactory.php`
- `database/factories/OrderReturnFactory.php`

### Seeders
- `database/seeders/DatabaseSeeder.php`

### Controllers
- `app/Http/Controllers/DashboardController.php`

### Requests
- `app/Http/Requests/DashboardFilterRequest.php`

### Views
- `resources/views/dashboard.blade.php`

### Routes
- `routes/web.php` (updated)

## Performance Notes

- The seeder uses chunking to efficiently insert large amounts of data
- Query scopes are used for reusable filtering logic
- Eager loading (`with()`) is used to prevent N+1 queries
- Indexes are added to frequently queried columns

## Troubleshooting

### Seeding Takes Too Long
- Reduce the number of records in `DatabaseSeeder.php`
- Use database transactions for faster inserts
- Consider using `DB::unprepared()` for raw SQL inserts

### Charts Not Displaying
- Check browser console for JavaScript errors
- Ensure Chart.js CDN is loading correctly
- Verify chart data is being passed correctly from controller

### Filter Not Working
- Check that the filter is added to `DashboardFilterRequest` rules
- Verify the query scope exists in the model
- Check that the filter is applied in `applyFilters()` method

## License
This project is open-sourced software licensed under the MIT license.

