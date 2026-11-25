@extends('backend.layout.main')
@section('content')
<section>
    <div class="container-fluid">
        <x-success-message key="message" />
        <div class="card">
            <div class="card-header"><h4>Medicine batches</h4></div>
            <div class="card-body">
                <form class="form-inline mb-3" method="get">
                    <input type="text" name="q" class="form-control mr-2" placeholder="Search..." value="{{ request('q') }}">
                    <select name="status" class="form-control mr-2">
                        <option value="">All statuses</option>
                        @foreach(config('pharmacy.batch_statuses') as $key => $label)
                            <option value="{{ $key }}" {{ request('status')===$key?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Filter</button>
                </form>
                <table class="table table-responsive">
                    <thead><tr><th>Product</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    @foreach($batches as $batch)
                        <tr>
                            <td>{{ $batch->product->name ?? '—' }}</td>
                            <td>{{ $batch->batch_no }}</td>
                            <td>{{ $batch->expired_date }}</td>
                            <td>{{ $batch->qty }}</td>
                            <td>{{ ucfirst($batch->status) }}</td>
                            <td>
                                @if($batch->status === 'active')
                                <form class="d-inline" method="post" action="{{ route('pharmacy.batches.quarantine', $batch) }}">@csrf<button class="btn btn-sm btn-warning">Quarantine</button></form>
                                @endif
                                @if($batch->status !== 'recalled')
                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#recall-{{ $batch->id }}">Recall</button>
                                @endif
                                @if(in_array($batch->status, ['quarantine','recalled']))
                                <form class="d-inline" method="post" action="{{ route('pharmacy.batches.release', $batch) }}">@csrf<button class="btn btn-sm btn-success">Release</button></form>
                                @endif
                            </td>
                        </tr>
                        <div class="modal fade" id="recall-{{ $batch->id }}"><div class="modal-dialog"><form method="post" action="{{ route('pharmacy.batches.recall', $batch) }}">@csrf<div class="modal-content">
                            <div class="modal-header"><h5>Recall batch</h5></div>
                            <div class="modal-body"><input class="form-control" name="reason" required placeholder="Reason"></div>
                            <div class="modal-footer"><button class="btn btn-danger">Confirm recall</button></div>
                        </div></form></div></div>
                    @endforeach
                    </tbody>
                </table>
                {{ $batches->links() }}
            </div>
        </div>
    </div>
</section>
@endsection