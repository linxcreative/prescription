@extends('admin.layouts.app')

@section('title', 'Daily Prescription Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Daily Prescription Report</h5>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.prescription.reports.daily') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ request('date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Doctor</label>
                <select name="doctor_id" class="form-select">
                    <option value="">All Doctors</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.prescription.reports.daily') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Prescriptions for <strong>{{ request('date', date('Y-m-d')) }}</strong></span>
        <span class="badge bg-primary fs-6">{{ $prescriptions->total() }} Total</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>SL#</th>
                        <th>Prescription No</th>
                        <th>Patient Name</th>
                        <th>Mobile</th>
                        <th>Doctor</th>
                        <th>Diagnoses</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prescriptions as $key => $prescription)
                        <tr>
                            <td>{{ $prescriptions->firstItem() + $key }}</td>
                            <td>{{ $prescription->prescription_no }}</td>
                            <td>{{ $prescription->patient_name }}</td>
                            <td>{{ $prescription->mobile }}</td>
                            <td>{{ $prescription->doctor->name ?? 'N/A' }}</td>
                            <td>
                                @if ($prescription->diagnoses->count() > 0)
                                    {{ $prescription->diagnoses->pluck('name')->implode(', ') }}
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No prescriptions found for this date</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($prescriptions->hasPages())
    <div class="card-footer">
        {{ $prescriptions->links() }}
    </div>
    @endif
</div>
@endsection
