@extends('admin.layouts.app')

@section('title', 'Edit Prescription')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Edit Prescription - {{ $prescription->prescription_no }}</h5>
    <a href="{{ route('admin.prescription.prescriptions.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<form action="{{ route('admin.prescription.prescriptions.update', $prescription) }}" method="POST" id="prescriptionForm">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Prescription Date <span class="text-danger">*</span></label>
            <input type="date" name="prescription_date" class="form-control @error('prescription_date') is-invalid @enderror" value="{{ old('prescription_date', $prescription->prescription_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
            @error('prescription_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
                <option value="">Select Doctor</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ old('doctor_id', $prescription->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
            @error('doctor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Prescription No</label>
            <input type="text" class="form-control" value="{{ $prescription->prescription_no }}" readonly>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-person"></i> Patient Information
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Patient Name <span class="text-danger">*</span></label>
                    <input type="text" name="patient_name" class="form-control @error('patient_name') is-invalid @enderror" value="{{ old('patient_name', $prescription->patient_name) }}" required>
                    @error('patient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Age <span class="text-danger">*</span></label>
                    <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $prescription->age) }}" required>
                    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="">Select</option>
                        <option value="Male" {{ old('gender', $prescription->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $prescription->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender', $prescription->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Mobile <span class="text-danger">*</span></label>
                    <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile', $prescription->mobile) }}" required>
                    @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address', $prescription->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header" data-bs-toggle="collapse" data-bs-target="#eyeExamCollapse" style="cursor:pointer;">
            <i class="bi bi-eye"></i> Eye Examination <i class="bi bi-chevron-down float-end"></i>
        </div>
        <div class="collapse show" id="eyeExamCollapse">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Visual Acuity</h6>
                <div class="row mb-4">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">VA OD Unaided</label>
                        <input type="text" name="va_od_unaided" class="form-control" value="{{ old('va_od_unaided', $prescription->va_od_unaided) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">VA OD Corrected</label>
                        <input type="text" name="va_od_corrected" class="form-control" value="{{ old('va_od_corrected', $prescription->va_od_corrected) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">VA OS Unaided</label>
                        <input type="text" name="va_os_unaided" class="form-control" value="{{ old('va_os_unaided', $prescription->va_os_unaided) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">VA OS Corrected</label>
                        <input type="text" name="va_os_corrected" class="form-control" value="{{ old('va_os_corrected', $prescription->va_os_corrected) }}">
                    </div>
                </div>

                <h6 class="fw-semibold mb-3">Refraction OD</h6>
                <div class="row mb-4">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">SPH</label>
                        <input type="text" name="refraction_od_sph" class="form-control" value="{{ old('refraction_od_sph', $prescription->refraction_od_sph) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">CYL</label>
                        <input type="text" name="refraction_od_cyl" class="form-control" value="{{ old('refraction_od_cyl', $prescription->refraction_od_cyl) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">AXIS</label>
                        <input type="text" name="refraction_od_axis" class="form-control" value="{{ old('refraction_od_axis', $prescription->refraction_od_axis) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">ADD</label>
                        <input type="text" name="refraction_od_add" class="form-control" value="{{ old('refraction_od_add', $prescription->refraction_od_add) }}">
                    </div>
                </div>

                <h6 class="fw-semibold mb-3">Refraction OS</h6>
                <div class="row mb-4">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">SPH</label>
                        <input type="text" name="refraction_os_sph" class="form-control" value="{{ old('refraction_os_sph', $prescription->refraction_os_sph) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">CYL</label>
                        <input type="text" name="refraction_os_cyl" class="form-control" value="{{ old('refraction_os_cyl', $prescription->refraction_os_cyl) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">AXIS</label>
                        <input type="text" name="refraction_os_axis" class="form-control" value="{{ old('refraction_os_axis', $prescription->refraction_os_axis) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">ADD</label>
                        <input type="text" name="refraction_os_add" class="form-control" value="{{ old('refraction_os_add', $prescription->refraction_os_add) }}">
                    </div>
                </div>

                <h6 class="fw-semibold mb-3">IOP</h6>
                <div class="row mb-4">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Right Eye</label>
                        <input type="text" name="iop_right" class="form-control" value="{{ old('iop_right', $prescription->iop_right) }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Left Eye</label>
                        <input type="text" name="iop_left" class="form-control" value="{{ old('iop_left', $prescription->iop_left) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12 mb-3">
                        <label class="form-label">Slit Lamp Findings</label>
                        <textarea name="slit_lamp_findings" class="form-control" rows="3">{{ old('slit_lamp_findings', $prescription->slit_lamp_findings) }}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Fundus Findings</label>
                        <textarea name="fundus_findings" class="form-control" rows="3">{{ old('fundus_findings', $prescription->fundus_findings) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-bookmark-check"></i> Diagnosis
        </div>
        <div class="card-body">
            <select name="diagnosis_ids[]" class="form-select select2-multiple" multiple>
                @foreach ($diagnoses as $diagnosis)
                    @php
                        $selected = in_array($diagnosis->id, old('diagnosis_ids', $prescription->diagnoses->pluck('id')->toArray()));
                    @endphp
                    <option value="{{ $diagnosis->id }}" {{ $selected ? 'selected' : '' }}>{{ $diagnosis->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-search"></i> Investigation
        </div>
        <div class="card-body">
            <select name="investigation_ids[]" class="form-select select2-multiple" multiple>
                @foreach ($investigations as $investigation)
                    @php
                        $selected = in_array($investigation->id, old('investigation_ids', $prescription->investigations->pluck('id')->toArray()));
                    @endphp
                    <option value="{{ $investigation->id }}" {{ $selected ? 'selected' : '' }}>{{ $investigation->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-activity"></i> Procedure
        </div>
        <div class="card-body">
            <select name="procedure_ids[]" class="form-select select2-multiple" multiple>
                @foreach ($procedures as $procedure)
                    @php
                        $selected = in_array($procedure->id, old('procedure_ids', $prescription->procedures->pluck('id')->toArray()));
                    @endphp
                    <option value="{{ $procedure->id }}" {{ $selected ? 'selected' : '' }}>{{ $procedure->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-capsule"></i> Medicine
        </div>
        <div class="card-body">
            <div id="medicinesContainer">
                @forelse ($prescription->medicines as $index => $medicine)
                <div class="medicine-row row g-2 mb-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Medicine</label>
                        <select name="medicine_ids[]" class="form-select medicine-select" style="width:100%;">
                            <option value="{{ $medicine->id }}" selected>{{ $medicine->brand_name }} ({{ $medicine->generic_name }}) - {{ $medicine->strength }} [{{ $medicine->dosage_form }}]</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Eye</label>
                        <select name="medicine_eye[]" class="form-select">
                            <option value="OD" {{ $medicine->pivot->eye == 'OD' ? 'selected' : '' }}>OD</option>
                            <option value="OS" {{ $medicine->pivot->eye == 'OS' ? 'selected' : '' }}>OS</option>
                            <option value="OU" {{ $medicine->pivot->eye == 'OU' ? 'selected' : '' }}>OU</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dosage</label>
                        <input type="text" name="dosage[]" class="form-control" value="{{ old('dosage.' . $index, $medicine->pivot->dosage) }}" placeholder="e.g. 1 drop">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Frequency</label>
                        <input type="text" name="frequency[]" class="form-control" value="{{ old('frequency.' . $index, $medicine->pivot->frequency) }}" placeholder="e.g. 3 times daily">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration[]" class="form-control" value="{{ old('duration.' . $index, $medicine->pivot->duration) }}" placeholder="e.g. 7 days">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Instruction</label>
                        <input type="text" name="instruction[]" class="form-control" value="{{ old('instruction.' . $index, $medicine->pivot->instruction) }}" placeholder="Before meal">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger remove-medicine-row" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="medicine-row row g-2 mb-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Medicine</label>
                        <select name="medicine_ids[]" class="form-select medicine-select" style="width:100%;"></select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Eye</label>
                        <select name="medicine_eye[]" class="form-select">
                            <option value="OD">OD</option>
                            <option value="OS">OS</option>
                            <option value="OU">OU</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dosage</label>
                        <input type="text" name="dosage[]" class="form-control" placeholder="e.g. 1 drop">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Frequency</label>
                        <input type="text" name="frequency[]" class="form-control" placeholder="e.g. 3 times daily">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Duration</label>
                        <input type="text" name="duration[]" class="form-control" placeholder="e.g. 7 days">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Instruction</label>
                        <input type="text" name="instruction[]" class="form-control" placeholder="Before meal">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-danger remove-medicine-row" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @endforelse
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addMedicineRow">
                <i class="bi bi-plus-lg"></i> Add Medicine
            </button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-chat-dots"></i> Advice
        </div>
        <div class="card-body">
            <select name="advice_ids[]" class="form-select select2-multiple" multiple>
                @foreach ($advices as $advice)
                    @php
                        $selected = in_array($advice->id, old('advice_ids', $prescription->advices->pluck('id')->toArray()));
                    @endphp
                    <option value="{{ $advice->id }}" {{ $selected ? 'selected' : '' }}>{{ $advice->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-calendar-plus"></i> Follow Up & Clinical Note
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Follow Up Date</label>
                    <input type="date" name="followup_date" class="form-control @error('followup_date') is-invalid @enderror" value="{{ old('followup_date', $prescription->followup_date ? $prescription->followup_date->format('Y-m-d') : '') }}">
                    @error('followup_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Clinical Note</label>
                    <textarea name="clinical_note" class="form-control @error('clinical_note') is-invalid @enderror" rows="3">{{ old('clinical_note', $prescription->clinical_note) }}</textarea>
                    @error('clinical_note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Update Prescription
        </button>
        <a href="{{ route('admin.prescription.prescriptions.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.select2-multiple').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Select options...'
        });

        function initMedicineSelect($select) {
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Search medicine...',
                minimumInputLength: 2,
                ajax: {
                    url: '{{ route("admin.prescription.prescriptions.search-medicines") }}',
                    dataType: 'json',
                    delay: 300,
                    data: function (params) {
                        return { q: params.term };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return {
                                    id: item.id,
                                    text: item.brand_name + ' (' + item.generic_name + ') - ' + item.strength + ' [' + item.dosage_form + ']'
                                };
                            })
                        };
                    },
                    cache: true
                }
            });
        }

        initMedicineSelect($('.medicine-select'));

        $('#addMedicineRow').on('click', function () {
            var $row = $('.medicine-row:first').clone();
            $row.find('select').each(function () {
                var $el = $(this);
                if ($el.hasClass('medicine-select')) {
                    var newSelect = $('<select name="medicine_ids[]" class="form-select medicine-select" style="width:100%;"></select>');
                    $el.replaceWith(newSelect);
                }
            });
            $row.find('input').val('');
            $row.find('.remove-medicine-row').show();
            $('#medicinesContainer').append($row);
            initMedicineSelect($row.find('.medicine-select'));
        });

        $(document).on('click', '.remove-medicine-row', function () {
            if ($('.medicine-row').length > 1) {
                $(this).closest('.medicine-row').remove();
            }
        });

        if ($('.medicine-row').length <= 1) {
            $('.remove-medicine-row').hide();
        }
    });
</script>
@endpush
