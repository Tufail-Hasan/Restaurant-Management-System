@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Customer</h3>

<form action="{{ route('customers.update',$customer->id) }}" method="POST">

@csrf
@method('PUT')

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" value="{{ $customer->name }}" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" value="{{ $customer->phone }}" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" value="{{ $customer->email }}" class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control">{{ $customer->address }}</textarea>
</div>

<button class="btn btn-primary">
Update Customer
</button>

</form>

</div>

@endsection
