<div class="modal fade" id="dataCreateModal" tabindex="-1" aria-labelledby="dataCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #f8f9fa; border-radius: 8px; border: 1px solid #ddd;">
            <!-- Modal Header -->
            <div class="modal-header" style="background-color: #333333; border-bottom: 1px solid #ccc;">
                <h5 class="modal-title" id="dataCreateModalLabel" style="color: #ffffff;">
                    Create Advertisement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="dataCreateModalForm" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <!-- text -->
                        <div class="col-md-12 mb-3">
                            <label for="text" class="form-label fw-bold text-dark">
                                Text:</label>
                            <input type="text" class="form-control border-dark" id="text" name="text"
                                placeholder="Text">
                            <div class="invalid-feedback text-error"></div>
                        </div>
                        <!-- phone -->
                        <div class="col-md-12 mb-3">
                            <label for="phone" class="form-label fw-bold text-dark">
                                Phone:</label>
                            <input type="text" class="form-control border-dark" id="phone" name="phone"
                                placeholder="Phone">
                            <div class="invalid-feedback phone-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="advertise_image" class="form-label fw-bold text-dark">
                                Advertise Image:</label>
                            <input type="file" class="form-control border-dark" id="advertise_image"
                                name="advertise_image" placeholder="Advertise Image">
                            <div class="invalid-feedback advertise-image-error"></div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="select_page" class="form-label fw-bold text-dark">
                                Select Page:</label>
                            <select name="select_page" id="select_page" class="form-select border-dark">
                                <option value="">Select One</option>
                                <option value="tour">Tour</option>
                                <option value="activities">Activities</option>
                                <option value="hotel">Hotel</option>
                                <option value="visa">Visa</option>
                            </select>
                            <div class="invalid-feedback select-page-error"></div>
                        </div>
                    </div>



                    <!-- Submit Button -->
                    <div class="text-end">
                        <button type="submit" class="btn submit-btn"
                            style="background-color: #FF4C29; color: #ffffff; border-radius: 5px;">
                            {{ __('messages.create') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
                <button type="button" class="btn"
                    style="background-color: #FF4C29; color: #ffffff; border-radius: 5px;" data-bs-dismiss="modal">
                    {{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $("#dataCreateModalForm").on("submit", function(e) {
            showLoading();
            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('advertisement.store') }}", // Laravel route for storing data
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".invalid-feedback").text("").hide(); // Clear previous errors
                },
                success: function(response) {
                    if (response.success) {
                        // Success message

                        console.log(response);
                        // Reset form and close modal
                        $("#dataCreateModalForm")[0].reset();
                        $("#dataCreateModal").modal("hide");

                        hideLoading();
                        window.location.href =
                            "{{ route('advertisement.index') }}?added-successfully=" +
                            encodeURIComponent(response.message);

                    }
                },
                error: function(xhr) {
                    hideLoading();
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Display validation errors

                        if (errors.text) {
                            $(".text-error").text(errors.text[0]).show();
                        }
                        if (errors.phone) {
                            $(".phone-error").text(errors.phone[0]).show();
                        }
                        if (errors.advertise_image) {
                            $(".advertise-image-error").text(errors.advertise_image[0])
                                .show();
                        }
                        if (errors.select_page) {
                            $(".select-page-error").text(errors.select_page[0])
                                .show();
                        }



                        // Auto-hide error messages after 3 seconds
                        setTimeout(function() {
                            $(".invalid-feedback").fadeOut();
                        }, 3000);
                    } else {
                        // Other errors (server/network)
                        $("#dataCreateModal").modal("hide"); // Close modal
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message ||
                                'Something went wrong!',
                        });
                    }
                }
            });
        });
    });
</script>
