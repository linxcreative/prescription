@extends('admin.layouts.app')

@section('title', 'Doctor Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Doctor Details</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Doctor Summary</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Doctor Code</small>
                    <strong>{{ $doctor->doctor_code }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Name</small>
                    <strong>{{ $doctor->name }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Degree</small>
                    <strong>{{ $doctor->degree ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Specialization</small>
                    <strong>{{ $doctor->specialization ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Mobile</small>
                    <strong>{{ $doctor->mobile ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Email</small>
                    <strong>{{ $doctor->email ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Status</small>
                    <strong>
                        @include('partials._status_badge', ['status' => $doctor->status ? 'Active' : 'Inactive'])
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Doctor Schedules</span>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                <i class="bi bi-plus-lg"></i> Add Schedule
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="schedulesTable">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Max Patients</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']; @endphp
                        @forelse (($schedules ?? $doctor->schedules ?? collect()) as $schedule)
                            <tr>
                                <td>{{ $dayNames[$schedule->day_of_week] ?? 'Unknown' }}</td>
                                <td>{{ $schedule->start_time ? date('h:i A', strtotime($schedule->start_time)) : 'N/A' }}</td>
                                <td>{{ $schedule->end_time ? date('h:i A', strtotime($schedule->end_time)) : 'N/A' }}</td>
                                <td>{{ $schedule->max_patient }}</td>
                                <td>
                                    @include('partials._status_badge', ['status' => $schedule->status ? 'Active' : 'Inactive'])
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning edit-schedule"
                                        data-id="{{ $schedule->id }}"
                                        data-day="{{ $schedule->day_of_week }}"
                                        data-start-time="{{ $schedule->start_time }}"
                                        data-end-time="{{ $schedule->end_time }}"
                                        data-max-patient="{{ $schedule->max_patient }}"
                                        data-status="{{ $schedule->status }}"
                                        data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.doctors.schedules.destroy', [$doctor->id, $schedule->id]) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Delete this schedule entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No schedule entries found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Doctor Calendars</span>
            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#calendarModal">
                <i class="bi bi-plus-lg"></i> Add Calendar Entry
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="calendarsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Available</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($calendars ?? $doctor->calendars ?? collect()) as $calendar)
                            <tr>
                                <td>{{ $calendar->appointment_date ? date('d M Y', strtotime($calendar->appointment_date)) : 'N/A' }}</td>
                                <td>
                                    @if ($calendar->is_available)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-danger">No</span>
                                    @endif
                                </td>
                                <td>{{ $calendar->remarks ?? '-' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning edit-calendar"
                                        data-id="{{ $calendar->id }}"
                                        data-date="{{ $calendar->appointment_date }}"
                                        data-available="{{ $calendar->is_available }}"
                                        data-remarks="{{ $calendar->remarks }}"
                                        data-bs-toggle="modal" data-bs-target="#calendarModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('admin.doctors.calendars.destroy', [$doctor->id, $calendar->id]) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Delete this calendar entry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No calendar entries found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('admin.doctors._schedule_modal')
    @include('admin.doctors._calendar_modal')
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#schedulesTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'asc']]
            });

            $('#calendarsTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'desc']]
            });

            $('.edit-schedule').on('click', function () {
                var id = $(this).data('id');
                var day = $(this).data('day');
                var startTime = $(this).data('start-time');
                var endTime = $(this).data('end-time');
                var maxPatient = $(this).data('max-patient');
                var status = $(this).data('status');

                $('#scheduleModalLabel').text('Edit Schedule');
                var scheduleUrl = '{{ route("admin.doctors.schedules.update", [$doctor->id, "SCHEDULE_ID"]) }}';
                $('#scheduleForm').attr('action', scheduleUrl.replace('SCHEDULE_ID', id));
                $('#scheduleForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#schedule_id').val(id);
                $('#schedule_doctor_id').val({{ $doctor->id }});
                $('#schedule_day_of_week').val(day);
                $('#schedule_start_time').val(startTime);
                $('#schedule_end_time').val(endTime);
                $('#schedule_max_patient').val(maxPatient);
                $('#schedule_status').prop('checked', status == 1);
                $('#scheduleForm .btn-danger').hide();
            });

            $('#scheduleModal').on('hidden.bs.modal', function () {
                $('#scheduleModalLabel').text('Add Schedule');
                $('#scheduleForm').attr('action', '{{ route("admin.doctors.schedules.store", $doctor->id) }}');
                $('#scheduleForm').find('input[name="_method"]').remove();
                $('#schedule_id').val('');
                $('#scheduleForm')[0].reset();
                $('#schedule_doctor_id').val({{ $doctor->id }});
                $('#scheduleForm .btn-danger').show();
            });

            $('.edit-calendar').on('click', function () {
                var id = $(this).data('id');
                var date = $(this).data('date');
                var available = $(this).data('available');
                var remarks = $(this).data('remarks');

                $('#calendarModalLabel').text('Edit Calendar Entry');
                var calendarUrl = '{{ route("admin.doctors.calendars.update", [$doctor->id, "CALENDAR_ID"]) }}';
                $('#calendarForm').attr('action', calendarUrl.replace('CALENDAR_ID', id));
                $('#calendarForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#calendar_id').val(id);
                $('#calendar_doctor_id').val({{ $doctor->id }});
                $('#calendar_appointment_date').val(date);
                $('#calendar_is_available').val(available);
                $('#calendar_remarks').val(remarks);
                $('#calendarForm .btn-danger').hide();
            });

            $('#calendarModal').on('hidden.bs.modal', function () {
                $('#calendarModalLabel').text('Add Calendar Entry');
                $('#calendarForm').attr('action', '{{ route("admin.doctors.calendars.store", $doctor->id) }}');
                $('#calendarForm').find('input[name="_method"]').remove();
                $('#calendar_id').val('');
                $('#calendarForm')[0].reset();
                $('#calendar_doctor_id').val({{ $doctor->id }});
                $('#calendarForm .btn-danger').show();
            });
        });
    </script>
@endpush
