<div class="col-md-12 mt-3">
    <h5 class="text-primary">Pharmacy / medicine details</h5>
    <hr>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label><input type="checkbox" name="is_medicine" value="1" {{ old('is_medicine', $lims_product_data->is_medicine ?? false) ? 'checked' : '' }}> Medicine item</label>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Generic / salt</label>
        <select name="medicine_generic_id" class="form-control selectpicker" data-live-search="true">
            <option value="">—</option>
            @foreach($lims_generic_list ?? [] as $g)
                <option value="{{ $g->id }}" {{ (string) old('medicine_generic_id', $lims_product_data->medicine_generic_id ?? '') === (string) $g->id ? 'selected' : '' }}>{{ $g->name }} @if($g->salt_name)({{ $g->salt_name }})@endif</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Manufacturer</label>
        <select name="pharmaceutical_manufacturer_id" class="form-control selectpicker" data-live-search="true">
            <option value="">—</option>
            @foreach($lims_manufacturer_list ?? [] as $m)
                <option value="{{ $m->id }}" {{ (string) old('pharmaceutical_manufacturer_id', $lims_product_data->pharmaceutical_manufacturer_id ?? '') === (string) $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Strength</label>
        <input type="text" name="strength" class="form-control" value="{{ old('strength', $lims_product_data->strength ?? '') }}" placeholder="e.g. 500mg">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Dosage form</label>
        <select name="dosage_form" class="form-control selectpicker">
            <option value="">—</option>
            @foreach(config('pharmacy.dosage_forms', []) as $form)
                <option value="{{ $form }}" {{ old('dosage_form', $lims_product_data->dosage_form ?? '') === $form ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $form)) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Registration #</label>
        <input type="text" name="registration_number" class="form-control" value="{{ old('registration_number', $lims_product_data->registration_number ?? '') }}">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Pack size</label>
        <input type="text" name="pack_size" class="form-control" value="{{ old('pack_size', $lims_product_data->pack_size ?? '') }}">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>SKU</label>
        <input type="text" name="sku" class="form-control" value="{{ old('sku', $lims_product_data->sku ?? '') }}">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>MRP</label>
        <input type="number" step="0.01" name="mrp" class="form-control" value="{{ old('mrp', $lims_product_data->mrp ?? '') }}">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Max stock level</label>
        <input type="number" step="0.01" name="max_stock_level" class="form-control" value="{{ old('max_stock_level', $lims_product_data->max_stock_level ?? '') }}">
    </div>
</div>
<div class="col-md-3">
    <div class="form-group">
        <label>Rack / shelf</label>
        <div class="input-group">
            <input type="text" name="rack_location" class="form-control" placeholder="Rack" value="{{ old('rack_location', $lims_product_data->rack_location ?? '') }}">
            <input type="text" name="shelf_location" class="form-control" placeholder="Shelf" value="{{ old('shelf_location', $lims_product_data->shelf_location ?? '') }}">
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label>Storage requirements</label>
        <input type="text" name="storage_requirements" class="form-control" value="{{ old('storage_requirements', $lims_product_data->storage_requirements ?? '') }}" placeholder="e.g. Below 25°C, dry place">
    </div>
</div>
<div class="col-md-3">
    <label><input type="checkbox" name="prescription_required" value="1" {{ old('prescription_required', $lims_product_data->prescription_required ?? false) ? 'checked' : '' }}> Prescription required</label>
</div>
<div class="col-md-3">
    <label><input type="checkbox" name="controlled_medicine" value="1" {{ old('controlled_medicine', $lims_product_data->controlled_medicine ?? false) ? 'checked' : '' }}> Controlled medicine</label>
</div>