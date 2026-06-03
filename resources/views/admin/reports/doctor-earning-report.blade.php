@extends('admin.layouts.app')

@section('title', 'Doctor Earning Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Doctor Earning Report</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Doctor Earnings</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.doctor-earnings') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select id="doctor_id" name="doctor_id" class="form-select select2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                                {{ $doctor->name ?? $doctor->doctor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Doctor Earnings</span>
            <div>
                <button class="btn btn-success btn-sm" onclick="exportExcel()"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Doctor Name</th>
                            <th class="text-end">Appointments</th>
                            <th class="text-end">Total Fee</th>
                            <th class="text-end">Doctor Amount</th>
                            <th class="text-end">Hospital Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($earnings ?? [] as $key => $earning)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $earning->doctor_name ?? $earning['doctor_name'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ $earning->appointments ?? $earning['appointments'] ?? 0 }}</td>
                                <td class="text-end">{{ number_format($earning->total_fee ?? $earning['total_fee'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($earning->doctor_share ?? $earning['doctor_share'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($earning->hospital_share ?? $earning['hospital_share'] ?? 0, 2) }}</td>
                                <td>
                                    @php
                                        $status = $earning->payment_status ?? $earning['payment_status'] ?? 'Unpaid';
                                        $badgeClass = $status === 'Paid' ? 'success' : 'danger';
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $status === 'Paid' ? 'Paid' : 'Unpaid' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No earnings records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="2" class="text-end">Total</td>
                            <td class="text-end">{{ $totalAppointments ?? 0 }}</td>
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

        function exportExcel() {
            var table = $('#dataTable').DataTable();
            table.button('.buttons-excel').trigger();
        }
    </script>
@endpush
