@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-body">
<form method="post" action="{{ route('doctors.store') }}">@csrf
<div class="form-group"><label>Name *</label><input class="form-control" name="name" required></div>
<div class="form-group"><label>Specialization</label><input class="form-control" name="specialization"></div>
<div class="form-group"><label>Registration #</label><input class="form-control" name="registration_number"></div>
<div class="form-group"><label>Hospital</label><input class="form-control" name="hospital"></div>
<button class="btn btn-primary">Save</button></form></div></div></div></section>
@endsection