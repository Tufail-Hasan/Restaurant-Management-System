<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index()
    {
        // Eager load customer, table and items with product
        //$orders = Order::with(['customer', 'restaurantTable', 'items.product'])
           // ->latest()
            //->paginate(10);
        $orders = Order::latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('status', 1)->get();
        $customers = Customer::all();
        $tables = RestaurantTable::all();

        return view('orders.create', compact('products', 'customers', 'tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'restaurant_table_id' => 'nullable|exists:restaurant_tables,id',
            'product_id.*' => 'required|exists:products,id',
            'price.*' => 'required|numeric',
            'quantity.*' => 'required|integer|min:1',
            'total_amount' => 'required|numeric',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'restaurant_table_id' => $request->restaurant_table_id,
                'total_amount' => $request->total_amount,
                'status' => 'pending',
            ]);

            // Log::info($order);

            foreach ($request->product_id as $key => $productId) {
                $qty = $request->quantity[$key];
                $price = $request->price[$key];
                $subtotal = $qty * $price;

                $orderId = $order->id;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

            }

            DB::commit();

            return redirect()->route('orders.index')->with('success', 'Order Created Successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
