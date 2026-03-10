@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Table</h3>

<form action="{{ route('tables.update', $table->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Table Number</label>

<input type="text"
name="table_number"
value="{{ $table->table_number }}"
class="form-control">
</div>

<div class="mb-3">
<label>Capacity</label>

<input type="number"
name="capacity"
value="{{ $table->capacity }}"
class="form-control">
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="available"
{{ $table->status == 'available' ? 'selected' : '' }}>
Available
</option>

<option value="occupied"
{{ $table->status == 'occupied' ? 'selected' : '' }}>
Occupied
</option>

</select>

</div>

<button class="btn btn-primary">
Update Table
</button>

</form>

</div>

@endsection
