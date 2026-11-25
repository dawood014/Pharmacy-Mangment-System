@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>Edit manufacturer</h4></div><div class="card-body">
<form method="post" action="{{ route('pharma-manufacturers.update', $manufacturer) }}">@csrf @method('PUT')
<div class="form-group"><label>Name *</label><input class="form-control" name="name" value="{{ $manufacturer->name }}" required></div>
<div class="form-group"><label>Country</label><input class="form-control" name="country" value="{{ $manufacturer->country }}"></div>
<div class="form-group"><label>License</label><input class="form-control" name="license_number" value="{{ $manufacturer->license_number }}"></div>
<div class="form-group"><label>Phone</label><input class="form-control" name="phone" value="{{ $manufacturer->phone }}"></div>
<div class="form-group"><label>Email</label><input class="form-control" name="email" type="email" value="{{ $manufacturer->email }}"></div>
<label><input type="checkbox" name="is_active" value="1" {{ $manufacturer->is_active?'checked':'' }}> Active</label>
<div class="mt-2"><button class="btn btn-primary">Update</button></div></form></div></div></div></section>
@endsection