@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid">
<x-success-message key="message" />
<div class="card mb-3"><div class="card-header"><h4>Products needing batch reconciliation</h4></div>
<div class="card-body"><table class="table"><thead><tr><th>Product</th><th>Code</th><th>Qty</th></tr></thead>
<tbody>@foreach($products as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->code }}</td><td>{{ $product->qty }}</td></tr>@endforeach</tbody></table>{{ $products->links() }}</div></div>
<div class="card"><div class="card-header"><h4>Assign verified batch</h4></div><div class="card-body">
<form method="post" action="{{ route('pharmacy.legacy.assign') }}">@csrf
<div class="form-group"><label>Product ID *</label><input class="form-control" name="product_id" required></div>
<div class="form-group"><label>Warehouse ID *</label><input class="form-control" name="warehouse_id" value="1" required></div>
<div class="form-group"><label>Batch number *</label><input class="form-control" name="batch_no" required></div>
<div class="form-group"><label>Expiry date *</label><input class="form-control" type="date" name="expired_date" required></div>
<div class="form-group"><label>Manufactured date</label><input class="form-control" type="date" name="manufactured_date"></div>
<div class="form-group"><label>Quantity *</label><input class="form-control" type="number" step="0.01" name="quantity" required></div>
<button class="btn btn-primary">Assign batch</button></form></div></div>
</div></section>
@endsection