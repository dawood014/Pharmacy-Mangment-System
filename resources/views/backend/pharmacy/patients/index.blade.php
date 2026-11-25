@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid"><div class="card"><div class="card-header d-flex justify-content-between"><h4>Patients</h4><a href="{{ route('patients.create') }}" class="btn btn-primary">Register</a></div>
<div class="card-body table-responsive"><table class="table"><thead><tr><th>Name</th><th>Phone</th><th>CNIC</th><th></th></tr></thead>
<tbody>@foreach($patients as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->phone }}</td><td>{{ $p->cnic }}</td><td><a href="{{ route('patients.edit', $p) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $patients->links() }}</div></div></div></section>
@endsection