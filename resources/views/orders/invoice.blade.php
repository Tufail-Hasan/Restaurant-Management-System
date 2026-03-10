@extends('layouts.app')

@section('content')

<div class="container">

<h2>Invoice</h2>

<p>Order ID : {{ $order->id }}</p>

<p>Customer : {{ $order->customer->name ?? 'Walk-in' }}</p>

<p>Table : {{ $order->table->table_number }}</p>

<hr>

<table class="table">

<thead>

<tr>

<th>Product</th>
<th>Qty</th>
<th>Price</th>

</tr>

</thead>

<tbody>

@foreach($order->items as $item)

<tr>

<td>{{ $item->product->name }}</td>

<td>{{ $item->quantity }}</td>

<td>{{ $item->price }}</td>

</tr>

@endforeach

</tbody>

</table>

<h4>Total : {{ $order->total }}</h4>

</div>

@endsection
