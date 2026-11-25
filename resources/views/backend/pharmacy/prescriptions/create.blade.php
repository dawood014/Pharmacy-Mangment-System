@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>New prescription</h4></div><div class="card-body">
<form method="post" action="{{ route('prescriptions.store') }}" enctype="multipart/form-data">@csrf
<div class="form-group"><label>Patient *</label><select name="patient_id" class="form-control" required>@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
<div class="form-group"><label>Doctor</label><select name="doctor_id" class="form-control"><option value="">—</option>@foreach($doctors as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div>
<div class="form-group"><label>Date *</label><input type="date" name="prescription_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
<div class="form-group"><label>Prescription file (image/PDF)</label><input type="file" name="file" class="form-control"></div>
<div class="form-group"><label>Notes</label><textarea class="form-control" name="notes"></textarea></div>
<h5 class="mt-3">Prescribed medicines</h5>
@for($i=0;$i<3;$i++)
<div class="row border-bottom pb-2 mb-2">
<div class="col-md-5"><select name="product_id[]" class="form-control"><option value="">—</option>@foreach($medicines as $med)<option value="{{ $med->id }}">{{ $med->name }}</option>@endforeach</select></div>
<div class="col-md-3"><input class="form-control" name="prescribed_qty[]" placeholder="Qty"></div>
<div class="col-md-4"><input class="form-control" name="dosage_instructions[]" placeholder="Dosage instructions"></div>
</div>
@endfor
<button class="btn btn-primary mt-2">Save prescription</button></form></div></div></div></section>
@endsection