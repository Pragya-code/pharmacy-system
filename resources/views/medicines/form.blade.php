
@csrf

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">Brand Name *</label>
        <input type="text" name="brand_name"
               class="form-control @error('brand_name') is-invalid @enderror"
               value="{{ old('brand_name', $medicine->brand_name ?? '') }}" required>
        @error('brand_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Generic Name *</label>
        <input type="text" name="generic_name"
               class="form-control @error('generic_name') is-invalid @enderror"
               value="{{ old('generic_name', $medicine->generic_name ?? '') }}" required>
        @error('generic_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Strength *</label>
        <input type="text" name="strength" class="form-control"
               placeholder="e.g. 500 mg"
               value="{{ old('strength', $medicine->strength ?? '') }}" required>
        @error('strength')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Form *</label>
        <select name="form" class="form-select" required>
            <option value="">Select form</option>
            @foreach(['Tablet', 'Capsule', 'Syrup', 'Injection', 'Cream', 'Ointment', 'Drops', 'Other'] as $form)
                <option value="{{ $form }}"
                    @selected(old('form', $medicine->form ?? '') === $form)>
                    {{ $form }}
                </option>
            @endforeach
        </select>
        @error('form')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Tablets per Strip</label>
        <input type="number" name="tablets_per_strip" min="1"
               class="form-control"
               value="{{ old('tablets_per_strip', $medicine->tablets_per_strip ?? '') }}">
        @error('tablets_per_strip')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Selling Price (Rs.) *</label>
        <input type="number" name="selling_price" min="0" step="0.01"
               class="form-control"
               value="{{ old('selling_price', $medicine->selling_price ?? '') }}" required>
        @error('selling_price')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Prescription Type *</label>
        <select name="prescription_type" class="form-select" required>
            <option value="">Select type</option>
            <option value="Rx" @selected(old('prescription_type', $medicine->prescription_type ?? '') === 'Rx')>Rx</option>
            <option value="OTC" @selected(old('prescription_type', $medicine->prescription_type ?? '') === 'OTC')>OTC</option>
        </select>
        @error('prescription_type')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Shelf Location</label>
        <input type="text" name="shelf_location" class="form-control"
               placeholder="e.g. Rack A - Shelf 2"
               value="{{ old('shelf_location', $medicine->shelf_location ?? '') }}">
        @error('shelf_location')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">Save Medicine</button>
    <a href="{{ route('medicines.index') }}" class="btn btn-secondary">Cancel</a>
</div>
