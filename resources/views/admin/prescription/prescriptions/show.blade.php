@extends('admin.layouts.app')

@section('title', 'Prescription Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Prescription Details</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.prescription.prescriptions.edit', $prescription) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.prescription.prescriptions.print', $prescription) }}" class="btn btn-secondary" target="_blank">
            <i class="bi bi-printer"></i> Print
        </a>
        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
            <i class="bi bi-trash"></i> Delete
        </button>
        <form id="delete-form" action="{{ route('admin.prescription.prescriptions.destroy', $prescription) }}" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>
        <a href="{{ route('admin.prescription.prescriptions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-2">
                <small class="text-muted d-block">Prescription No</small>
                <strong>{{ $prescription->prescription_no }}</strong>
            </div>
            <div class="col-md-3 mb-2">
                <small class="text-muted d-block">Date</small>
                <strong>{{ $prescription->prescription_date ? $prescription->prescription_date->format('d M Y') : '' }}</strong>
            </div>
            <div class="col-md-3 mb-2">
                <small class="text-muted d-block">Doctor</small>
                <strong>{{ $prescription->doctor->name ?? 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-2">
                <small class="text-muted d-block">Status</small>
                <span class="badge bg-success">Active</span>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-person"></i> Patient Information</div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-2">
                <small class="text-muted d-block">Name</small>
                <strong>{{ $prescription->patient_name }}</strong>
            </div>
            <div class="col-md-2 mb-2">
                <small class="text-muted d-block">Age</small>
                <strong>{{ $prescription->age }}</strong>
            </div>
            <div class="col-md-2 mb-2">
                <small class="text-muted d-block">Gender</small>
                <strong>{{ $prescription->gender }}</strong>
            </div>
            <div class="col-md-2 mb-2">
                <small class="text-muted d-block">Mobile</small>
                <strong>{{ $prescription->mobile }}</strong>
            </div>
            <div class="col-12 mb-2">
                <small class="text-muted d-block">Address</small>
                <strong>{{ $prescription->address ?? 'N/A' }}</strong>
            </div>
        </div>
    </div>
</div>

@if ($prescription->va_od_unaided || $prescription->va_od_corrected || $prescription->va_os_unaided || $prescription->va_os_corrected ||
      $prescription->refraction_od_sph || $prescription->refraction_od_cyl || $prescription->refraction_od_axis || $prescription->refraction_od_add ||
      $prescription->refraction_os_sph || $prescription->refraction_os_cyl || $prescription->refraction_os_axis || $prescription->refraction_os_add ||
      $prescription->iop_right || $prescription->iop_left || $prescription->slit_lamp_findings || $prescription->fundus_findings)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-eye"></i> Eye Examination</div>
    <div class="card-body">
        @if ($prescription->va_od_unaided || $prescription->va_od_corrected || $prescription->va_os_unaided || $prescription->va_os_corrected)
        <h6 class="fw-semibold">Visual Acuity</h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" style="width:auto;">
                <thead><tr><th></th><th>OD</th><th>OS</th></tr></thead>
                <tbody>
                    <tr><td>Unaided</td><td>{{ $prescription->va_od_unaided ?? '--' }}</td><td>{{ $prescription->va_os_unaided ?? '--' }}</td></tr>
                    <tr><td>Corrected</td><td>{{ $prescription->va_od_corrected ?? '--' }}</td><td>{{ $prescription->va_os_corrected ?? '--' }}</td></tr>
                </tbody>
            </table>
        </div>
        @endif

        @if ($prescription->refraction_od_sph || $prescription->refraction_od_cyl || $prescription->refraction_od_axis || $prescription->refraction_od_add)
        <h6 class="fw-semibold">Refraction OD</h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" style="width:auto;">
                <thead><tr><th>SPH</th><th>CYL</th><th>AXIS</th><th>ADD</th></tr></thead>
                <tbody>
                    <tr>
                        <td>{{ $prescription->refraction_od_sph ?? '--' }}</td>
                        <td>{{ $prescription->refraction_od_cyl ?? '--' }}</td>
                        <td>{{ $prescription->refraction_od_axis ?? '--' }}</td>
                        <td>{{ $prescription->refraction_od_add ?? '--' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if ($prescription->refraction_os_sph || $prescription->refraction_os_cyl || $prescription->refraction_os_axis || $prescription->refraction_os_add)
        <h6 class="fw-semibold">Refraction OS</h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" style="width:auto;">
                <thead><tr><th>SPH</th><th>CYL</th><th>AXIS</th><th>ADD</th></tr></thead>
                <tbody>
                    <tr>
                        <td>{{ $prescription->refraction_os_sph ?? '--' }}</td>
                        <td>{{ $prescription->refraction_os_cyl ?? '--' }}</td>
                        <td>{{ $prescription->refraction_os_axis ?? '--' }}</td>
                        <td>{{ $prescription->refraction_os_add ?? '--' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if ($prescription->iop_right || $prescription->iop_left)
        <h6 class="fw-semibold">IOP</h6>
        <div class="table-responsive mb-3">
            <table class="table table-bordered table-sm" style="width:auto;">
                <thead><tr><th>Right Eye</th><th>Left Eye</th></tr></thead>
                <tbody>
                    <tr>
                        <td>{{ $prescription->iop_right ?? '--' }}</td>
                        <td>{{ $prescription->iop_left ?? '--' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if ($prescription->slit_lamp_findings)
        <div class="mb-2">
            <small class="text-muted d-block">Slit Lamp Findings</small>
            <p class="mb-0">{{ $prescription->slit_lamp_findings }}</p>
        </div>
        @endif

        @if ($prescription->fundus_findings)
        <div class="mb-2">
            <small class="text-muted d-block">Fundus Findings</small>
            <p class="mb-0">{{ $prescription->fundus_findings }}</p>
        </div>
        @endif
    </div>
</div>
@endif

@if ($prescription->diagnoses->count() > 0)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-bookmark-check"></i> Diagnoses</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach ($prescription->diagnoses as $diagnosis)
                <li class="list-group-item px-0">{{ $diagnosis->name }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@if ($prescription->investigations->count() > 0)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-search"></i> Investigations</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach ($prescription->investigations as $investigation)
                <li class="list-group-item px-0">{{ $investigation->name }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@if ($prescription->procedures->count() > 0)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-activity"></i> Procedures</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach ($prescription->procedures as $procedure)
                <li class="list-group-item px-0">{{ $procedure->name }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@if ($prescription->medicines->count() > 0)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-capsule"></i> Medicines</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Eye</th>
                        <th>Medicine</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Duration</th>
                        <th>Instruction</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($prescription->medicines as $medicine)
                        <tr>
                            <td>{{ $medicine->pivot->eye ?? '--' }}</td>
                            <td>{{ $medicine->brand_name }} ({{ $medicine->generic_name }})</td>
                            <td>{{ $medicine->pivot->dosage ?? '--' }}</td>
                            <td>{{ $medicine->pivot->frequency ?? '--' }}</td>
                            <td>{{ $medicine->pivot->duration ?? '--' }}</td>
                            <td>{{ $medicine->pivot->instruction ?? '--' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@if ($prescription->advices->count() > 0)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-chat-dots"></i> Advices</div>
    <div class="card-body">
        <ul class="list-group list-group-flush">
            @foreach ($prescription->advices as $advice)
                <li class="list-group-item px-0">{{ $advice->name }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

@if ($prescription->clinical_note || $prescription->followup_date)
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-calendar-plus"></i> Follow Up & Notes</div>
    <div class="card-body">
        <div class="row">
            @if ($prescription->followup_date)
            <div class="col-md-4 mb-2">
                <small class="text-muted d-block">Follow Up Date</small>
                <strong>{{ $prescription->followup_date->format('d M Y') }}</strong>
            </div>
            @endif
            @if ($prescription->clinical_note)
            <div class="col-12 mb-2">
                <small class="text-muted d-block">Clinical Note</small>
                <p class="mb-0">{{ $prescription->clinical_note }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function confirmDelete() {
        if (confirm('Are you sure you want to delete this prescription?')) {
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endpush
