@extends('admin.layouts.app')

@section('title', 'Doctor Schedule')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Doctor Schedule - {{ $doctor->name ?? 'N/A' }}</h5>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Doctors
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Weekly Schedule</span>
            <span class="badge bg-{{ $doctor->status ? 'success' : 'danger' }}">
                {{ $doctor->status ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Max Patient</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                            $schedules = $schedules ?? $doctor->schedules ?? collect();
                        @endphp
                        @forelse ($schedules as $schedule)
                            <tr>
                                <td>{{ $dayNames[$schedule->day_of_week] ?? 'Unknown' }}</td>
                                <td>{{ $schedule->start_time ? date('h:i A', strtotime($schedule->start_time)) : 'N/A' }}</td>
                                <td>{{ $schedule->end_time ? date('h:i A', strtotime($schedule->end_time)) : 'N/A' }}</td>
                                <td>{{ $schedule->max_patient }}</td>
                                <td>
                                    @if ($schedule->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.doctors.edit', $doctor->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No schedule found for this doctor</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
