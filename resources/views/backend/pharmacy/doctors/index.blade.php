@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid"><div class="card"><div class="card-header d-flex justify-content-between"><h4>Doctors</h4><a href="{{ route('doctors.create') }}" class="btn btn-primary">Add</a></div>
<div class="card-body table-responsive"><table class="table"><thead><tr><th>Name</th><th>Specialization</th><th>Registration</th><th></th></tr></thead>
<tbody>@foreach($doctors as $d)<tr><td>{{ $d->name }}</td><td>{{ $d->specialization }}</td><td>{{ $d->registration_number }}</td><td><a href="{{ route('doctors.edit', $d) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $doctors->links() }}</div></div></div></section>
@endsection