@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Expenses</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.expense') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Expense Head</label>
                    <select name="expense_head_id" class="form-select">
                        <option value="">All Heads</option>
                        @foreach ($expenseHeads ?? [] as $head)
                            <option value="{{ $head->id }}" @selected(request('expense_head_id') == $head->id)>
                                {{ $head->name ?? $head->head_name }}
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
            <h5 class="card-title mb-0">Expense Report</h5>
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
                            <th>Expense No</th>
                            <th>Head</th>
                            <th class="text-end">Amount</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses ?? [] as $expense)
                            <tr>
                                <td>{{ $expense->date ?? $expense['date'] ?? 'N/A' }}</td>
                                <td>{{ $expense->expense_no ?? $expense['expense_no'] ?? 'N/A' }}</td>
                                <td>{{ $expense->head_name ?? $expense['head_name'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($expense->amount ?? $expense['amount'] ?? 0, 2) }}</td>
                                <td>{{ $expense->remarks ?? $expense['remarks'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No expense records found for the selected filters</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total</td>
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
        });
    </script>
@endpush
