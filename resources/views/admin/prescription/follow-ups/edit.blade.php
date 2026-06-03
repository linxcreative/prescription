@extends('admin.layouts.app')

@section('title', 'Edit Follow Up')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Follow Up</h5>
        <a href="{{ route('admin.prescription.follow-ups.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.follow-ups.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Follow Up Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="followup_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="followup_name" name="followup_name" class="form-control @error('followup_name') is-invalid @enderror" value="{{ old('followup_name', $record->followup_name) }}" required>
                        @error('followup_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="days" class="form-label">Days <span class="text-danger">*</span></label>
                        <input type="number" id="days" name="days" class="form-control @error('days') is-invalid @enderror" value="{{ old('days', $record->days) }}" min="1" required>
                        @error('days')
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
            <a href="{{ route('admin.prescription.follow-ups.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
