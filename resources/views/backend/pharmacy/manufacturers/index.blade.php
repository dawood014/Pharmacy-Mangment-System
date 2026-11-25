@extends('backend.layout.main')
@section('content')
<section><div class="container-fluid">
<div class="card"><div class="card-header d-flex justify-content-between"><h4>Manufacturers</h4><a href="{{ route('pharma-manufacturers.create') }}" class="btn btn-primary">Add</a></div>
<div class="card-body table-responsive"><table class="table"><thead><tr><th>Name</th><th>Country</th><th>License</th><th></th></tr></thead>
<tbody>@foreach($manufacturers as $m)<tr><td>{{ $m->name }}</td><td>{{ $m->country }}</td><td>{{ $m->license_number }}</td><td><a href="{{ route('pharma-manufacturers.edit', $m) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $manufacturers->links() }}</div></div>
</div></section>
@endsection