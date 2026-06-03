@extends('admin.layouts.app')

@section('title', 'Edit Income Head')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Edit Income Head</h5>
        <a href="{{ route('admin.income-heads.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.income-heads.update', $incomeHead->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">Income Head Information</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $incomeHead->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mt-4">
                            <input type="checkbox" id="status" name="status" class="form-check-input" value="1" {{ old('status', $incomeHead->status) ? 'checked' : '' }}>
                            <label for="status" class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Income Head Detail</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="total_fee" class="form-label">Total Fee <span class="text-danger">*</span></label>
                        <input type="number" id="total_fee" name="total_fee" class="form-control @error('total_fee') is-invalid @enderror" value="{{ old('total_fee', $incomeHead->details->total_fee ?? $incomeHead->detail->total_fee ?? 0) }}" step="0.01" min="0" required>
                        @error('total_fee')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="doctor_share" class="form-label">Doctor Share <span class="text-danger">*</span></label>
                        <input type="number" id="doctor_share" name="doctor_share" class="form-control @error('doctor_share') is-invalid @enderror" value="{{ old('doctor_share', $incomeHead->details->doctor_share ?? $incomeHead->detail->doctor_share ?? 0) }}" step="0.01" min="0" required>
                        @error('doctor_share')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="hospital_share" class="form-label">Hospital Share <span class="text-danger">*</span></label>
                        <input type="number" id="hospital_share" name="hospital_share" class="form-control @error('hospital_share') is-invalid @enderror" value="{{ old('hospital_share', $incomeHead->details->hospital_share ?? $incomeHead->detail->hospital_share ?? 0) }}" step="0.01" min="0" required>
                        @error('hospital_share')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Doctor Share + Hospital Share must equal Total Fee
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update
            </button>
            <a href="{{ route('admin.income-heads.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#total_fee, #doctor_share, #hospital_share').on('input', function () {
                var total = parseFloat($('#total_fee').val()) || 0;
                var doctor = parseFloat($('#doctor_share').val()) || 0;
                var hospital = parseFloat($('#hospital_share').val()) || 0;
                var sum = doctor + hospital;
                if (total > 0 && Math.abs(sum - total) > 0.01) {
                    $('#shareMismatch').removeClass('d-none');
                } else {
                    $('#shareMismatch').addClass('d-none');
                }
            });
        });
    </script>
@endpush
