@extends('admin.layouts.app')

@section('title', 'Journal')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Journal</h5>
        <a href="{{ route('admin.journal.cash-book') }}" class="btn btn-info">
            <i class="bi bi-book"></i> Cash Book
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.journal.index') }}" class="row g-3">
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
                        <option value="">All</option>
                        <option value="debit" {{ request('transaction_type') == 'debit' ? 'selected' : '' }}>Debit</option>
                        <option value="credit" {{ request('transaction_type') == 'credit' ? 'selected' : '' }}>Credit</option>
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
                            <th>Account Head</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Reference Type</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($journalEntries as $key => $entry)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $entry->date ? $entry->date->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $entry->voucher_no }}</td>
                                <td>{{ $entry->accountHead->name ?? 'N/A' }}</td>
                                <td>{{ number_format($entry->debit ?? 0, 2) }}</td>
                                <td>{{ number_format($entry->credit ?? 0, 2) }}</td>
                                <td>{{ $entry->reference_type ?? '' }}</td>
                                <td>{{ $entry->remarks ?? '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">No journal entries found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($journalEntries->count() > 0)
                <div class="d-flex justify-content-end gap-4 mt-3">
                    <h6>Total Debit: <span class="text-danger">{{ number_format($journalEntries->sum('debit'), 2) }}</span></h6>
                    <h6>Total Credit: <span class="text-success">{{ number_format($journalEntries->sum('credit'), 2) }}</span></h6>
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
