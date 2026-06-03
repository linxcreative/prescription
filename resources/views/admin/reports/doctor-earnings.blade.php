@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Doctor Earnings</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.doctor-earnings') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select select2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                                {{ $doctor->name ?? $doctor->doctor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Doctor Earnings Report</h5>
            <div>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th class="text-end">Total Fee</th>
                            <th class="text-end">Doctor Share</th>
                            <th class="text-end">Hospital Share</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($earnings ?? [] as $earning)
                            <tr>
                                <td>{{ $earning->doctor_name ?? $earning['doctor_name'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($earning->total_fee ?? $earning['total_fee'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($earning->doctor_share ?? $earning['doctor_share'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($earning->hospital_share ?? $earning['hospital_share'] ?? 0, 2) }}</td>
                                <td>
                                    @php
                                        $status = $earning->payment_status ?? $earning['payment_status'] ?? 'Unpaid';
                                        $badgeClass = $status === 'Paid' ? 'success' : 'danger';
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ $status === 'Paid' ? 'Paid' : 'Unpaid' }}
                                    </span>
                                    @if (($earning->due_amount ?? $earning['due_amount'] ?? 0) > 0)
                                        <br><small class="text-muted">Due: {{ number_format($earning['due_amount'] ?? 0, 2) }}</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No earnings records found for the selected filters</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td class="text-end">Total</td>
                            <td class="text-end">{{ number_format($totalFee ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalDoctorShare ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalHospitalShare ?? 0, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @if (($unpaidAmount ?? 0) > 0)
        <div class="alert alert-warning mt-3">
            <i class="bi bi-exclamation-triangle"></i>
            Total Unpaid / Payable Amount: <strong>{{ number_format($unpaidAmount, 2) }}</strong>
        </div>
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    @parent
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                order: [[0, 'asc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });
            $('.select2').select2({ width: '100%' });
        });
    </script>
@endpush
