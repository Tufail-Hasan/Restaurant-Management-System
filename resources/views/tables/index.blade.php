@extends('layouts.app')

@section('content')

<div class="container">

<div class="d-flex justify-content-between mb-3">

<h3>Restaurant Tables</h3>

<a href="{{ route('tables.create') }}" class="btn btn-primary">
Add Table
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
<th>Table Number</th>
<th>Seats</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($tables as $table)

<tr>

<td>{{ $table->id }}</td>

<td>{{ $table->table_number }}</td>

<td>{{ $table->seats }}</td>

<td>

@if($table->status == 'available')

<span class="badge bg-success">
Available
</span>

@else

<span class="badge bg-danger">
Occupied
</span>

@endif

</td>

<td>

<a href="{{ route('tables.edit',$table->id) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('tables.destroy',$table->id) }}"
method="POST"
style="display:inline">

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
