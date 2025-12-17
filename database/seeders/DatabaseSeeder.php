<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\OrderReturn;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $this->command->info('Creating branches...');
        $branches = Branch::factory(10)->create();
        $this->command->info("Created {$branches->count()} branches");

        $this->command->info('Creating customers...');
        $customers = Customer::factory(5000)->create();
        $this->command->info("Created {$customers->count()} customers");

        $this->command->info('Creating products...');
        $products = Product::factory(500)->create();
        $this->command->info("Created {$products->count()} products");

        $this->command->info('Creating orders...');
        $orders = collect();
        $chunkSize = 1000;
        $totalOrders = 5000; // Reduced from 30,000 for better performance
        
        for ($i = 0; $i < ($totalOrders / $chunkSize); $i++) {
            $chunk = Order::factory($chunkSize)->create([
                'customer_id' => fn() => $customers->random()->id,
                'branch_id' => fn() => $branches->random()->id,
            ]);
            $orders = $orders->merge($chunk);
            $this->command->info("Created " . ($i + 1) * $chunkSize . " orders...");
            
            // Clear memory periodically
            if (($i + 1) % 5 == 0) {
                gc_collect_cycles();
            }
        }

        $this->command->info('Creating order items...');
        $totalItems = 0;
        $processedOrders = 0;
        
        // Process orders in smaller chunks to avoid memory issues
        foreach ($orders->chunk(100) as $orderChunk) {
            $items = [];
            $orderUpdates = [];
            
            foreach ($orderChunk as $order) {
                $itemCount = rand(1, 5);
                $orderSubtotal = 0;
                
                for ($j = 0; $j < $itemCount; $j++) {
                    $product = $products->random();
                    $quantity = rand(1, 5);
                    $unitPrice = $product->price;
                    $total = $quantity * $unitPrice;
                    $orderSubtotal += $total;
                    
                    $items[] = [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total' => $total,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                
                // Store order update data
                $orderUpdates[$order->id] = [
                    'subtotal' => $orderSubtotal,
                    'tax' => $orderSubtotal * 0.08,
                    'shipping' => rand(0, 50),
                    'discount' => rand(0, 1) ? rand(0, $orderSubtotal * 0.2) : 0,
                ];
            }
            
            // Insert items in batches
            if (count($items) > 0) {
                foreach (array_chunk($items, 500) as $itemBatch) {
                    OrderItem::insert($itemBatch);
                }
                $totalItems += count($items);
            }
            
            // Update orders in batches
            foreach ($orderUpdates as $orderId => $update) {
                DB::table('orders')
                    ->where('id', $orderId)
                    ->update([
                        'subtotal' => $update['subtotal'],
                        'tax' => $update['tax'],
                        'shipping' => $update['shipping'],
                        'discount' => $update['discount'],
                        'total' => $update['subtotal'] + $update['tax'] + $update['shipping'] - $update['discount'],
                    ]);
            }
            
            $processedOrders += $orderChunk->count();
            $this->command->info("Processed {$processedOrders} orders, created {$totalItems} order items...");
            
            // Clear memory
            unset($items, $orderUpdates);
        }

        $this->command->info('Creating payments...');
        $totalPayments = 0;
        foreach ($orders->chunk(500) as $orderChunk) {
            $orderIds = $orderChunk->pluck('id')->toArray();
            $orderTotals = DB::table('orders')
                ->whereIn('id', $orderIds)
                ->pluck('total', 'id')
                ->toArray();
            
            $payments = [];
            foreach ($orderChunk as $order) {
                $payments[] = [
                    'order_id' => $order->id,
                    'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                    'method' => ['credit_card', 'debit_card', 'paypal', 'cash', 'bank_transfer'][rand(0, 4)],
                    'status' => ['pending', 'completed', 'failed', 'refunded'][rand(0, 3)],
                    'amount' => $orderTotals[$order->id] ?? $order->total,
                    'paid_at' => in_array($order->status, ['completed', 'refunded']) ? $order->ordered_at : null,
                    'notes' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Payment::insert($payments);
            $totalPayments += count($payments);
            $this->command->info("Created {$totalPayments} payments...");
            unset($payments, $orderIds, $orderTotals);
        }
        $this->command->info("Created {$totalPayments} payments total");

        $this->command->info('Creating returns...');
        $completedOrders = DB::table('orders')
            ->where('status', 'completed')
            ->inRandomOrder()
            ->limit(2000)
            ->get(['id', 'customer_id', 'total']);
        
        $returnCount = $completedOrders->count();
        if ($returnCount > 0) {
            $returns = [];
            foreach ($completedOrders as $order) {
                $returns[] = [
                    'return_number' => 'RET-' . strtoupper(uniqid()),
                    'order_id' => $order->id,
                    'customer_id' => $order->customer_id,
                    'status' => ['pending', 'approved', 'rejected', 'completed'][rand(0, 3)],
                    'reason' => ['defective', 'wrong_item', 'not_as_described', 'changed_mind', 'other'][rand(0, 4)],
                    'refund_amount' => $order->total * rand(10, 100) / 100,
                    'returned_at' => now()->subDays(rand(1, 365)),
                    'processed_at' => null,
                    'notes' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            foreach (array_chunk($returns, 500) as $returnBatch) {
                OrderReturn::insert($returnBatch);
            }
            $this->command->info("Created " . count($returns) . " returns");
        } else {
            $this->command->info("No completed orders to create returns from");
        }

        $this->command->info('Seeding completed!');
        $this->command->info("Summary:");
        $this->command->info("- Branches: {$branches->count()}");
        $this->command->info("- Customers: {$customers->count()}");
        $this->command->info("- Products: {$products->count()}");
        $this->command->info("- Orders: {$orders->count()}");
        $this->command->info("- Order Items: {$totalItems}");
        $this->command->info("- Payments: {$totalPayments}");
        $this->command->info("- Returns: " . ($returnCount > 0 ? $returnCount : 0));
    }
}
