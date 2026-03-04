<!-- Modal Header -->
<div class="modal-header" style="background-color: #333333; border-bottom: 1px solid #ccc;">
    <h5 class="modal-title" id="dataEditModalLabel" style="color: #ffffff;"> Edit Activities Facilities</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <form id="dataEditModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="row">
            <!-- text -->
            <div class="col-md-12 mb-3">
                <label for="text" class="form-label fw-bold text-dark">
                    Text:</label>
                <input type="text" class="form-control border-dark" value="{{ $data->text }}" id="text"
                    name="text" placeholder="Text">
                <div class="invalid-feedback text-error"></div>
            </div>
            <!-- phone -->
            <div class="col-md-12 mb-3">
                <label for="phone" class="form-label fw-bold text-dark">
                    Phone:</label>
                <input type="text" class="form-control border-dark" value="{{ $data->phone }}" id="phone"
                    name="phone" placeholder="Phone">
                <div class="invalid-feedback phone-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="advertise_image" class="form-label fw-bold text-dark">
                    Advertise Image:</label>
                <input type="file" class="form-control border-dark" id="advertise_image" name="advertise_image"
                    placeholder="Advertise Image">
                <img src="{{ asset('uploads/advertisement/' . $data->image) }}" alt="Advertise Image"
                    class="img-fluid mt-2" style="max-height: 100px;">
                <div class="invalid-feedback advertise-image-error"></div>
            </div>
            <div class="col-md-12 mb-3">
                <label for="select_page" class="form-label fw-bold text-dark">
                    Select Page:</label>
                <select name="select_page" id="select_page" class="form-select border-dark">
                    <option value="">Select One</option>
                    <option value="tour" {{ $data->page_name == 'tour' ? 'selected' : '' }}>Tour</option>
                    <option value="activities" {{ $data->page_name == 'activities' ? 'selected' : '' }}>Activities
                    </option>
                    <option value="hotel" {{ $data->page_name == 'hotel' ? 'selected' : '' }}>Hotel</option>
                    <option value="visa" {{ $data->page_name == 'visa' ? 'selected' : '' }}>Visa</option>
                </select>
                <div class="invalid-feedback select-page-error"></div>
            </div>

        </div>

        <input type="hidden" value="{{ $data->id }}" id="slider_id">
        <!-- Submit Button -->
        <div class="text-end">
            <button type="submit" class="btn submit-btn"
                style="background-color: #FF4C29; color: #ffffff; border-radius: 5px;">
                {{ __('messages.update') }}
            </button>
        </div>
    </form>
</div>



</div>

<!-- Modal Footer -->
<div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #ccc;">
    <button type="button" class="btn" style="background-color: #FF4C29; color: #ffffff; border-radius: 5px;"
        data-bs-dismiss="modal">{{ __('messages.close') }}</button>
</div>

<script>
    $(document).ready(function() {

        $("#dataEditModalForm").on("submit", function(e) {

            showLoading();
            e.preventDefault(); // Prevent default form submission

            let formData = new FormData(this);
            let sliderId = $("#slider_id").val();

            $.ajax({
                url: "{{ route('advertisement.update', ':id') }}".replace(':id',
                    sliderId),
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


                        // Reset form and close modal
                        $("#dataEditModalForm")[0].reset();
                        $("#dataEditModal").modal("hide");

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
                        $("#dataEditModal").modal("hide"); // Close modal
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
