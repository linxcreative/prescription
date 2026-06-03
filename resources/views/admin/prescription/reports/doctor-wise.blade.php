@extends('admin.layouts.app')

@section('title', 'Doctor-wise Prescription Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Doctor-wise Prescription Report</h5>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.prescription.reports.doctor-wise') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date', date('Y-m-d', strtotime('-30 days'))) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date', date('Y-m-d')) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.prescription.reports.doctor-wise') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Doctor-wise Prescription Count</span>
        <span class="badge bg-primary fs-6">{{ $reportData->sum('total') }} Total</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>SL#</th>
                        <th>Doctor Name</th>
                        <th>Doctor Specialization</th>
                        <th class="text-center">Prescription Count</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reportData as $key => $row)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $row->doctor_name }}</td>
                            <td>{{ $row->doctor_specialization ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info fs-6">{{ $row->total }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">No data found for the selected period</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
