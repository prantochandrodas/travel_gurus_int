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
                        Destination Edit</h1>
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
                        <li class="breadcrumb-item text-muted"> Destination Edit</li>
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
                        <h4 class="card-title  mb-0">Destination Edit</h4>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <form id="purchaseForm" action="{{ route('destination.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row" style="padding: 0px!important; border:none!important;">

                                <!-- ===== ROW 1 : MAIN FORM (col-md-8) ===== -->
                                <div class="col-md-8">

                                    <h3>Destination Information</h3>

                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Destination <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="destination"
                                                placeholder="Destination" value="{{ $data->destination }}">
                                            @error('destination')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Feature Image <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" class="form-control" name="feature_image">
                                            <img src="{{ asset('/uploads/destination/' . $data->feature_image) }}"
                                                class="mt-2" style="width: 100px" alt="favicon">
                                            @error('feature_image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mt-4">
                                            <h3>Destination Content</h3>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="title" placeholder="Title"
                                                value="{{ $data->title }}">
                                            @error('title')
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

                                        <div class="col-md-12 mt-4">
                                            <h3>Location Information</h3>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Population</label>
                                            <input type="text" class="form-control" name="population"
                                                placeholder="Population" value="{{ $data->population }}">
                                            @error('population')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Capital City</label>
                                            <input type="text" class="form-control" name="capital_city"
                                                placeholder="Capital City" value="{{ $data->capital_city }}">
                                            @error('capital_city')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Language</label>
                                            <input type="text" class="form-control" name="language"
                                                placeholder="Language" value="{{ $data->language }}">
                                            @error('language')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Currency</label>
                                            <input type="text" class="form-control" name="currency"
                                                placeholder="Currency" value="{{ $data->currency }}">
                                            @error('Currency')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Short Description</label>
                                            <textarea name="short_description" class="form-control" cols="30" rows="10"
                                                placeholder="Short Description">{{ $data->short_description }}</textarea>
                                            @error('short_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h3>Destination Image Gallery</h3>
                                    <div class="row" style="border: none; padding:0px!important">
                                        @foreach ($images as $img)
                                            <div class="col-md-4 mb-3 position-relative existing-image"
                                                data-id="{{ $img->id }}">
                                                <img src="{{ asset('/uploads/destination_gallery/' . $img->image) }}"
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
                                    </div>
                                    <div id="image-wrapper" class="mt-4 image-box">

                                        <div class="row image-row align-items-center mb-2"
                                            style="margin:0; padding:0; border:none">
                                            <div class="col-9"
                                                style="padding-left:0px!important; padding-right:0px!important">
                                                <input type="file" class="form-control" name="image[]">
                                            </div>

                                            <div class="col-2 d-flex">
                                                <button type="button"
                                                    class="btn btn-primary w-100 add-image d-flex justify-content-center align-items-center"
                                                    style="height: 38px; font-size: 18px;">
                                                    +
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Validation errors -->
                                        @error('image')
                                            <span class="text-danger d-block mt-1">{{ $message }}</span>
                                        @enderror

                                        @error('image.*')
                                            <span class="text-danger d-block mt-1">{{ $message }}</span>
                                        @enderror

                                    </div>

                                    <div class="mt-4">
                                        <button type="submit" id="save_btn" class="btn btn-success w-100">
                                            Save
                                        </button>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4">

                                    <h3>Destination Image Gallery</h3>
                                    <div class="row">
                                        @foreach ($images as $img)
                                            <div class="col-md-4 mb-3 position-relative existing-image"
                                                data-id="{{ $img->id }}">
                                                <img src="{{ asset('/uploads/destination_gallery/' . $img->image) }}"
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
                                    </div>
                                    <div class="row mt-4">

                                        <div id="image-wrapper">
                                            <div class="row image-row mb-2">
                                                <div class="col-md-10 mb-2">
                                                    <input type="file" class="form-control" name="image[]">
                                                </div>
                                                <div class="col-md-2 d-flex align-items-center">
                                                    <button type="button" class="btn btn-primary add-image"
                                                        style="padding: 5px 0; font-size: 20px; font-weight: bold;">+</button>
                                                </div>
                                            </div>

                                            <!-- Show validation errors for image array -->
                                            @error('image')
                                                <span class="text-danger d-block mt-1">{{ $message }}</span>
                                            @enderror
                                            @error('image.*')
                                                <span class="text-danger d-block mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>



                                        <div class="mt-4">
                                            <button type="submit" id="save_btn" class="btn btn-success w-100">
                                                Save
                                            </button>
                                        </div>

                                    </div>

                                </div> --}}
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
    <style>
        .image-box {
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 6px;
            background: #fff;
        }

        .image-row {
            padding: 0;
            margin: 0;
        }
    </style>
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

            // Add new image field
            $(document).on('click', '.add-image', function() {
                let html = `
            <div class="row image-row mb-2 align-items-center" style="margin:0; padding:0; border:none">
                <div class="col-9 p-0">
                    <input type="file" class="form-control" name="image[]">
                </div>
                <div class="col-2 d-flex align-items-center">
                    <button type="button" class="btn btn-danger remove-image w-100 d-flex justify-content-center align-items-center" style="font-size:18px; height: 38px;">×</button>
                </div>
            </div>
        `;
                $('#image-wrapper').append(html);
            });

            // Remove image field
            $(document).on('click', '.remove-image', function() {
                $(this).closest('.image-row').remove();
            });

        });
    </script>
@endpush
