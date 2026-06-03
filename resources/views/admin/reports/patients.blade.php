@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Patients</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.patients') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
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
            <h5 class="card-title mb-0">Patients Report</h5>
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
                            <th>Patient Code</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th class="text-center">Total Appointments</th>
                            <th class="text-end">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patients ?? [] as $patient)
                            <tr>
                                <td>{{ $patient->patient_code ?? $patient['patient_code'] ?? 'N/A' }}</td>
                                <td>{{ $patient->name ?? $patient['name'] ?? 'N/A' }}</td>
                                <td>{{ $patient->mobile ?? $patient['mobile'] ?? 'N/A' }}</td>
                                <td class="text-center">{{ $patient->total_appointments ?? $patient['total_appointments'] ?? 0 }}</td>
                                <td class="text-end">{{ number_format($patient->total_amount ?? $patient['total_amount'] ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No patients found for the selected date range</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total</td>
                            <td class="text-center">{{ $totalAppointments ?? 0 }}</td>
                            <td class="text-end">{{ number_format($totalAmount ?? 0, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    @parent
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                order: [[1, 'asc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' },
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var total = api.column(4).data().reduce(function(a, b) {
                        return parseFloat(a) + parseFloat(b);
                    }, 0);
                    $(api.column(4).footer()).html('{{ number_format(0, 2) }}');
                }
            });
        });
    </script>
@endpush
