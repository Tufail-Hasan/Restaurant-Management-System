<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\RestaurantTable;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $tables = RestaurantTable::where('status','available')->get();
        $products = Product::all();

        return view('orders.create',compact('customers','tables','products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $order = Order::create([
            'customer_id'=>$request->customer_id,
            'restaurant_table_id'=>$request->restaurant_table_id,
            'total_amount'=>0
        ]);

        $total = 0;

        foreach($request->product_id as $key=>$product_id){

            $product = Product::find($product_id);
            $quantity = $request->quantity[$key];
            $subtotal = $product->price * $quantity;

            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$product_id,
                'quantity'=>$quantity,
                'price'=>$product->price,
                'subtotal'=>$subtotal
            ]);

            $total += $subtotal;
        }

        $order->update(['total_amount'=>$total]);

        return redirect()->route('orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(OrderItem $orderItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrderItem $orderItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrderItem $orderItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderItem $orderItem)
    {
        //
    }
}
