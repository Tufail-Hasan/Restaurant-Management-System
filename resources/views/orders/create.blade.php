@extends('layouts.app')

@section('content')

<h4>Create Order</h4>

<form method="POST" action="{{ route('orders.store') }}">
@csrf

<div class="row mb-3">
    <div class="col-md-4">
        <label>Customer</label>
        <select name="customer_id" class="form-control">
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>Table</label>
        <select name="restaurant_table_id" class="form-control">
            <option value="">Select Table</option>
            @foreach($tables as $table)
                <option value="{{ $table->id }}">Table {{ $table->table_number }}</option>
            @endforeach
        </select>
    </div>
</div>

<table class="table table-bordered" id="orderTable">
<thead>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th></th>
</tr>
</thead>
<tbody>
<tr>
<td>
<select name="product_id[]" class="form-control product">
<option value="">Select Product</option>
@foreach($products as $product)
<option value="{{ $product->id }}" data-price="{{ $product->price }}">
{{ $product->name }}
</option>
@endforeach
</select>
</td>

<td><input type="number" name="price[]" class="form-control price"></td>
<td><input type="number" name="quantity[]" value="1" class="form-control qty"></td>
<td><input type="number" class="form-control subtotal" readonly></td>
<td><button type="button" class="btn btn-danger remove">X</button></td>
</tr>
</tbody>
</table>

<button type="button" class="btn btn-secondary" id="addRow">Add Product</button>

<h4 class="mt-3">
Total: <input type="text" name="total_amount" id="total" readonly>
</h4>

<button class="btn btn-success mt-3">Create Order</button>

</form>

@endsection

@push('scripts')
<script>
function calculateTotal(){
    let total = 0;
    document.querySelectorAll(".subtotal").forEach(function(el){
        total += Number(el.value) || 0;
    });
    document.getElementById("total").value = total;
}

document.addEventListener("change",function(e){
    if(e.target.classList.contains("product")){
        let price = e.target.selectedOptions[0].dataset.price;
        let row = e.target.closest("tr");
        let qty = row.querySelector(".qty").value;

        row.querySelector(".price").value = price;
        row.querySelector(".subtotal").value = price * qty;

        calculateTotal();
    }
});

document.addEventListener("input",function(e){
    if(e.target.classList.contains("qty")){
        let row = e.target.closest("tr");
        let price = row.querySelector(".price").value;
        let qty = e.target.value;

        row.querySelector(".subtotal").value = price * qty;
        calculateTotal();
    }
});

// Add / Remove rows
document.getElementById('addRow').addEventListener('click', function(){
    let table = document.getElementById('orderTable').getElementsByTagName('tbody')[0];
    let newRow = table.rows[0].cloneNode(true);
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    newRow.querySelector('select').selectedIndex = 0;
    table.appendChild(newRow);
});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove')){
        let row = e.target.closest('tr');
        let tbody = row.closest('tbody');
        if(tbody.rows.length > 1){
            row.remove();
            calculateTotal();
        }
    }
});
</script>
@endpush
