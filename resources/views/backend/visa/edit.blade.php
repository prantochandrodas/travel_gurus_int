@extends('layouts.backend')
@section('main')
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                        Visa Edit</h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted"> Visa Edit</li>
                        <!--end::Item-->

                        <!--end::Item-->
                        <!--begin::Item-->
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>


        <style>
            /* ===== SIMPLE CLEAN POS DESIGN ===== */
            .card .card-header {
                min-height: 50px !important;
            }


            /* Main Card */
            .card {
                border: 1px solid #e5e7eb !important;
                border-radius: 0 !important;
                background: #ffffff !important;
                box-shadow: none !important;
            }

            /* Card Header - Simple Dark */
            .card-header {
                background: #1f2937 !important;
                border-bottom: none !important;
                padding: 10px 30px !important;
            }

            .card-header .card-title {
                font-size: 16px;
                font-weight: 600;
                color: #ffffff !important;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin: 0;
            }

            /* Card Body */
            .card-body {
                padding: 30px !important;
                background: #fafafa;
            }

            /* Form Container */
            .card-body .row {
                background: #ffffff;
                padding: 30px;
                border: 1px solid #e5e7eb;
            }

            /* Form Labels - Simple */
            .form-label {
                font-size: 13px;
                font-weight: 600;
                margin-bottom: 6px;
                color: #374151;
                text-transform: uppercase;
                letter-spacing: 0.3px;
            }

            .form-label .text-danger {
                color: #dc2626;
                margin-left: 3px;
            }

            /* Input Fields - Clean & Simple */
            .form-control,
            .form-select {
                border: 1px solid #d1d5db !important;
                border-radius: 0 !important;
                background: #ffffff !important;
                padding: 10px 14px !important;
                font-size: 14px;
                color: #374151;
                font-weight: 400;
                transition: border-color 0.2s ease;
            }

            .form-control:hover,
            .form-select:hover {
                border-color: #9ca3af !important;
            }

            .form-control:focus,
            .form-select:focus {
                background: #ffffff !important;
                border-color: #6b7280 !important;
                box-shadow: none !important;
                outline: none;
            }

            .form-control::placeholder {
                color: #9ca3af;
                font-size: 13px;
            }

            /* Textarea */
            textarea.form-control {
                resize: vertical;
                min-height: 50px;
            }

            /* File Input - Simple */
            input[type="file"].form-control {
                padding: 9px 14px !important;
                cursor: pointer;
                background: #f9fafb !important;
                border-style: dashed !important;
            }

            input[type="file"].form-control:hover {
                border-color: #6b7280 !important;
                background: #ffffff !important;
            }

            input[type="file"].form-control::-webkit-file-upload-button {
                background: #374151;
                color: white;
                border: none;
                padding: 6px 16px;
                border-radius: 0;
                cursor: pointer;
                font-weight: 600;
                font-size: 12px;
                text-transform: uppercase;
                margin-right: 12px;
            }

            input[type="file"].form-control::-webkit-file-upload-button:hover {
                background: #1f2937;
            }

            /* Invalid Feedback */
            .invalid-feedback {
                font-size: 12px;
                font-weight: 500;
                margin-top: 5px;
                color: #dc2626;
            }

            .form-control.is-invalid,
            .form-select.is-invalid {
                border-color: #dc2626 !important;
                background: #fef2f2 !important;
            }

            /* Button Container */
            .text-end {
                margin-top: 0;
                margin-left: -30px;
                margin-right: -30px;
                margin-bottom: -30px;
                padding: 20px 30px;
                background: #f3f4f6;
                border-top: 1px solid #e5e7eb;
            }

            /* Buttons - Simple & Clean */
            .btn {
                border-radius: 0 !important;
                font-weight: 600;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                padding: 11px 28px !important;
                border: none !important;
                transition: all 0.2s ease;
            }

            .btn:hover {
                opacity: 0.9;
            }

            .btn:active {
                opacity: 1;
            }

            /* Success Button */
            .btn-success {
                background: #16a34a !important;
                color: #fff !important;
            }

            .btn-success:hover {
                background: #15803d !important;
            }

            /* Secondary Button */
            .btn-secondary {
                background: #6b7280 !important;
                color: #fff !important;
            }

            .btn-secondary:hover {
                background: #4b5563 !important;
            }

            /* Primary Button */
            .btn-primary {
                background: #2563eb !important;
                color: #fff !important;
            }

            .btn-primary:hover {
                background: #1d4ed8 !important;
            }

            /* Danger Button */
            .btn-danger {
                background: #dc2626 !important;
                color: #fff !important;
            }

            .btn-danger:hover {
                background: #b91c1c !important;
            }

            /* Column Spacing */
            .col-md-6 {
                margin-bottom: 20px;
            }

            .mb-3 {
                margin-bottom: 0 !important;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .card-body {
                    padding: 20px !important;
                }

                .card-body .row {
                    padding: 20px;
                }

                .card-header {
                    padding: 16px 20px !important;
                }

                .card-header .card-title {
                    font-size: 14px;
                }

                .btn {
                    padding: 10px 24px !important;
                    font-size: 12px;
                    width: 100%;
                    margin-bottom: 10px;
                }

                .text-end {
                    text-align: center !important;
                    padding: 16px 20px;
                    margin-left: -20px;
                    margin-right: -20px;
                    margin-bottom: -20px;
                }

                .form-label {
                    font-size: 12px;
                }

                .form-control,
                .form-select {
                    font-size: 13px;
                    padding: 9px 12px !important;
                }
            }

            /* Print Support */
            @media print {

                .btn,
                .text-end {
                    display: none;
                }

                .card {
                    border: none !important;
                }

                .card-body {
                    padding: 0 !important;
                }
            }
        </style>


        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container">
                <!--begin::Card-->
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header">
                        <h4 class="card-title  mb-0">Visa Edit</h4>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <form id="purchaseForm" action="{{ route('visa.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row" style="padding: 0px!important; border:none!important;">

                                <!-- ===== ROW 1 : MAIN FORM (col-md-8) ===== -->
                                <div class="col-md-8">

                                    <h3>Visa Information</h3>

                                    <div class="row">
                                        <div class="col-md-12 mt-4">
                                            <h3>Visa Content</h3>
                                        </div>


                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="title" placeholder="Title"
                                                value="{{ $data->title }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Visa Category <span
                                                    class="text-danger">*</span></label>
                                            <select name="visa_category" id="visa_category" class="form-select">
                                                <option value="">Select One</option>
                                                @foreach ($visaCategories as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $data->visa_category_id == $item->id ? 'selected' : '' }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('visa_category')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Processing Time <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="processing_time"
                                                placeholder="Processing Time" value="{{ $data->processing_time }}">
                                            @error('processing_time')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Maximum Stays<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="maximum_stays"
                                                placeholder="Maximum Stays" value="{{ $data->maximum_stays }}">
                                            @error('maximum_stays')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Validity <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="validity"
                                                placeholder="Validity " value="{{ $data->validity }}">
                                            @error('validity')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Visa Mode <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="visa_mode"
                                                placeholder="Visa Mode" value="{{ $data->visa_mode }}">
                                            @error('visa_mode')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Cost Summary <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="cost_summary"
                                                placeholder="Cost Summary" value="{{ $data->cost_summary }}">
                                            @error('cost_summary')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <h3>FAQs</h3>
                                        <div id="faq-wrapper" style="border:none">
                                            @foreach ($faqs as $faq)
                                                <div class="row faq-row mb-2" style="padding:10px; border:none">
                                                    <div class="col-md-5 mb-2">
                                                        <input type="text" class="form-control" name="faq_qusation[]"
                                                            value="{{ $faq->quesation }}" placeholder="Faq Question">
                                                    </div>

                                                    <div class="col-md-5 mb-2">
                                                        <input type="text" class="form-control" name="faq_answer[]"
                                                            value="{{ $faq->answer }}" placeholder="Faq Answer">
                                                    </div>

                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger remove-faq"
                                                            style="padding: 5px 0; font-size: 15px; font-weight: bold;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div
                                                class="col-md-12 d-flex align-items-center justify-content-center faq-row mb-2">
                                                <button type="button" class="btn btn-primary add-faq"
                                                    style="padding: 5px 0; font-size: 15px; font-weight: bold;">Add
                                                    New+</button>
                                            </div>
                                        </div>
                                        <h3 class="mb-3">Required Documents</h3>
                                        <div id="required-doc-wrapper" style="border:none">
                                            @foreach ($requiredDocs as $doc)
                                                <div class="row required-doc-row mb-2" style="padding:10px; border:none">
                                                    <div class="col-md-10 mb-2">
                                                        <input type="text" class="form-control" name="required_doc[]"
                                                            value="{{ $doc->document_name }}"
                                                            placeholder="Enter Required Document Name">
                                                    </div>

                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger remove-required-doc"
                                                            style="padding: 5px 0; font-size: 15px; font-weight: bold;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div
                                                class="col-md-12 d-flex align-items-center justify-content-center required-doc-row mb-2">
                                                <button type="button" class="btn btn-primary add-required-doc"
                                                    style="padding: 5px 0; font-size: 15px; font-weight: bold;">Add
                                                    New+</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h3>Country</h3>
                                    <div class="image-box">
                                        <select name="country_id" id="country_id" class="form-select">
                                            <option value="">Select One</option>
                                            @foreach ($countries as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $data->country_id == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <h3>Featured Image</h3>
                                    <div class="image-box">
                                        <input type="file" class="form-control" name="feature_image">
                                        @if ($data->feature_image)
                                            <img src="{{ asset('uploads/visa/' . $data->feature_image) }}"
                                                alt="Featured Image" class="img-fluid mt-2" style="height: 100px">
                                        @endif

                                        @error('feature_image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        <button type="submit" id="save_btn" class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>

                                </div>
                            </div>

                            <!-- ===== ROW 2 : IMAGE GALLERY (col-md-4) ===== -->




                        </form>
                    </div>

                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
@endsection


@push('script')
    <!-- jQuery (FULL version, not slim) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Bootstrap (required for summernote UI) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>



    <script>
        $(document).ready(function() {



            $('#summernote').summernote({
                height: 150
            });
        });
    </script>
    <script>
        // Delete existing image via AJAX
        $(document).on('click', '.delete-existing-image', function() {
            let row = $(this).closest('.existing-image');
            let imageId = row.data('id');

            if (confirm('Are you sure you want to delete this image?')) {
                $.ajax({
                    url: "{{ route('destination.image.delete') }}", // Define this route
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: imageId
                    },
                    success: function(response) {
                        if (response.success) {
                            row.remove(); // Remove from DOM
                        } else {
                            alert('Something went wrong.');
                        }
                    },
                    error: function() {
                        alert('Something went wrong.');
                    }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.add-faq', function() {
                let html = `
                    <div class="row faq-row mb-2" style="padding:10px; border:none">
                        <div class="col-md-5 mb-2">
                            <input type="text" class="form-control" name="faq_qusation[]" placeholder="Faq Qusation">
                        </div>
                        <div class="col-md-5 mb-2">
                            <input type="text" class="form-control" name="faq_answer[]" placeholder="Faq Answer">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-faq" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#faq-wrapper').prepend(html);
            });

            // Remove image field
            $(document).on('click', '.remove-faq', function() {
                $(this).closest('.faq-row').remove();
            });
            $(document).on('click', '.add-required-doc', function() {
                let html = `
                    <div class="row required-doc-row mb-2" style="padding:10px; border:none">
                        <div class="col-md-10 mb-2">
                            <input type="text" class="form-control" name="required_doc[]" placeholder="Enter Required Document Name">
                        </div>

                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-required-doc" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#required-doc-wrapper').prepend(html);
            });

            // Remove image field
            $(document).on('click', '.remove-required-doc', function() {
                $(this).closest('.required-doc-row').remove();
            });
        });
    </script>
@endpush
