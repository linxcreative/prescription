@extends('admin.layouts.app')

@section('title', 'Journal Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Journal Report</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Journal</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.journals') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="voucher_type" class="form-label">Voucher Type</label>
                    <select id="voucher_type" name="voucher_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="Payment" @selected(request('voucher_type') == 'Payment')>Payment</option>
                        <option value="Receipt" @selected(request('voucher_type') == 'Receipt')>Receipt</option>
                        <option value="Contra" @selected(request('voucher_type') == 'Contra')>Contra</option>
                        <option value="Journal" @selected(request('voucher_type') == 'Journal')>Journal</option>
                        <option value="Sales" @selected(request('voucher_type') == 'Sales')>Sales</option>
                        <option value="Purchase" @selected(request('voucher_type') == 'Purchase')>Purchase</option>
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
            <span>Journal Report</span>
            <div>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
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
                            <th>Voucher No</th>
                            <th>Transaction Type</th>
                            <th>Account Head</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($journals ?? [] as $key => $journal)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $journal->date ?? $journal['date'] ?? 'N/A' }}</td>
                                <td>{{ $journal->voucher_no ?? $journal['voucher_no'] ?? 'N/A' }}</td>
                                <td>{{ $journal->transaction_type ?? $journal['transaction_type'] ?? ($journal->reference_type ?? 'N/A') }}</td>
                                <td>{{ $journal->account_head ?? $journal['account_head'] ?? ($journal->accountHead->name ?? 'N/A') }}</td>
                                <td class="text-end">{{ number_format($journal->debit ?? $journal['debit'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($journal->credit ?? $journal['credit'] ?? 0, 2) }}</td>
                                <td>{{ $journal->remarks ?? $journal['remarks'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">No journal entries found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="5" class="text-end">Total</td>
                            <td class="text-end">{{ number_format($totalDebit ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalCredit ?? 0, 2) }}</td>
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
                order: [[1, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });
        });
    </script>
@endpush
