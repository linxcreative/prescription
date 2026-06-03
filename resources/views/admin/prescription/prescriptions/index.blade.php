@extends('admin.layouts.app')

@section('title', 'Prescriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Prescriptions</h5>
    <a href="{{ route('admin.prescription.prescriptions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Prescription
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.prescription.prescriptions.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Doctor</label>
                <select name="doctor_id" class="form-select">
                    <option value="">All Doctors</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Diagnosis</label>
                <select name="diagnosis_id" class="form-select">
                    <option value="">All Diagnoses</option>
                    @foreach ($diagnoses as $diagnosis)
                        <option value="{{ $diagnosis->id }}" {{ request('diagnosis_id') == $diagnosis->id ? 'selected' : '' }}>{{ $diagnosis->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Prescription No, Patient, Mobile..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                <a href="{{ route('admin.prescription.prescriptions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="prescriptionsTable">
                <thead>
                    <tr>
                        <th>SL#</th>
                        <th>Prescription No</th>
                        <th>Date</th>
                        <th>Patient Name</th>
                        <th>Mobile</th>
                        <th>Doctor</th>
                        <th>Diagnoses</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prescriptions as $key => $prescription)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $prescription->prescription_no }}</td>
                            <td data-order="{{ $prescription->prescription_date ? $prescription->prescription_date->format('Y-m-d') : '' }}">
                                {{ $prescription->prescription_date ? $prescription->prescription_date->format('d M Y') : '' }}
                            </td>
                            <td>{{ $prescription->patient_name }}</td>
                            <td>{{ $prescription->mobile }}</td>
                            <td>{{ $prescription->doctor->name ?? 'N/A' }}</td>
                            <td>
                                @if ($prescription->diagnoses->count() > 0)
                                    {{ $prescription->diagnoses->pluck('name')->implode(', ') }}
                                @else
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.prescription.prescriptions.show', $prescription) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.prescription.prescriptions.edit', $prescription) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.prescription.prescriptions.print', $prescription) }}" class="btn btn-sm btn-secondary" title="Print" target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete({{ $prescription->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $prescription->id }}" action="{{ route('admin.prescription.prescriptions.destroy', $prescription) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">No prescriptions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#prescriptionsTable').DataTable({
            pageLength: 10,
            language: { emptyTable: 'No data available' },
            order: [[2, 'desc']],
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'csv', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'print', className: 'btn btn-sm btn-outline-secondary' }
            ]
        });
        $('#prescriptionsTable_wrapper .dataTables_filter input').attr('placeholder', 'Search table...');
    });

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this prescription?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
