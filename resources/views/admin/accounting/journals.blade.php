@extends('admin.layouts.app')

@section('title', 'Journal Vouchers')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Journal Vouchers</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Journal Vouchers</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.accounting.journals') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="transaction_type" class="form-label">Transaction Type</label>
                    <select id="transaction_type" name="transaction_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="debit" {{ request('transaction_type') == 'debit' ? 'selected' : '' }}>Debit</option>
                        <option value="credit" {{ request('transaction_type') == 'credit' ? 'selected' : '' }}>Credit</option>
                        <option value="Payment" {{ request('transaction_type') == 'Payment' ? 'selected' : '' }}>Payment</option>
                        <option value="Receipt" {{ request('transaction_type') == 'Receipt' ? 'selected' : '' }}>Receipt</option>
                        <option value="Contra" {{ request('transaction_type') == 'Contra' ? 'selected' : '' }}>Contra</option>
                        <option value="Journal" {{ request('transaction_type') == 'Journal' ? 'selected' : '' }}>Journal</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable">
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
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($journalEntries ?? $journals ?? [] as $key => $entry)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $entry->date ? (is_string($entry->date) ? $entry->date : $entry->date->format('d M Y')) : 'N/A' }}</td>
                                <td>{{ $entry->voucher_no }}</td>
                                <td>{{ $entry->transaction_type ?? $entry->reference_type ?? 'N/A' }}</td>
                                <td>{{ $entry->accountHead->name ?? $entry->account_head ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($entry->debit ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($entry->credit ?? 0, 2) }}</td>
                                <td>{{ $entry->remarks ?? '' }}</td>
                                <td>{{ $entry->creator->name ?? $entry->created_by ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">No journal vouchers found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (($journalEntries ?? $journals ?? []) && count($journalEntries ?? $journals ?? []) > 0)
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="5" class="text-end">Total</td>
                                <td class="text-end text-danger">{{ number_format(collect($journalEntries ?? $journals ?? [])->sum('debit'), 2) }}</td>
                                <td class="text-end text-success">{{ number_format(collect($journalEntries ?? $journals ?? [])->sum('credit'), 2) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            @if (($journalEntries ?? $journals ?? []) && count($journalEntries ?? $journals ?? []) > 0)
                <div class="d-flex justify-content-center mt-3">
                    <div class="alert alert-info mb-0 py-2 px-4">
                        <i class="bi bi-check-circle"></i>
                        @if (abs(collect($journalEntries ?? $journals ?? [])->sum('debit') - collect($journalEntries ?? $journals ?? [])->sum('credit')) < 0.01)
                            <strong>Balanced:</strong> Total Debit equals Total Credit
                        @else
                            <strong>Unbalanced:</strong> Difference of
                            {{ number_format(abs(collect($journalEntries ?? $journals ?? [])->sum('debit') - collect($journalEntries ?? $journals ?? [])->sum('credit')), 2) }}
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'asc']]
            });
        });
    </script>
@endpush
