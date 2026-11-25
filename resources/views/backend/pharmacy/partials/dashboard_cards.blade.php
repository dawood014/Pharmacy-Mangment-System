@if(isset($pharmacyMetrics))
<div class="col-md-12 mb-3">
    <h4 class="mb-3" style="color:#0F766E">Pharmacy overview</h4>
</div>
<div class="col-md-3 col-sm-6">
    <div class="count-title">
        <div class="count-number">{{ number_format($pharmacyMetrics['total_medicines']) }}</div>
        <div class="name"><strong>Medicines</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="count-title">
        <div class="count-number">{{ number_format($pharmacyMetrics['total_stock_qty'], 2) }}</div>
        <div class="name"><strong>Total stock (units)</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="count-title">
        <div class="count-number">{{ number_format($pharmacyMetrics['low_stock']) }}</div>
        <div class="name"><strong>Low stock</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6">
    <div class="count-title">
        <div class="count-number text-danger">{{ number_format($pharmacyMetrics['expired_batches']) }}</div>
        <div class="name"><strong>Expired batches</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6 mt-2">
    <div class="count-title">
        <div class="count-number text-warning">{{ number_format($pharmacyMetrics['near_expiry_30']) }}</div>
        <div class="name"><strong>Expiring in 30 days</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6 mt-2">
    <div class="count-title">
        <div class="count-number">{{ number_format($pharmacyMetrics['stock_value'], 2) }}</div>
        <div class="name"><strong>Stock value (cost)</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6 mt-2">
    <div class="count-title">
        <div class="count-number">{{ number_format($pharmacyMetrics['out_of_stock']) }}</div>
        <div class="name"><strong>Out of stock products</strong></div>
    </div>
</div>
<div class="col-md-3 col-sm-6 mt-2">
    <div class="count-title">
        <div class="count-number text-danger">{{ number_format($pharmacyMetrics['expired_stock_value'], 2) }}</div>
        <div class="name"><strong>Expired stock value</strong></div>
    </div>
</div>
@endif