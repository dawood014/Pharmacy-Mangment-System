@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-body">
<form method="post" action="{{ route('doctors.update', $doctor) }}">@csrf @method('PUT')
<div class="form-group"><label>Name *</label><input class="form-control" name="name" value="{{ $doctor->name }}" required></div>
<div class="form-group"><label>Specialization</label><input class="form-control" name="specialization" value="{{ $doctor->specialization }}"></div>
<button class="btn btn-primary">Update</button></form></div></div></div></section>
@endsection