@extends('admin.layouts.app')

@section('title', 'Income Head Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Income Head Details</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.income-heads.edit', $incomeHead->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.income-heads.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">Income Head Information</div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th class="ps-0">Name</th>
                            <td class="pe-0">{{ $incomeHead->name }}</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Status</th>
                            <td class="pe-0">
                                @if ($incomeHead->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="ps-0">Created</th>
                            <td class="pe-0">{{ $incomeHead->created_at ? $incomeHead->created_at->format('d M Y') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Fee Details</span>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal">
                        <i class="bi bi-plus-lg"></i> Add New Detail
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="detailsTable">
                            <thead>
                                <tr>
                                    <th>SL#</th>
                                    <th>Total Fee</th>
                                    <th>Doctor Share</th>
                                    <th>Hospital Share</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($incomeHead->details ?? $incomeHead->detail ?? [] as $key => $detail)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ number_format($detail->total_fee, 2) }}</td>
                                        <td>{{ number_format($detail->doctor_share, 2) }}</td>
                                        <td>{{ number_format($detail->hospital_share, 2) }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" onclick="editDetail({{ $detail->id }}, '{{ $detail->total_fee }}', '{{ $detail->doctor_share }}', '{{ $detail->hospital_share }}')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDeleteDetail({{ $detail->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                            <form id="delete-detail-form-{{ $detail->id }}" action="{{ route('admin.income-heads.details.destroy', [$incomeHead->id, $detail->id]) }}" method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">No fee details found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="detailForm" method="POST" action="{{ route('admin.income-heads.details.store', $incomeHead->id) }}">
                    @csrf
                    <input type="hidden" id="detail_id" name="detail_id">
                    <input type="hidden" id="_method" name="_method" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalTitle">Add Fee Detail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="total_fee" class="form-label">Total Fee <span class="text-danger">*</span></label>
                            <input type="number" id="total_fee" name="total_fee" class="form-control" step="0.01" min="0" required>
                            <div class="invalid-feedback" id="total_fee_error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="doctor_share" class="form-label">Doctor Share <span class="text-danger">*</span></label>
                            <input type="number" id="doctor_share" name="doctor_share" class="form-control" step="0.01" min="0" required>
                            <div class="invalid-feedback" id="doctor_share_error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="hospital_share" class="form-label">Hospital Share <span class="text-danger">*</span></label>
                            <input type="number" id="hospital_share" name="hospital_share" class="form-control" step="0.01" min="0" required>
                            <div class="invalid-feedback" id="hospital_share_error"></div>
                        </div>
                        <div class="alert alert-info mb-0" id="validationMessage">
                            <i class="bi bi-info-circle"></i> Doctor Share + Hospital Share must equal Total Fee
                        </div>
                        <div class="alert alert-danger mb-0 mt-2 d-none" id="shareMismatch">
                            <i class="bi bi-exclamation-triangle"></i> Doctor Share + Hospital Share does not equal Total Fee
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveDetailBtn">
                            <i class="bi bi-check-lg"></i> Save
                        </button>
                    </div>
                </form>
            </div>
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
            $('#detailsTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'asc']]
            });

            $('#total_fee, #doctor_share, #hospital_share').on('input', function () {
                validateShares();
            });

            $('#detailForm').on('submit', function (e) {
                if (!validateShares()) {
                    e.preventDefault();
                    return false;
                }
            });
        });

        function validateShares() {
            var total = parseFloat($('#total_fee').val()) || 0;
            var doctor = parseFloat($('#doctor_share').val()) || 0;
            var hospital = parseFloat($('#hospital_share').val()) || 0;
            var sum = doctor + hospital;

            if (total > 0 && Math.abs(sum - total) > 0.01) {
                $('#shareMismatch').removeClass('d-none');
                return false;
            }
            $('#shareMismatch').addClass('d-none');
            return true;
        }

        function editDetail(id, totalFee, doctorShare, hospitalShare) {
            $('#detailModalTitle').text('Edit Fee Detail');
            $('#detailForm').attr('action', '{{ route("admin.income-heads.details.store", $incomeHead->id) }}');
            $('#detail_id').val(id);
            $('#_method').val('PUT');
            $('#total_fee').val(totalFee);
            $('#doctor_share').val(doctorShare);
            $('#hospital_share').val(hospitalShare);
            $('#shareMismatch').addClass('d-none');
            $('#detailModal').modal('show');
        }

        function confirmDeleteDetail(id) {
            if (confirm('Are you sure you want to delete this fee detail?')) {
                document.getElementById('delete-detail-form-' + id).submit();
            }
        }

        $('#detailModal').on('hidden.bs.modal', function () {
            $('#detailForm')[0].reset();
            $('#detail_id').val('');
            $('#_method').val('POST');
            $('#detailModalTitle').text('Add Fee Detail');
            $('#shareMismatch').addClass('d-none');
            $('.is-invalid').removeClass('is-invalid');
        });
    </script>
@endpush
