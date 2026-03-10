@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Customer</h3>

<form action="{{ route('customers.store') }}" method="POST">

@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

<button class="btn btn-success">
Save Customer
</button>

</form>

</div>

@endsection
