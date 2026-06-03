@extends('admin.layouts.app')

@section('title', 'Edit Advice')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Advice</h5>
        <a href="{{ route('admin.prescription.advices.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.prescription.advices.update', $record->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">Advice Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="advice_text" class="form-label">Advice <span class="text-danger">*</span></label>
                        <textarea id="advice_text" name="advice_text" class="form-control @error('advice_text') is-invalid @enderror" rows="3" required>{{ old('advice_text', $record->advice_text) }}</textarea>
                        @error('advice_text')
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
            <a href="{{ route('admin.prescription.advices.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection
