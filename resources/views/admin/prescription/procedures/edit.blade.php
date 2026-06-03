@extends('admin.layouts.app')

@section('title', 'Edit Procedure')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Procedure</h5>
        <a href="{{ route('admin.prescription.procedures.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.procedures.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Procedure Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="procedure_code" class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" id="procedure_code" name="procedure_code" class="form-control @error('procedure_code') is-invalid @enderror" value="{{ old('procedure_code', $record->procedure_code) }}" required>
                        @error('procedure_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="procedure_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="procedure_name" name="procedure_name" class="form-control @error('procedure_name') is-invalid @enderror" value="{{ old('procedure_name', $record->procedure_name) }}" required>
                        @error('procedure_name')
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
            <a href="{{ route('admin.prescription.procedures.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
