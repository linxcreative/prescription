@extends('admin.layouts.app')

@section('title', 'Income Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Income Report</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Income</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.income') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="month" class="form-label">Month</label>
                    <select id="month" name="month" class="form-select">
                        <option value="">All Months</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" @selected(request('month') == $m)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Year</label>
                    <select id="year" name="year" class="form-select">
                        <option value="">All Years</option>
                        @foreach (range(date('Y'), date('Y') - 5) as $y)
                            <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Generate
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Income Report</span>
            <div>
                <button class="btn btn-success btn-sm" onclick="exportExcel()"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-danger btn-sm" onclick="exportPdf()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                <button class="btn btn-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Date</th>
                            <th>Income Head</th>
                            <th class="text-end">Total Amount</th>
                            <th class="text-end">Doctor Share</th>
                            <th class="text-end">Hospital Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incomes ?? [] as $key => $income)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $income->date ?? $income['date'] ?? 'N/A' }}</td>
                                <td>{{ $income->income_head ?? $income['income_head'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($income->total_amount ?? $income['total_amount'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($income->doctor_share ?? $income['doctor_share'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($income->hospital_share ?? $income['hospital_share'] ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No income records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total Income</td>
                            <td class="text-end">{{ number_format($totalAmount ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalDoctorShare ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalHospitalShare ?? 0, 2) }}</td>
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
                order: [[1, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });
        });

        function exportExcel() {
            var table = $('#dataTable').DataTable();
            table.button('.buttons-excel').trigger();
        }

        function exportPdf() {
            var table = $('#dataTable').DataTable();
            table.button('.buttons-pdf').trigger();
        }
    </script>
@endpush
