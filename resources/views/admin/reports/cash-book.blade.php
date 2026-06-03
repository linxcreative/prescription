@extends('admin.layouts.app')

@section('title', 'Cash Book')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Cash Book</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Cash Book</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.cash-book') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <form method="POST" action="{{ route('admin.reports.cash-book.update-opening') }}" class="row g-2">
                        @csrf
                        <div class="col-8">
                            <label for="opening_balance" class="form-label">Opening Balance</label>
                            <input type="number" id="opening_balance" name="opening_balance" class="form-control" step="0.01" value="{{ number_format($openingBalance ?? 0, 2) }}">
                        </div>
                        <div class="col-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-8">
                    <div class="d-flex justify-content-end gap-4">
                        <div class="text-center">
                            <small class="text-muted d-block">Total Debit</small>
                            <span class="fw-bold text-danger fs-5">{{ number_format($totalDebit ?? 0, 2) }}</span>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block">Total Credit</small>
                            <span class="fw-bold text-success fs-5">{{ number_format($totalCredit ?? 0, 2) }}</span>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block">Closing Balance</small>
                            <span class="fw-bold text-primary fs-5">{{ number_format($closingBalance ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Cash Book Details</span>
            <div>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</button>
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
                            <th>Particulars</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th class="text-end">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries ?? [] as $key => $entry)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $entry->date ?? $entry['date'] ?? 'N/A' }}</td>
                                <td>{{ $entry->voucher_no ?? $entry['voucher_no'] ?? 'N/A' }}</td>
                                <td>{{ $entry->particulars ?? $entry['particulars'] ?? ($entry->account_head ?? $entry['account_head'] ?? 'N/A') }}</td>
                                <td class="text-end">{{ number_format($entry->debit ?? $entry['debit'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($entry->credit ?? $entry['credit'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($entry->balance ?? $entry['balance'] ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">No entries found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end">Total</td>
                            <td class="text-end">{{ number_format($totalDebit ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($totalCredit ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($closingBalance ?? 0, 2) }}</td>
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
                paging: true
            });
        });
    </script>
@endpush
