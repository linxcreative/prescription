@extends('admin.layouts.app')

@section('title', 'New Appointment')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">New Appointment</h5>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form id="appointmentForm" action="{{ route('admin.appointments.store') }}" method="POST">
        @csrf

        <div class="card mb-4">
            <div class="card-header">
                <span class="badge bg-primary me-2">Step 1</span> Select Doctor
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="doctor_id" class="form-label">Doctor <span class="text-danger">*</span></label>
                        <select id="doctor_id" name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
                            <option value="">Search & Select Doctor</option>
                            @foreach ($doctors ?? [] as $doctor)
                                <option value="{{ $doctor->id }}" data-specialization="{{ $doctor->specialization }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} ({{ $doctor->specialization }})</option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div id="doctorInfo" class="row" style="display: none;">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Today's Schedule</small>
                                    <strong id="doctorScheduleTime">--:-- -- to --:-- --</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Max Patients</small>
                                    <strong id="doctorMaxPatients">0</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Slots Status</small>
                                    <strong id="doctorAvailability" class="text-success">Available</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <span class="badge bg-primary me-2">Step 2</span> Select Date & Time
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="appointment_date" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" id="appointment_date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" required>
                        @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="appointment_time" class="form-label">Time Slot <span class="text-danger">*</span></label>
                        <select id="appointment_time" name="appointment_time" class="form-select @error('appointment_time') is-invalid @enderror" required>
                            <option value="">Select Date & Doctor First</option>
                        </select>
                        @error('appointment_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div id="slotInfo" class="text-muted small" style="display: none;">
                    <i class="bi bi-info-circle"></i> <span id="slotCount">0</span> slot(s) available
                </div>
                <div id="noSlotMessage" class="alert alert-warning py-2 mb-0 mt-2" style="display: none;">
                    <i class="bi bi-exclamation-triangle"></i> No slots available for the selected date
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <span class="badge bg-primary me-2">Step 3</span> Select Patient
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">Search Patient by Mobile</label>
                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#quickRegisterModal">
                                <i class="bi bi-lightning"></i> Quick Register
                            </button>
                        </div>
                        <select id="patient_id" name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">Search by mobile or name...</option>
                        </select>
                        @error('patient_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div id="selectedPatientInfo" class="row" style="display: none;">
                    <div class="col-md-6">
                        <div class="alert alert-success d-flex justify-content-between align-items-center py-2">
                            <div>
                                <strong id="selectedPatientName"></strong>
                                <br>
                                <small id="selectedPatientMobile" class="text-muted"></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearPatient()">Change</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <span class="badge bg-primary me-2">Step 4</span> Select Income Head
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="income_head_id" class="form-label">Income Head <span class="text-danger">*</span></label>
                        <select id="income_head_id" name="income_head_id" class="form-select @error('income_head_id') is-invalid @enderror" required>
                            <option value="">Select Income Head</option>
                            @foreach ($incomeHeads ?? [] as $head)
                                <option value="{{ $head->id }}" {{ old('income_head_id') == $head->id ? 'selected' : '' }}>{{ $head->name }}</option>
                            @endforeach
                        </select>
                        @error('income_head_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div id="feeBreakdown" class="row" style="display: none;">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Fee</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="text" id="total_fee" name="total_fee" class="form-control" readonly value="0.00">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Doctor Share</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="text" id="doctor_amount" name="doctor_amount" class="form-control" readonly value="0.00">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hospital Share</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="text" id="hospital_amount" name="hospital_amount" class="form-control" readonly value="0.00">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <span class="badge bg-primary me-2">Step 5</span> Notes & Confirm
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea id="notes" name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any additional notes about this appointment...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">Appointment Summary</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <small class="text-muted d-block">Doctor</small>
                                <span id="summaryDoctor">Not selected</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Date & Time</small>
                                <span id="summaryDateTime">Not selected</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Patient</small>
                                <span id="summaryPatient">Not selected</span>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Fee</small>
                                <span id="summaryFee">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-lg"></i> Create Appointment
            </button>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
        </div>
    </form>

    <div class="modal fade" id="quickRegisterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="quickRegisterForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="bi bi-lightning text-success"></i> Quick Register Patient</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="qr_name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" id="qr_name" name="name" class="form-control" required>
                            <div class="invalid-feedback" id="qr_name_error"></div>
                        </div>
                        <div class="mb-3">
                            <label for="qr_mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                            <input type="text" id="qr_mobile" name="mobile" class="form-control" required>
                            <div class="invalid-feedback" id="qr_mobile_error"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="qr_age" class="form-label">Age</label>
                                <input type="number" id="qr_age" name="age" class="form-control" min="0" max="150">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="qr_gender" class="form-label">Gender</label>
                                <select id="qr_gender" name="gender" class="form-select">
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" id="quickRegisterBtn">
                            <i class="bi bi-lightning"></i> Quick Register
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#doctor_id').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Search & Select Doctor',
                allowClear: true,
                matcher: function (params, data) {
                    if ($.trim(params.term) === '') return data;
                    var term = params.term.toLowerCase();
                    var text = data.text.toLowerCase();
                    var spec = $(data.element).data('specialization') || '';
                    spec = spec.toLowerCase();
                    if (text.indexOf(term) > -1 || spec.indexOf(term) > -1) return data;
                    return null;
                }
            });

            $('#patient_id').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Search by mobile or name...',
                allowClear: true,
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
                                    id: patient.id,
                                    text: patient.name + ' (' + patient.mobile + ')',
                                    mobile: patient.mobile
                                };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 2
            });

            $('#patient_id').on('select2:select', function (e) {
                var data = e.params.data;
                $('#selectedPatientName').text(data.text);
                $('#selectedPatientMobile').text('Mobile: ' + (data.mobile || ''));
                $('#selectedPatientInfo').show();
                $('#patient_id').next('.select2').hide();
                updateSummary();
            });

            $('#patient_id').on('select2:clear', function () {
                clearPatient();
            });

            $('#income_head_id').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select Income Head',
                allowClear: true
            });

            var doctorTimeout;
            $('#doctor_id, #appointment_date').on('change', function () {
                clearTimeout(doctorTimeout);
                var doctorId = $('#doctor_id').val();
                var date = $('#appointment_date').val();
                var $timeSelect = $('#appointment_time');

                $timeSelect.html('<option value="">Loading slots...</option>');
                $('#slotInfo').hide();
                $('#noSlotMessage').hide();
                $('#doctorInfo').hide();
                $('#feeBreakdown').hide();
                $('#doctor_amount, #hospital_amount, #total_fee').val('0.00');
                updateSummary();

                if (!doctorId || !date) {
                    $timeSelect.html('<option value="">Select Date & Doctor First</option>');
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.appointments.doctor-details") }}',
                    method: 'GET',
                    data: { doctor_id: doctorId, date: date },
                    success: function (response) {
                        $('#doctorInfo').show();
                        if (response.schedule) {
                            var start = response.schedule.start_time;
                            var end = response.schedule.end_time;
                            var maxP = response.schedule.max_patient || 0;
                            var count = response.appointment_count || 0;
                            var avail = response.available;

                            $('#doctorScheduleTime').text(formatTime(start) + ' - ' + formatTime(end));
                            $('#doctorMaxPatients').text(maxP);

                            if (avail) {
                                $('#doctorAvailability').text('Available').removeClass('text-danger').addClass('text-success');
                                var times = generateTimeSlots(start, end);
                                $timeSelect.html('');
                                if (times.length > 0) {
                                    $timeSelect.append('<option value="">Select Time Slot</option>');
                                    $.each(times, function (i, time) {
                                        $timeSelect.append('<option value="' + time + '">' + formatTime(time) + '</option>');
                                    });
                                    $('#slotInfo').show();
                                    $('#slotCount').text(times.length);
                                    $('#noSlotMessage').hide();
                                } else {
                                    $timeSelect.html('<option value="">No slots available</option>');
                                    $('#slotInfo').hide();
                                    $('#noSlotMessage').show();
                                }
                            } else {
                                $('#doctorAvailability').text('Fully Booked').removeClass('text-success').addClass('text-danger');
                                $timeSelect.html('<option value="">Fully booked for this date</option>');
                                $('#slotInfo').hide();
                                $('#noSlotMessage').show();
                            }
                        } else {
                            $('#doctorScheduleTime').text('No schedule - open slot');
                            $('#doctorMaxPatients').text('--');
                            $('#doctorAvailability').text('Open').removeClass('text-danger').addClass('text-success');
                            var times = generateTimeSlots('00:00', '24:00');
                            $timeSelect.html('');
                            if (times.length > 0) {
                                $timeSelect.append('<option value="">Select Time Slot</option>');
                                $.each(times, function (i, time) {
                                    $timeSelect.append('<option value="' + time + '">' + formatTime(time) + '</option>');
                                });
                                $('#slotInfo').show();
                                $('#slotCount').text(times.length);
                                $('#noSlotMessage').hide();
                            }
                        }
                        updateSummary();
                    },
                    error: function () {
                        $timeSelect.html('<option value="">Error loading slots</option>');
                        alert('Failed to load doctor details. Please try again.');
                    }
                });
            });

            $('#appointment_time').on('change', function () {
                updateSummary();
            });

            var incomeTimeout;
            $('#income_head_id').on('change', function () {
                clearTimeout(incomeTimeout);
                var incomeHeadId = $(this).val();

                if (!incomeHeadId) {
                    $('#feeBreakdown').hide();
                    $('#total_fee, #doctor_amount, #hospital_amount').val('0.00');
                    updateSummary();
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.appointments.income-head-details") }}',
                    method: 'GET',
                    data: { income_head_id: incomeHeadId },
                    success: function (response) {
                        if (response && response.total_fee) {
                            $('#total_fee').val(parseFloat(response.total_fee).toFixed(2));
                            $('#doctor_amount').val(parseFloat(response.doctor_share || 0).toFixed(2));
                            $('#hospital_amount').val(parseFloat(response.hospital_share || 0).toFixed(2));
                            $('#feeBreakdown').show();
                        } else {
                            $('#feeBreakdown').hide();
                            $('#total_fee, #doctor_amount, #hospital_amount').val('0.00');
                        }
                        updateSummary();
                    },
                    error: function () {
                        $('#feeBreakdown').hide();
                        $('#total_fee, #doctor_amount, #hospital_amount').val('0.00');
                    }
                });
            });

            if ($('#doctor_id').val() && $('#appointment_date').val()) {
                $('#doctor_id, #appointment_date').trigger('change');
            }

            if ($('#income_head_id').val()) {
                $('#income_head_id').trigger('change');
            }

            if ($('#patient_id').val()) {
                var patientText = $('#patient_id').find('option:selected').text();
                if (patientText) {
                    $('#selectedPatientName').text(patientText);
                    $('#selectedPatientInfo').show();
                    $('#patient_id').next('.select2').hide();
                }
            }

            $('#quickRegisterForm').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                var btn = $('#quickRegisterBtn');
                var mobile = $('#qr_mobile').val();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

                $.ajax({
                    url: '{{ route("admin.patients.store") }}',
                    method: 'POST',
                    data: form.serialize(),
                    success: function () {
                        $('#quickRegisterModal').modal('hide');
                        form[0].reset();
                        $.ajax({
                            url: '{{ route("admin.patients.search") }}',
                            method: 'GET',
                            data: { q: mobile },
                            success: function (patients) {
                                if (patients && patients.length > 0) {
                                    var patient = patients[0];
                                    var $patientSelect = $('#patient_id');
                                    var newOption = new Option(patient.name + ' (' + patient.mobile + ')', patient.id, true, true);
                                    $patientSelect.append(newOption).trigger('change');
                                    $patientSelect.select2('close');
                                    $('#selectedPatientName').text(patient.name + ' (' + patient.mobile + ')');
                                    $('#selectedPatientMobile').text('Mobile: ' + patient.mobile);
                                    $('#selectedPatientInfo').show();
                                    $patientSelect.next('.select2').hide();
                                    updateSummary();
                                }
                            }
                        });
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html('<i class="bi bi-lightning"></i> Quick Register');
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                var input = form.find('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                $('#qr_' + key + '_error').text(value[0]);
                            });
                        } else {
                            alert('Failed to register patient. Please try again.');
                        }
                    }
                });
            });

            $('#quickRegisterModal').on('hidden.bs.modal', function () {
                $('#quickRegisterForm')[0].reset();
                $('#quickRegisterForm .is-invalid').removeClass('is-invalid');
                $('#quickRegisterBtn').prop('disabled', false).html('<i class="bi bi-lightning"></i> Quick Register');
            });
        });

        function clearPatient() {
            $('#patient_id').val('').trigger('change');
            $('#selectedPatientInfo').hide();
            $('#patient_id').next('.select2').show();
            updateSummary();
        }

        function updateSummary() {
            var doctorText = $('#doctor_id').find('option:selected').text();
            $('#summaryDoctor').text(doctorText || 'Not selected');

            var date = $('#appointment_date').val();
            var time = $('#appointment_time').find('option:selected').text();
            if (date && time && time !== 'Select Time Slot') {
                $('#summaryDateTime').text(date + ' ' + time);
            } else if (date) {
                $('#summaryDateTime').text(date + ' (time not selected)');
            } else {
                $('#summaryDateTime').text('Not selected');
            }

            var patientSelected = $('#selectedPatientInfo').is(':visible');
            if (patientSelected) {
                $('#summaryPatient').text($('#selectedPatientName').text());
            } else {
                $('#summaryPatient').text('Not selected');
            }

            var fee = $('#total_fee').val() || '0.00';
            $('#summaryFee').text('$' + parseFloat(fee).toFixed(2));
        }

        function generateTimeSlots(start, end) {
            var slots = [];
            var startMin = timeToMinutes(start);
            var endMin = timeToMinutes(end);
            for (var min = startMin; min < endMin; min += 30) {
                var h = Math.floor(min / 60);
                var m = min % 60;
                slots.push(pad(h) + ':' + pad(m));
            }
            return slots;
        }

        function timeToMinutes(t) {
            var parts = t.split(':');
            return parseInt(parts[0]) * 60 + parseInt(parts[1]);
        }

        function pad(n) {
            return n < 10 ? '0' + n : n;
        }

        function formatTime(t) {
            if (!t) return '--:--';
            var parts = t.split(':');
            var h = parseInt(parts[0]);
            var m = parts[1];
            var ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            return h + ':' + m + ' ' + ampm;
        }
    </script>
@endpush
