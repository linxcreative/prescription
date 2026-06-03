@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Income</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.income') }}" class="row g-3">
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

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Income Report</h5>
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
                                    <th>Date</th>
                                    <th>Income Head</th>
                                    <th class="text-end">Total Amount</th>
                                    <th class="text-end">Hospital Share</th>
                                    <th class="text-end">Doctor Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomes ?? [] as $income)
                                    <tr>
                                        <td>{{ $income->date ?? $income['date'] ?? 'N/A' }}</td>
                                        <td>{{ $income->income_head ?? $income['income_head'] ?? 'N/A' }}</td>
                                        <td class="text-end">{{ number_format($income->total_amount ?? $income['total_amount'] ?? 0, 2) }}</td>
                                        <td class="text-end">{{ number_format($income->hospital_share ?? $income['hospital_share'] ?? 0, 2) }}</td>
                                        <td class="text-end">{{ number_format($income->doctor_share ?? $income['doctor_share'] ?? 0, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No income records found for the selected date range</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="2" class="text-end">Total</td>
                                    <td class="text-end">{{ number_format($totalAmount ?? 0, 2) }}</td>
                                    <td class="text-end">{{ number_format($totalHospitalShare ?? 0, 2) }}</td>
                                    <td class="text-end">{{ number_format($totalDoctorShare ?? 0, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Income Chart</h5>
                </div>
                <div class="card-body">
                    <div id="incomeChart"></div>
                </div>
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
                order: [[0, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });

            @if (!empty($chartLabels) && !empty($chartData))
                var options = {
                    chart: { type: 'bar', height: 300 },
                    series: [{
                        name: 'Income',
                        data: @json($chartData)
                    }],
                    xaxis: {
                        categories: @json($chartLabels)
                    },
                    colors: ['#198754'],
                    plotOptions: {
                        bar: { columnWidth: '60%' }
                    }
                };
                new ApexCharts(document.querySelector('#incomeChart'), options).render();
            @endif
        });
    </script>
@endpush
