<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="scheduleForm" action="{{ route('admin.doctors.schedules.store', $doctor->id) }}" method="POST">
                @csrf
                <input type="hidden" id="schedule_id" name="schedule_id" value="">
                <input type="hidden" id="schedule_doctor_id" name="doctor_id" value="{{ $doctor->id ?? '' }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">Add Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="schedule_day_of_week" class="form-label">Day of Week <span class="text-danger">*</span></label>
                        <select id="schedule_day_of_week" name="day_of_week" class="form-select" required>
                            <option value="">Select Day</option>
                            <option value="0">Sunday</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                            <option value="6">Saturday</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="schedule_start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                        <input type="time" id="schedule_start_time" name="start_time" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="schedule_end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                        <input type="time" id="schedule_end_time" name="end_time" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="schedule_max_patient" class="form-label">Max Patients</label>
                        <input type="number" id="schedule_max_patient" name="max_patient" class="form-control" value="20" min="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="schedule_status" name="status" value="1" checked>
                            <label class="form-check-label" for="schedule_status">Active</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
