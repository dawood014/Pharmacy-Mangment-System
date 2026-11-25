@extends('backend.layout.main')
@section('content')
<section class="forms">
    <div class="container-fluid">
        <div class="card"><div class="card-header"><h4>Edit generic</h4></div>
        <div class="card-body">
            <form method="post" action="{{ route('medicine-generics.update', $generic) }}">@csrf @method('PUT')
                <div class="form-group"><label>Name *</label><input class="form-control" name="name" value="{{ $generic->name }}" required></div>
                <div class="form-group"><label>Salt name</label><input class="form-control" name="salt_name" value="{{ $generic->salt_name }}"></div>
                <div class="form-group"><label>Description</label><textarea class="form-control" name="description" rows="3">{{ $generic->description }}</textarea></div>
                <label><input type="checkbox" name="is_active" value="1" {{ $generic->is_active ? 'checked' : '' }}> Active</label>
                <div class="mt-3"><button class="btn btn-primary">Update</button></div>
            </form>
        </div></div>
    </div>
</section>
@endsection