@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Orders</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">New Order</a>
</div>

<table class="table table-bordered">
<thead>
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Table</th>
    <th>Products</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Payment</th>
</tr>
</thead>

<tbody>
@foreach($orders as $order)
<tr>
    <td>#{{ $order->id }}</td>

    <td>{{ $order->customer ? $order->customer->name : '-' }}</td>

    <td>
        {{ $order->restaurantTable ? 'Table '.$order->restaurantTable->table_number : '-' }}
    </td>

    <td>
        <ul>
        @foreach($order->items as $item)
            <li>
                {{ $item->product->name ?? '-' }} -
                {{ $item->quantity }} × {{ $item->price }}
                = {{ $item->subtotal }}
            </li>
        @endforeach
        </ul>
    </td>

    <td>{{ $order->total_amount }} ৳</td>

    <td>{{ $order->status }}</td>

    <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>

    <td>
        <form action="{{ route('payment.store') }}" method="POST">
        @csrf

        <input type="hidden" name="order_id" value="{{ $order->id }}">
        <input type="hidden" name="amount" value="{{ $order->total_amount }}">

        <select name="payment_method" class="form-control mb-2">
            <option value="cash">Cash</option>
            <option value="card">Card</option>
            <option value="bkash">Bkash</option>
        </select>

        <button class="btn btn-success btn-sm">
            Pay
        </button>

        </form>
    </td>

</tr>
@endforeach
</tbody>
</table>

{{ $orders->links() }}

@endsection
