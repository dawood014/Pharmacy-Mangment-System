@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>Add manufacturer</h4></div><div class="card-body">
<form method="post" action="{{ route('pharma-manufacturers.store') }}">@csrf
<div class="form-group"><label>Name *</label><input class="form-control" name="name" required></div>
<div class="form-group"><label>Country</label><input class="form-control" name="country"></div>
<div class="form-group"><label>License</label><input class="form-control" name="license_number"></div>
<div class="form-group"><label>Phone</label><input class="form-control" name="phone"></div>
<div class="form-group"><label>Email</label><input class="form-control" name="email" type="email"></div>
<button class="btn btn-primary">Save</button></form></div></div></div></section>
@endsection