@extends('admin.layouts.app')

@section('title', 'Edit Investigation')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Investigation</h5>
        <a href="{{ route('admin.prescription.investigations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.investigations.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Investigation Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="investigation_code" class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" id="investigation_code" name="investigation_code" class="form-control @error('investigation_code') is-invalid @enderror" value="{{ old('investigation_code', $record->investigation_code) }}" required>
                        @error('investigation_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="investigation_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="investigation_name" name="investigation_name" class="form-control @error('investigation_name') is-invalid @enderror" value="{{ old('investigation_name', $record->investigation_name) }}" required>
                        @error('investigation_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" id="category" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $record->category) }}">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mt-4">
                            <input type="checkbox" id="status" name="status" class="form-check-input" value="1" {{ old('status', $record->status) ? 'checked' : '' }}>
                            <label for="status" class="form-check-label">Active</label>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea id="remarks" name="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3">{{ old('remarks', $record->remarks) }}</textarea>
                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update
            </button>
            <a href="{{ route('admin.prescription.investigations.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
