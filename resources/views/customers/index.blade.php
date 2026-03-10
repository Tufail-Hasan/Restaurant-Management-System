@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">
<h3>Customers</h3>

<a href="{{ route('customers.create') }}" class="btn btn-primary">
Add Customer
</a>
</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<table class="table table-bordered">

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>
</tr>
</thead>

<tbody>

@foreach($customers as $customer)

<tr>
<td>{{ $customer->id }}</td>
<td>{{ $customer->name }}</td>
<td>{{ $customer->phone }}</td>
<td>{{ $customer->email }}</td>
<td>{{ $customer->address }}</td>

<td>

<a href="{{ route('customers.edit',$customer->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('customers.destroy',$customer->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection
