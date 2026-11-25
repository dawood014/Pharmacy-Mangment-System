@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>Edit patient</h4></div><div class="card-body">
<form method="post" action="{{ route('patients.update', $patient) }}">@csrf @method('PUT')
<div class="form-group"><label>Name *</label><input class="form-control" name="name" value="{{ $patient->name }}" required></div>
<div class="form-group"><label>Phone</label><input class="form-control" name="phone" value="{{ $patient->phone }}"></div>
<div class="form-group"><label>Allergies</label><textarea class="form-control" name="allergies">{{ $patient->allergies }}</textarea></div>
<button class="btn btn-primary">Update</button></form></div></div></div></section>
@endsection