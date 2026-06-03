<div class="modal fade" id="quickRegisterModal" tabindex="-1" aria-labelledby="quickRegisterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickRegisterModalLabel">
                    <i class="bi bi-lightning me-1"></i> Quick Register Patient
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="quickRegisterForm">
                @csrf
                <div class="modal-body">
                    <div id="qrErrors" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label for="qr_mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                        <input type="text" id="qr_mobile" name="mobile" class="form-control" required>
                        <div class="invalid-feedback" id="qr_mobile_error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="qr_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" id="qr_name" name="name" class="form-control" required>
                        <div class="invalid-feedback" id="qr_name_error"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="qr_age" class="form-label">Age</label>
                            <input type="number" id="qr_age" name="age" class="form-control" min="0" max="150">
                            <div class="invalid-feedback" id="qr_age_error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="qr_gender" class="form-label">Gender</label>
                            <select id="qr_gender" name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            <div class="invalid-feedback" id="qr_gender_error"></div>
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

@push('scripts')
<script>
    $(document).ready(function () {
        var $modal = $('#quickRegisterModal');
        var $form = $('#quickRegisterForm');
        var $btn = $('#quickRegisterBtn');
        var $errors = $('#qrErrors');

        $form.on('submit', function (e) {
            e.preventDefault();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
            $errors.addClass('d-none').empty();
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').text('');

            $.ajax({
                url: '{{ route("admin.patients.quick-register") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function (response) {
                    if (response.success) {
                        $modal.modal('hide');
                        $form[0].reset();

                        $(document).trigger('patientRegistered', [response.patient]);

                        if (typeof toastr !== 'undefined' && toastr.success) {
                            toastr.success(response.message || 'Patient registered successfully.');
                        }
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html('<i class="bi bi-lightning"></i> Quick Register');

                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        var errorList = [];

                        $.each(errors, function (key, messages) {
                            var input = $form.find('[name="' + key + '"]');
                            input.addClass('is-invalid');
                            $('#qr_' + key + '_error').text(messages[0]);
                            errorList.push(messages[0]);
                        });

                        if (errorList.length) {
                            $errors.removeClass('d-none').html('<strong>Please fix the following errors:</strong><ul class="mb-0 mt-1"><li>' + errorList.join('</li><li>') + '</li></ul>');
                        }
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        $errors.removeClass('d-none').text(xhr.responseJSON.message);
                    } else {
                        $errors.removeClass('d-none').text('Failed to register patient. Please try again.');
                    }
                }
            });
        });

        $modal.on('hidden.bs.modal', function () {
            $form[0].reset();
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').text('');
            $errors.addClass('d-none').empty();
            $btn.prop('disabled', false).html('<i class="bi bi-lightning"></i> Quick Register');
        });
    });
</script>
@endpush
