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
                        Activities Edit</h1>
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
                        <li class="breadcrumb-item text-muted"> Activities Edit</li>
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
                font-size: 15px;
                font-weight: 700;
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
                    font-size: 15px;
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
                        <h4 class="card-title  mb-0">Activities Edit</h4>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body py-4" style="padding: 0">
                        <form id="purchaseForm" action="{{ route('activities.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row gap-2"
                                style="display: flex; justify-content: center; padding: 0px!important; border:none!important;">

                                <!-- ===== ROW 1 : MAIN FORM (col-md-8) ===== -->
                                <div class="col-md-7">


                                    <div class="row">
                                        <div class="col-md-12 mt-4">
                                            <h3>Activities Content</h3>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="title" placeholder="Title"
                                                value="{{ $data->title }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Label <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="label" placeholder="Label"
                                                value="{{ $data->label }}">
                                            @error('label')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Content</label>
                                            <textarea name="content" id="summernote" class="form-control" placeholder="Content">{!! $data->content !!}</textarea>
                                            @error('content')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">YouTube Video Thumbnail </label>
                                            <input type="file" class="form-control" name="youtube_thumbnail"
                                                placeholder="YouTube Video Thumbnail">
                                            <img src="{{ asset('/uploads/activities/' . $data->youtube_thumbnail) }}"
                                                class="mt-2" style="width: 100px" alt="favicon">
                                            @error('youtube_thumbnail')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">YouTube Video URL </label>
                                            <input type="text" class="form-control" name="youtube_url"
                                                placeholder="YouTube Video URL" value="{{ $data->youtube_url }}">
                                            @error('youtube_url')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">FAQs </label>
                                            <input type="text" class="form-control" name="faq_title"
                                                placeholder="Faq Title" value="{{ $data->faq_title }}">
                                            @error('faq_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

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

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Include </label>
                                            <input type="text" class="form-control" name="include_title"
                                                placeholder="Include Title" value="{{ $data->include_title }}">
                                            @error('include_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div id="include-wrapper" style="border:none">
                                            @foreach ($includs as $include)
                                                <div class="row include-row mb-2" style="padding:10px; border:none">
                                                    <div class="col-md-10 mb-2">
                                                        <input type="text" class="form-control" name="include_item[]"
                                                            value="{{ $include->includes_item }}"
                                                            placeholder="Enter Include Item">
                                                    </div>

                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger remove-include"
                                                            style="padding: 5px 0; font-size: 15px; font-weight: bold;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div
                                                class="col-md-12 d-flex align-items-center justify-content-center include-row mb-2">
                                                <button type="button" class="btn btn-primary add-include"
                                                    style="padding: 5px 0; font-size: 15px; font-weight: bold;">Add
                                                    New+</button>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Exclude </label>
                                            <input type="text" class="form-control" name="exclude_title"
                                                placeholder="Exclude Title" value="{{ $data->excludes_title }}">
                                            @error('exclude_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div id="exclude-wrapper" style="border:none">
                                            @foreach ($excludes as $exclude)
                                                <div class="row exclude-row mb-2" style="padding:10px; border:none">
                                                    <div class="col-md-10 mb-2">
                                                        <input type="text" class="form-control" name="exclude_item[]"
                                                            value="{{ $exclude->excludes_item }}"
                                                            placeholder="Enter Exclude Item">
                                                    </div>

                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger remove-exclude"
                                                            style="padding: 5px 0; font-size: 15px; font-weight: bold;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div
                                                class="col-md-12 d-flex align-items-center justify-content-center exclude-row mb-2">
                                                <button type="button" class="btn btn-primary add-exclude"
                                                    style="padding: 5px 0; font-size: 15px; font-weight: bold;">Add
                                                    New+</button>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Highlights </label>
                                            <input type="text" class="form-control" name="highlights_title"
                                                placeholder="Highlights Title" value="{{ $data->highlights_title }}">
                                            @error('highlights_title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div id="highlights-wrapper" style="border:none">
                                            @foreach ($highlights as $highlight)
                                                <div class="row highlights-row mb-2" style="padding:10px; border:none">
                                                    <div class="col-md-10 mb-2">
                                                        <input type="text" class="form-control"
                                                            name="highlights_item[]"
                                                            value="{{ $highlight->highlights_item }}"
                                                            placeholder="Enter Highlights Item">
                                                    </div>

                                                    <div class="col-md-2 d-flex align-items-center">
                                                        <button type="button" class="btn btn-danger remove-highlights"
                                                            style="padding: 5px 0; font-size: 15px; font-weight: bold;">
                                                            &times;
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div
                                                class="col-md-12 d-flex align-items-center justify-content-center highlights-row mb-2">
                                                <button type="button" class="btn btn-primary add-highlights"
                                                    style="padding: 5px 0; font-size: 15px; font-weight: bold;">Add
                                                    New+</button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    {{-- ========== FACILITIES ========== --}}
                                    <h3 class="mb-3">Attribute: Facilities</h3>
                                    <div class="p-3 mb-4" style="background:#fff">
                                        @foreach ($facilities as $facility)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="facilities[]"
                                                    value="{{ $facility->id }}" id="facility_{{ $facility->id }}"
                                                    {{ in_array($facility->id, $storedFacilityIds ?? []) ? 'checked' : '' }}>

                                                <label class="form-check-label" for="facility_{{ $facility->id }}"
                                                    style="color: black; font-size: 15px">
                                                    {{ $facility->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <h3 class="mb-3">Attribute: Transports</h3>
                                    <div class="p-3 mb-4" style="background:#fff">
                                        @foreach ($transports as $transport)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="transports[]"
                                                    value="{{ $transport->id }}" id="transport_{{ $transport->id }}"
                                                    {{ in_array($transport->id, $storedTransportIds ?? []) ? 'checked' : '' }}>

                                                <label class="form-check-label" for="transport_{{ $transport->id }}"
                                                    style="color: black; font-size: 15px">
                                                    {{ $transport->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                    <h3>Feature Image</h3>
                                    <div class="row mb-2">
                                        <div class="col-md-12">
                                            <input type="file" class="form-control" name="feature_image">
                                            <img src="{{ asset('/uploads/activities/' . $data->feature_image) }}"
                                                class="mt-2" style="width: 100px" alt="favicon">
                                        </div>

                                    </div>
                                    <h3>Activities Image Gallery</h3>

                                    <div id="image-wrapper" class="mt-4">

                                        <!-- First Row -->
                                        <div class="row image-row mb-2">
                                            @foreach ($images as $img)
                                                <div class="col-md-4 mb-3 position-relative existing-image"
                                                    data-id="{{ $img->id }}">
                                                    <img src="{{ asset('/uploads/activitie_gallery/' . $img->image) }}"
                                                        style="width: 100%; object-fit:cover; border:1px solid #ddd; border-radius:4px;"
                                                        alt="Destination Image">

                                                    <!-- Delete Button (Top Right, subtle) -->
                                                    <button type="button" class="delete-existing-image position-absolute"
                                                        style="
                                                    top:5px;
                                                    right:18px;
                                                    padding: 2px 6px;
                                                    font-size:16px;
                                                    border-radius:50%;
                                                    background: rgba(0,0,0,0.5);
                                                    color: #fff;
                                                    border:none;
                                                    cursor:pointer;
                                                ">&times;</button>
                                                </div>
                                            @endforeach
                                            <div class="col-md-10">
                                                <input type="file" class="form-control" name="image[]"
                                                    accept="image/*">
                                            </div>
                                            <div class="col-md-2 d-flex align-items-center">
                                                <button type="button" class="btn btn-primary add-image">+</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Validation Errors -->
                                    @error('image')
                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                    @enderror
                                    @error('image.*')
                                        <span class="text-danger d-block mt-1">{{ $message }}</span>
                                    @enderror

                                    <div class="mt-4">
                                        <button type="submit" id="save_btn" class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>
                                </div>
                            </div>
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
                    url: "{{ route('activities.image.delete') }}", // Define this route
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
            $(document).on('click', '.add-image', function() {
                let html = `
                    <div class="row image-row mb-2">
                        <div class="col-md-10 mb-2">
                            <input type="file" class="form-control" name="image[]">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-image" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#image-wrapper').append(html);
            });

            // Remove image field
            $(document).on('click', '.remove-image', function() {
                $(this).closest('.image-row').remove();
            });
            // Add new image field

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

            $(document).on('click', '.add-include', function() {
                let html = `
                    <div class="row include-row mb-2" style="padding:10px; border:none">
                        <div class="col-md-10 mb-2">
                            <input type="text" class="form-control" name="include_item[]" placeholder="Enter Include Item">
                        </div>

                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-include" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#include-wrapper').prepend(html);
            });

            // Remove image field
            $(document).on('click', '.remove-include', function() {
                $(this).closest('.include-row').remove();
            });
            $(document).on('click', '.add-exclude', function() {
                let html = `
                    <div class="row exclude-row mb-2" style="padding:10px; border:none">
                        <div class="col-md-10 mb-2">
                            <input type="text" class="form-control" name="exclude_item[]" placeholder="Enter Exclude Item">
                        </div>

                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-exclude" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#exclude-wrapper').prepend(html);
            });

            // Remove image field
            $(document).on('click', '.remove-exclude', function() {
                $(this).closest('.exclude-row').remove();
            });

            $(document).on('click', '.add-highlights', function() {
                let html = `
                    <div class="row highlights-row mb-2" style="padding:10px; border:none">
                        <div class="col-md-10 mb-2">
                            <input type="text" class="form-control" name="highlights_item[]" placeholder="Enter Highlights Item">
                        </div>

                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-highlights" style=" padding: 5px 0; font-size: 15px; font-weight: bold;">&times;</button>
                        </div>
                    </div>
                    `;
                $('#highlights-wrapper').prepend(html);
            });

            // Remove image field
            $(document).on('click', '.remove-highlights', function() {
                $(this).closest('.highlights-row').remove();
            });

        });
    </script>
@endpush
