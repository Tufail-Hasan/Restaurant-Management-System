@extends('layouts.app')

@section('content')

<div class="container">

<h3>Add Table</h3>

<form action="{{ route('tables.store') }}" method="POST">

@csrf

<div class="mb-3">

<label>Table Number</label>

<input type="text"
name="table_number"
class="form-control">

</div>

<div class="mb-3">

<label>Seats</label>

<input type="number"
name="seats"
class="form-control">

</div>

<button class="btn btn-success">

Save Table

</button>

</form>

</div>

@endsection
