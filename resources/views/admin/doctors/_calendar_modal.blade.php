<div class="modal fade" id="calendarModal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="calendarForm" action="{{ route('admin.doctors.calendars.store', $doctor->id) }}" method="POST">
                @csrf
                <input type="hidden" id="calendar_id" name="calendar_id" value="">
                <input type="hidden" id="calendar_doctor_id" name="doctor_id" value="{{ $doctor->id ?? '' }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="calendarModalLabel">Add Calendar Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="calendar_appointment_date" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" id="calendar_appointment_date" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="calendar_is_available" class="form-label">Availability</label>
                        <select id="calendar_is_available" name="is_available" class="form-select">
                            <option value="1">Available</option>
                            <option value="0">Not Available</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="calendar_remarks" class="form-label">Remarks</label>
                        <textarea id="calendar_remarks" name="remarks" class="form-control" rows="3"></textarea>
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
