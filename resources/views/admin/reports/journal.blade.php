@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Journal</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.journal') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Voucher Type</label>
                    <select name="voucher_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="Payment" @selected(request('voucher_type') == 'Payment')>Payment</option>
                        <option value="Receipt" @selected(request('voucher_type') == 'Receipt')>Receipt</option>
                        <option value="Contra" @selected(request('voucher_type') == 'Contra')>Contra</option>
                        <option value="Journal" @selected(request('voucher_type') == 'Journal')>Journal</option>
                        <option value="Sales" @selected(request('voucher_type') == 'Sales')>Sales</option>
                        <option value="Purchase" @selected(request('voucher_type') == 'Purchase')>Purchase</option>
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
            <h5 class="card-title mb-0">Journal Report</h5>
            <div>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                <button class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Voucher No</th>
                            <th>Account Head</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th>Reference</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($journals ?? [] as $journal)
                            <tr>
                                <td>{{ $journal->date ?? $journal['date'] ?? 'N/A' }}</td>
                                <td>{{ $journal->voucher_no ?? $journal['voucher_no'] ?? 'N/A' }}</td>
                                <td>{{ $journal->account_head ?? $journal['account_head'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($journal->debit ?? $journal['debit'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($journal->credit ?? $journal['credit'] ?? 0, 2) }}</td>
                                <td>{{ $journal->reference ?? $journal['reference'] ?? '' }}</td>
                                <td>{{ $journal->remarks ?? $journal['remarks'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No journal entries found for the selected filters</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="2" class="text-end">Total</td>
                            <td></td>
                            <td class="text-end">{{ number_format($totalDebit ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalCredit ?? 0, 2) }}</td>
                            <td colspan="2"></td>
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
