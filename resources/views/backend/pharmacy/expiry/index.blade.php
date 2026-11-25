@extends('backend.layout.main')
@section('content')
@php
    $tierClass = ['expired' => 'text-danger', 'within_30' => 'text-warning', 'within_60' => 'text-warning', 'within_90' => '', 'valid' => 'text-success'];
@endphp
<section>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Expiry management</h4>
                <div>
                    <a class="btn btn-sm btn-outline-secondary {{ $filter==='near_30'?'active':'' }}" href="{{ route('pharmacy.expiry.index', ['filter'=>'near_30']) }}">30 days</a>
                    <a class="btn btn-sm btn-outline-secondary {{ $filter==='near_60'?'active':'' }}" href="{{ route('pharmacy.expiry.index', ['filter'=>'near_60']) }}">60 days</a>
                    <a class="btn btn-sm btn-outline-secondary {{ $filter==='near_90'?'active':'' }}" href="{{ route('pharmacy.expiry.index', ['filter'=>'near_90']) }}">90 days</a>
                    <a class="btn btn-sm btn-outline-danger {{ $filter==='expired'?'active':'' }}" href="{{ route('pharmacy.expiry.index', ['filter'=>'expired']) }}">Expired</a>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>Product</th><th>Code</th><th>Batch</th><th>Expiry</th><th>Qty</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach($batches as $batch)
                        <tr class="{{ $tierClass[$batch->expiry_tier] ?? '' }}">
                            <td>{{ $batch->product_name }}</td>
                            <td>{{ $batch->product_code }}</td>
                            <td>{{ $batch->batch_no }}</td>
                            <td>{{ $batch->expired_date }}</td>
                            <td>{{ $batch->qty }}</td>
                            <td>{{ ucfirst($batch->expiry_tier ?? '') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $batches->links() }}
            </div>
        </div>
    </div>
</section>
@endsection