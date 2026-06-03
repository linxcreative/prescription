@extends('admin.layouts.app')

@section('title', 'Edit Diagnosis')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Diagnosis</h5>
        <a href="{{ route('admin.prescription.diagnoses.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.diagnoses.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Diagnosis Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="diagnosis_code" class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" id="diagnosis_code" name="diagnosis_code" class="form-control @error('diagnosis_code') is-invalid @enderror" value="{{ old('diagnosis_code', $record->diagnosis_code) }}" required>
                        @error('diagnosis_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="diagnosis_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="diagnosis_name" name="diagnosis_name" class="form-control @error('diagnosis_name') is-invalid @enderror" value="{{ old('diagnosis_name', $record->diagnosis_name) }}" required>
                        @error('diagnosis_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $record->description) }}</textarea>
                        @error('description')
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
            <a href="{{ route('admin.prescription.diagnoses.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
