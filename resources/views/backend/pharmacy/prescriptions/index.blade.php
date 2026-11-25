@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid"><div class="card"><div class="card-header d-flex justify-content-between"><h4>Prescriptions</h4><a href="{{ route('prescriptions.create') }}" class="btn btn-primary">New prescription</a></div>
<div class="card-body table-responsive"><table class="table"><thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th><th></th></tr></thead>
<tbody>@foreach($prescriptions as $rx)<tr>
<td>{{ $rx->prescription_number }}</td><td>{{ $rx->patient->name ?? '' }}</td><td>{{ $rx->doctor->name ?? '—' }}</td><td>{{ $rx->prescription_date }}</td>
<td>{{ ucfirst($rx->verification_status) }}</td><td><a href="{{ route('prescriptions.show', $rx) }}">View</a></td></tr>@endforeach</tbody></table>{{ $prescriptions->links() }}</div></div></div></section>
@endsection