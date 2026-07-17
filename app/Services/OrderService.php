<?php

namespace App\Services;

use App\Exceptions\InsufficientInventoryException;
use App\Exceptions\ProductInactiveException;
use App\Exceptions\ProductNotFoundException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {

            $order = Order::create([
                'status' => 'PENDING',
                'total_amount' => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {

                /**
                 * IMPORTANT
                 * Prevent race condition.
                 */
                $product = Product::query()
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (!$product) {
                    throw new ProductNotFoundException();
                }

                if (!$product->is_active) {
                    throw new ProductInactiveException();
                }

                if ($product->inventory < $item['quantity']) {
                    throw new InsufficientInventoryException(
                        $product->name
                    );
                }

                $subtotal = $product->price * $item['quantity'];

                $product->decrement(
                    'inventory',
                    $item['quantity']
                );

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update([
                'status' => 'SUCCESS',
                'total_amount' => $total,
            ]);

            return $order;
        });
    }
}