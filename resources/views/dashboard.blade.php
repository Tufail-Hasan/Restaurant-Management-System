@extends('layouts.app')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Orders</h5>
                <h2>{{ $totalOrders }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Total Sales</h5>
                <h2>{{ $totalSales }} ৳</h2>
            </div>
        </div>
    </div>

</div>

@endsection

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<canvas id="salesChart"></canvas>

<script>

var ctx = document.getElementById('salesChart');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Today','Total'],

datasets: [{

label: 'Sales',

data: [{{ $today }},{{ $totalSales }}]

}]

}

});

</script>
