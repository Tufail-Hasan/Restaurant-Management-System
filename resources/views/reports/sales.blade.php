@extends('layouts.app')

@section('content')

<div class="container">

<h2>Sales Report</h2>

<div class="card p-3">

<h4>Total Sales : {{ $sales }}</h4>

<h4>Today Sales : {{ $today }}</h4>

</div>

</div>

@endsection
