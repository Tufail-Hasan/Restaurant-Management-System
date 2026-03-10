@extends('layouts.app')

@section('content')

<h2>Payments</h2>

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Order</th>
<th>Amount</th>
<th>Method</th>
<th>Date</th>
</tr>
</thead>

<tbody>

@foreach($payments as $payment)

<tr>
<td>{{ $payment->id }}</td>
<td>#{{ $payment->order_id }}</td>
<td>{{ $payment->amount }} ৳</td>
<td>{{ $payment->payment_method }}</td>
<td>{{ $payment->created_at }}</td>
</tr>

@endforeach

</tbody>
</table>

@endsection
