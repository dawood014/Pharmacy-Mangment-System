@extends('backend.layout.main')
@section('content')
<section class="forms">
    <div class="container-fluid">
        <div class="card"><div class="card-header"><h4>Add generic name</h4></div>
        <div class="card-body">
            <form method="post" action="{{ route('medicine-generics.store') }}">@csrf
                <div class="form-group"><label>Name *</label><input class="form-control" name="name" required></div>
                <div class="form-group"><label>Salt name</label><input class="form-control" name="salt_name"></div>
                <div class="form-group"><label>Description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
</section>
@endsection