@extends('backend.layout.main')
@section('content')
<section>
    <div class="container-fluid">
        <x-success-message key="message" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>Generic names</h4>
                <a href="{{ route('medicine-generics.create') }}" class="btn btn-primary">Add generic</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table">
                    <thead><tr><th>Name</th><th>Salt</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach($generics as $generic)
                        <tr>
                            <td>{{ $generic->name }}</td>
                            <td>{{ $generic->salt_name }}</td>
                            <td>{{ $generic->is_active ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <a href="{{ route('medicine-generics.edit', $generic) }}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $generics->links() }}
            </div>
        </div>
    </div>
</section>
@endsection