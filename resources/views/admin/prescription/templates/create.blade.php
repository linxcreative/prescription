@extends('admin.layouts.app')

@section('title', 'New Prescription Template')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">New Prescription Template</h5>
    <a href="{{ route('admin.prescription.templates.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<form action="{{ route('admin.prescription.templates.store') }}" method="POST">
    @csrf

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-file-text"></i> Template Information
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Template Name <span class="text-danger">*</span></label>
                    <input type="text" name="template_name" class="form-control @error('template_name') is-invalid @enderror" value="{{ old('template_name') }}" required>
                    @error('template_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="template_category" class="form-control @error('template_category') is-invalid @enderror" value="{{ old('template_category') }}" placeholder="e.g. Cataract, Glaucoma">
                    @error('template_category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_favorite" value="1" {{ old('is_favorite') ? 'checked' : '' }}>
                        <label class="form-check-label">Mark as Favorite</label>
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
                    <option value="{{ $diagnosis->id }}" {{ in_array($diagnosis->id, old('diagnosis_ids', [])) ? 'selected' : '' }}>{{ $diagnosis->name }}</option>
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
                    <option value="{{ $investigation->id }}" {{ in_array($investigation->id, old('investigation_ids', [])) ? 'selected' : '' }}>{{ $investigation->name }}</option>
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
                    <option value="{{ $procedure->id }}" {{ in_array($procedure->id, old('procedure_ids', [])) ? 'selected' : '' }}>{{ $procedure->name }}</option>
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
                    <option value="{{ $advice->id }}" {{ in_array($advice->id, old('advice_ids', [])) ? 'selected' : '' }}>{{ $advice->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-calendar-plus"></i> Follow Up
        </div>
        <div class="card-body">
            <select name="followup_ids[]" class="form-select select2-multiple" multiple>
                @foreach ($followUps as $followUp)
                    <option value="{{ $followUp->id }}" {{ in_array($followUp->id, old('followup_ids', [])) ? 'selected' : '' }}>{{ $followUp->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> Save Template
        </button>
        <a href="{{ route('admin.prescription.templates.index') }}" class="btn btn-outline-secondary">Cancel</a>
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

        $('.remove-medicine-row').hide();
        if ($('.medicine-row').length > 1) {
            $('.remove-medicine-row').show();
        }
    });
</script>
@endpush
