@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>Register patient</h4></div><div class="card-body">
<form method="post" action="{{ route('patients.store') }}">@csrf
<div class="row">
<div class="col-md-6 form-group"><label>Name *</label><input class="form-control" name="name" required></div>
<div class="col-md-6 form-group"><label>Phone</label><input class="form-control" name="phone"></div>
<div class="col-md-6 form-group"><label>Email</label><input class="form-control" name="email" type="email"></div>
<div class="col-md-6 form-group"><label>CNIC</label><input class="form-control" name="cnic"></div>
<div class="col-md-12 form-group"><label>Address</label><textarea class="form-control" name="address"></textarea></div>
<div class="col-md-6 form-group"><label>Date of birth</label><input class="form-control" name="date_of_birth" type="date"></div>
<div class="col-md-6 form-group"><label>Gender</label><select class="form-control" name="gender"><option value="">—</option><option>Male</option><option>Female</option><option>Other</option></select></div>
<div class="col-md-12 form-group"><label>Allergies</label><textarea class="form-control" name="allergies"></textarea></div>
</div>
<button class="btn btn-primary">Save</button></form></div></div></div></section>
@endsection