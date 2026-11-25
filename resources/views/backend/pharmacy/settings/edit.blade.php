@extends('backend.layout.main')
@section('content')
<section class="forms"><div class="container-fluid"><div class="card"><div class="card-header"><h4>Pharmacy settings (Pakistan)</h4></div><div class="card-body">
<x-success-message key="message" />
<form method="post" action="{{ route('pharmacy.settings.update') }}">@csrf
<div class="form-group"><label>Pharmacy name</label><input class="form-control" name="pharmacy_name" value="{{ $settings->pharmacy_name }}"></div>
<div class="form-group"><label>Pharmacy license</label><input class="form-control" name="pharmacy_license" value="{{ $settings->pharmacy_license }}"></div>
<div class="form-group"><label>Pharmacist registration</label><input class="form-control" name="pharmacist_registration" value="{{ $settings->pharmacist_registration }}"></div>
<div class="form-group"><label>Timezone</label><input class="form-control" name="timezone" value="{{ $settings->timezone ?? 'Asia/Karachi' }}"></div>
<div class="row">
<div class="col-md-4 form-group"><label>Expiry alert (days) — tier 1</label><input type="number" class="form-control" name="expiry_alert_days_1" value="{{ $settings->expiry_alert_days_1 ?? 30 }}"></div>
<div class="col-md-4 form-group"><label>Tier 2</label><input type="number" class="form-control" name="expiry_alert_days_2" value="{{ $settings->expiry_alert_days_2 ?? 60 }}"></div>
<div class="col-md-4 form-group"><label>Tier 3</label><input type="number" class="form-control" name="expiry_alert_days_3" value="{{ $settings->expiry_alert_days_3 ?? 90 }}"></div>
</div>
<label class="d-block"><input type="checkbox" name="enforce_fefo" value="1" {{ ($settings->enforce_fefo ?? true) ? 'checked' : '' }}> Enforce FEFO in POS</label>
<label class="d-block"><input type="checkbox" name="block_expired_sales" value="1" {{ ($settings->block_expired_sales ?? true) ? 'checked' : '' }}> Block expired batch sales</label>
<label class="d-block"><input type="checkbox" name="legacy_stock_requires_expiry" value="1" {{ ($settings->legacy_stock_requires_expiry ?? true) ? 'checked' : '' }}> Legacy stock must have verified expiry</label>
<div class="form-group mt-2"><label>Regulatory notes (configurable; confirm with local professional)</label><textarea class="form-control" name="regulatory_notes" rows="4">{{ $settings->regulatory_notes }}</textarea></div>
<button class="btn btn-primary mt-2">Save settings</button></form></div></div></div></section>
@endsection