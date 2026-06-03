@extends('admin.layouts.app')

@section('title', 'Edit Medicine')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Medicine</h5>
        <a href="{{ route('admin.prescription.medicines.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.medicines.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Medicine Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="brand_name" class="form-label">Brand Name <span class="text-danger">*</span></label>
                        <input type="text" id="brand_name" name="brand_name" class="form-control @error('brand_name') is-invalid @enderror" value="{{ old('brand_name', $record->brand_name) }}" required>
                        @error('brand_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="generic_name" class="form-label">Generic Name <span class="text-danger">*</span></label>
                        <input type="text" id="generic_name" name="generic_name" class="form-control @error('generic_name') is-invalid @enderror" value="{{ old('generic_name', $record->generic_name) }}" required>
                        @error('generic_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="strength" class="form-label">Strength</label>
                        <input type="text" id="strength" name="strength" class="form-control @error('strength') is-invalid @enderror" value="{{ old('strength', $record->strength) }}">
                        @error('strength')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="dosage_form" class="form-label">Dosage Form <span class="text-danger">*</span></label>
                        <select id="dosage_form" name="dosage_form" class="form-select @error('dosage_form') is-invalid @enderror" required>
                            <option value="">Select Dosage Form</option>
                            <option value="Eye Drop" {{ old('dosage_form', $record->dosage_form) == 'Eye Drop' ? 'selected' : '' }}>Eye Drop</option>
                            <option value="Eye Ointment" {{ old('dosage_form', $record->dosage_form) == 'Eye Ointment' ? 'selected' : '' }}>Eye Ointment</option>
                            <option value="Tablet" {{ old('dosage_form', $record->dosage_form) == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Capsule" {{ old('dosage_form', $record->dosage_form) == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                            <option value="Syrup" {{ old('dosage_form', $record->dosage_form) == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                            <option value="Injection" {{ old('dosage_form', $record->dosage_form) == 'Injection' ? 'selected' : '' }}>Injection</option>
                        </select>
                        @error('dosage_form')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="manufacturer" class="form-label">Manufacturer</label>
                        <input type="text" id="manufacturer" name="manufacturer" class="form-control @error('manufacturer') is-invalid @enderror" value="{{ old('manufacturer', $record->manufacturer) }}">
                        @error('manufacturer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" id="status" name="status" class="form-check-input" value="1" {{ old('status', $record->status) ? 'checked' : '' }}>
                            <label for="status" class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update
            </button>
            <a href="{{ route('admin.prescription.medicines.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
