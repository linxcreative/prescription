@extends('admin.layouts.app')

@section('title', 'Patients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Patients</h5>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#quickRegisterModal">
            <i class="bi bi-lightning"></i> Quick Register
        </button>
        <a href="{{ route('admin.patients.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Patient
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search by Mobile</label>
                <select id="mobileSearch" class="form-select" style="width:100%;"></select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-outline-secondary w-100" onclick="$('#mobileSearch').val(null).trigger('change');$('#patientsTable').DataTable().search('').draw();">
                    <i class="bi bi-x-circle"></i> Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="patientsTable">
                <thead>
                    <tr>
                        <th>SL#</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Reference</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $key => $patient)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $patient->patient_code }}</td>
                            <td>{{ $patient->name }}</td>
                            <td>{{ $patient->mobile }}</td>
                            <td>{{ $patient->age ?? 'N/A' }}</td>
                            <td>{{ $patient->gender ?? 'N/A' }}</td>
                            <td>{{ $patient->blood_group ?? 'N/A' }}</td>
                            <td>{{ $patient->reference ?? 'N/A' }}</td>
                            <td>
                                @if ($patient->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.patients.show', $patient->id) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete({{ $patient->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $patient->id }}" action="{{ route('admin.patients.destroy', $patient->id) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-3">No patients found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.patients._quick_register_modal')
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        var table = $('#patientsTable').DataTable({
            pageLength: 10,
            language: { emptyTable: 'No data available' },
            order: [[0, 'asc']],
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'csv', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'print', className: 'btn btn-sm btn-outline-secondary' }
            ]
        });

        $('#patientsTable_wrapper .dataTables_filter input').attr('placeholder', 'Search table...');

        $('#mobileSearch').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Type mobile number...',
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                url: '{{ route("admin.patients.search") }}',
                dataType: 'json',
                delay: 300,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (patient) {
                            return {
                                id: patient.mobile,
                                text: patient.name + ' (' + patient.mobile + ')'
                            };
                        })
                    };
                },
                cache: true
            }
        });

        $('#mobileSearch').on('change', function () {
            var val = $(this).val() || '';
            table.search(val).draw();
        });
    });

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this patient?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
