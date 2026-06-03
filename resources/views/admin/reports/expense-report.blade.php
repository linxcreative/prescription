@extends('admin.layouts.app')

@section('title', 'Expense Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Expense Report</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Expenses</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.expense') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="expense_head_id" class="form-label">Expense Head</label>
                    <select id="expense_head_id" name="expense_head_id" class="form-select select2">
                        <option value="">All Heads</option>
                        @foreach ($expenseHeads ?? [] as $head)
                            <option value="{{ $head->id }}" @selected(request('expense_head_id') == $head->id)>
                                {{ $head->name ?? $head->head_name }}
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
            <span>Expense Report</span>
            <div>
                <button class="btn btn-success btn-sm" onclick="window.open('data:application/vnd.ms-excel,' + encodeURIComponent($('#dataTable').parent().html()))"><i class="bi bi-file-earmark-excel"></i> Excel</button>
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
                            <th>Expense No</th>
                            <th>Head</th>
                            <th class="text-end">Amount</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses ?? [] as $key => $expense)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $expense->date ?? $expense['date'] ?? 'N/A' }}</td>
                                <td>{{ $expense->expense_no ?? $expense['expense_no'] ?? 'N/A' }}</td>
                                <td>{{ $expense->head_name ?? $expense['head_name'] ?? ($expense->expenseHead->name ?? 'N/A') }}</td>
                                <td class="text-end">{{ number_format($expense->amount ?? $expense['amount'] ?? 0, 2) }}</td>
                                <td>{{ $expense->remarks ?? $expense['remarks'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No expense records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">Total Expense</td>
                            <td class="text-end">{{ number_format($totalAmount ?? 0, 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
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
                order: [[1, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });
            $('.select2').select2({ width: '100%' });
        });
    </script>
@endpush
