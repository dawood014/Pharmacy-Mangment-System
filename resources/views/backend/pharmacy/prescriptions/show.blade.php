@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid"><div class="card"><div class="card-header d-flex justify-content-between"><h4>Prescription {{ $prescription->prescription_number }}</h4>
@if($prescription->verification_status==='pending')
<form method="post" action="{{ route('prescriptions.verify', $prescription) }}">@csrf<button class="btn btn-success btn-sm">Verify</button></form>
<form method="post" action="{{ route('prescriptions.reject', $prescription) }}">@csrf<button class="btn btn-danger btn-sm">Reject</button></form>
@endif
</div><div class="card-body">
<p><strong>Patient:</strong> {{ $prescription->patient->name }}</p>
<p><strong>Doctor:</strong> {{ $prescription->doctor->name ?? '—' }}</p>
<p><strong>Status:</strong> {{ ucfirst($prescription->verification_status) }}</p>
@if($prescription->file_path)<p><a target="_blank" href="{{ asset('storage/'.$prescription->file_path) }}">View attachment</a></p>@endif
<table class="table"><thead><tr><th>Medicine</th><th>Qty</th><th>Instructions</th></tr></thead>
<tbody>@foreach($prescription->items as $item)<tr><td>{{ $item->product->name ?? '' }}</td><td>{{ $item->prescribed_qty }}</td><td>{{ $item->dosage_instructions }}</td></tr>@endforeach</tbody></table>
</div></div></div></section>
@endsection