@extends('admin.layouts.app')

@section('title', 'Doctor Calendar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Doctor Calendar</h5>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.doctor-calendars.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select id="doctor_id" name="doctor_id" class="form-select">
                        <option value="">Select Doctor</option>
                        @foreach ($doctors as $doc)
                            <option value="{{ $doc->id }}" {{ ($selectedDoctorId ?? '') == $doc->id ? 'selected' : '' }}>{{ $doc->name }} ({{ $doc->doctor_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="month" class="form-label">Month</label>
                    <select id="month" name="month" class="form-select">
                        @php $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']; @endphp
                        @foreach ($months as $mIndex => $mName)
                            <option value="{{ $mIndex + 1 }}" {{ ($month ?? date('n')) == $mIndex + 1 ? 'selected' : '' }}>{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="year" class="form-label">Year</label>
                    <select id="year" name="year" class="form-select">
                        @for ($y = date('Y') - 2; $y <= date('Y') + 2; $y++)
                            <option value="{{ $y }}" {{ ($year ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> View
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($selectedDoctorId)
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    Calendar - 
                    @php $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']; @endphp
                    {{ $months[($month ?? date('n')) - 1] }} {{ $year ?? date('Y') }}
                </span>
                <div class="d-flex gap-2">
                    <span class="badge bg-success">Available</span>
                    <span class="badge bg-danger">Closed</span>
                    <span class="badge bg-warning text-dark">Leave</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $daysInMonth = $calendarData->pluck('appointment_date')->map(fn($d) => $d->format('Y-m-d'))->toArray() ?? [];
                                $totalDays = date('t', mktime(0, 0, 0, $month ?? date('n'), 1, $year ?? date('Y')));
                                $dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                            @endphp
                            @for ($d = 1; $d <= $totalDays; $d++)
                                @php
                                    $date = ($year ?? date('Y')) . '-' . str_pad($month ?? date('n'), 2, '0', STR_PAD_LEFT) . '-' . str_pad($d, 2, '0', STR_PAD_LEFT);
                                    $timestamp = strtotime($date);
                                    $dayOfWeek = date('w', $timestamp);
                                    $calendarEntry = $calendarData->firstWhere('appointment_date', $date);
                                    $isAvailable = $calendarEntry ? $calendarEntry->is_available : null;
                                @endphp
                                <tr>
                                    <td>{{ date('d M Y', $timestamp) }}</td>
                                    <td>{{ $dayNames[$dayOfWeek] }}</td>
                                    <td>
                                        @if (is_null($isAvailable))
                                            <span class="badge bg-secondary">Not Set</span>
                                        @elseif ($isAvailable)
                                            <span class="badge bg-success">Available</span>
                                        @else
                                            <span class="badge bg-danger">Closed</span>
                                        @endif
                                    </td>
                                    <td>{{ $calendarEntry->remarks ?? '-' }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary toggle-availability" data-doctor-id="{{ $selectedDoctorId }}" data-date="{{ $date }}" data-status="{{ $isAvailable }}">
                                            <i class="bi bi-arrow-repeat"></i> Toggle
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-calendar-event fs-1 d-block mb-3"></i>
                <p>Select a doctor and month to view the calendar</p>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('.toggle-availability').on('click', function () {
                var button = $(this);
                var doctorId = button.data('doctor-id');
                var date = button.data('date');
                var currentStatus = button.data('status');

                var newStatus = currentStatus === '' || currentStatus === null ? 0 : (currentStatus ? 0 : 1);

                $.ajax({
                    url: '{{ route("admin.doctor-calendars.update", ":doctorId") }}'.replace(':doctorId', doctorId),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        date: date,
                        is_available: newStatus
                    },
                    success: function (response) {
                        if (response.success) {
                            location.reload();
                        } else {
                            alert('Failed to update availability.');
                        }
                    },
                    error: function () {
                        alert('An error occurred while updating availability.');
                    }
                });
            });
        });
    </script>
@endpush
