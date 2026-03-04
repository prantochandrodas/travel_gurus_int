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
                        Hotel</h1>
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
                        <li class="breadcrumb-item text-muted"> Hotel Edit</li>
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

            .tagify {
                width: 100%;
            }

            .tagify {
                border: 1px solid #d1d5db !important;
                padding: 6px 8px !important;
                min-height: 42px;
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                background: #ffffff !important;
            }

            .tagify__input {
                margin: 0 !important;
                padding: 5px !important;
            }

            .tagify__tag {
                margin: 4px 5px 4px 0 !important;
            }

            .tagify.form-control {
                padding: 5px 8px !important;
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
                        <h4 class="card-title  mb-0">Hotel Edit</h4>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <form id="purchaseForm" action="{{ route('tour.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row" style="padding: 0px!important; border:none!important;">

                                <!-- ===== ROW 1 : MAIN FORM (col-md-8) ===== -->
                                <!-- ===== ROW 1 : MAIN FORM (col-md-8) ===== -->
                                <div class="col-md-8">

                                    <h3>Hotel Information</h3>

                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="title"
                                                placeholder="Enter Tour Title" value="{{ $data->title }}">
                                            @error('title')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Label <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="label"
                                                placeholder="Enter Label" value="{{ $data->label }}">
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

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Feature Image <span
                                                    class="text-danger">*</span></label>
                                            <input type="file" class="form-control" name="feature_image">
                                            <img src="{{ asset('/uploads/tour/' . $data->feature_image) }}" class="mt-2"
                                                style="width: 100px" alt="feature image">
                                            @error('feature_image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>




                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">YouTube Video Thumbnail </label>
                                            <input type="file" class="form-control" name="youtube_thumbnail">
                                            @if ($data->youtube_thumbnail)
                                                <img src="{{ asset('/uploads/tour/' . $data->youtube_thumbnail) }}"
                                                    class="mt-2" style="width: 100px" alt="feature image">
                                            @endif

                                            @error('youtube_thumbnail')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">YouTube Video URL </label>
                                            <input type="text" class="form-control" name="youtube_url"
                                                placeholder="Enter YouTube Video URL" value="{{ $data->youtube_url }}">

                                            @error('youtube_url')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Tour Price </label>
                                            <input type="number" class="form-control" name="price"
                                                placeholder="Enter Tour Price" value="{{ $data->price }}">
                                            @error('price')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Sub Destination</label>
                                            <input name="sub_destination" id="sub_destination"
                                                value='@json($data->subDestinations->map(fn($item) => ['value' => $item->name]))'>
                                            @error('sub_destination')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>


                                        <div class="col-md-12 mt-4">
                                            <h3>Minimum/Maximum People</h3>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Tour Min People </label>
                                            <input type="number" class="form-control" name="min_people"
                                                placeholder="Tour Min People" value="{{ $data->min_people }}">
                                            @error('min_people')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Tour Max People</label>
                                            <input type="number" class="form-control" name="max_people"
                                                placeholder="Tour Max People" value="{{ $data->max_people }}">
                                            @error('max_people')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Minimum advance reservations</label>
                                            <input type="number" class="form-control" name="advance_reservations"
                                                placeholder="Ex:3" value="{{ $data->advance_reservations }}">
                                            @error('advance_reservations')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Cancellation</label>
                                            <input type="text" class="form-control" name="cancellation"
                                                placeholder="Cancellation" value="{{ $data->cancellation }}">
                                            @error('cancellation')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Tour Duration (Days)</label>
                                            <input type="number" class="form-control" name="tour_duration"
                                                placeholder="Tour Duration (Days)" value="{{ $data->duration }}">
                                            @error('tour_duration')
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


                                        <div class="col-md-12 mt-4">
                                            <h3>Location</h3>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label class="form-label">Address </label>
                                            <textarea name="address" id="address" cols="30" rows="3" class="form-control"
                                                placeholder="Enter Address">{{ $data->address }}</textarea>
                                            @error('address')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Country <span class="text-danger">*</span></label>
                                            <select name="country_id" id="country_id" class="form-select select2">
                                                <option value="">Select One</option>
                                                @foreach ($countries as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $item->id == $data->country_id ? 'selected' : '' }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('country_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">State </label>
                                            <select name="state_id" id="state_id" class="form-select select2">
                                                <option value="">Select One</option>
                                                @foreach ($states as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $item->id == $data->state_id ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('state_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">City </label>
                                            <select name="city_id" id="city_id" class="form-select select2">
                                                <option value="">Select One</option>
                                                @foreach ($cities as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $item->id == $data->city_id ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('city_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Zip/Postal </label>
                                            <input type="text" class="form-control" name="zip_postal_code"
                                                placeholder="Enter Zip Code" value="{{ $data->zip_postal_code }}">
                                            @error('zip_postal_code')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Latitude </label>
                                            <input type="text" class="form-control" name="latitude"
                                                placeholder="Enter Latitude" value="{{ $data->latitude }}">
                                            @error('latitude')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Longitude </label>
                                            <input type="text" class="form-control" name="longitude"
                                                placeholder="Enter Longitude" value="{{ $data->longitude }}">
                                            @error('longitude')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h3>Category</h3>
                                    <div class="image-box">
                                        <select name="category_id" id="category_id" class="form-select">
                                            <option value="">Select One</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == $data->category_id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div
                                        style="display: flex; justify-content: space-between; margin-top:20px; margin-bottom:20px;">
                                        <h3>Destination</h3>
                                        <button type="button" class="btn btn-primary btn-sm add-destination">
                                            Add Destination
                                        </button>
                                    </div>

                                    <div id="destination-wrapper">
                                        @forelse ($data->destinations as $selected)
                                            <div class="image-box mt-3 destination-row">
                                                <div class="row  align-items-center mb-2"
                                                    style="margin:0; padding:0; border:none">
                                                    <div class="col-9 p-0">
                                                        <select name="destination_id[]" class="form-select">
                                                            <option value="">Select One</option>
                                                            @foreach ($destinations as $item)
                                                                <option value="{{ $item->id }}"
                                                                    {{ $item->id == $selected->destination_id ? 'selected' : '' }}>
                                                                    {{ $item->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-2 d-flex">
                                                        <button type="button"
                                                            class="btn btn-danger remove-destination w-100 d-flex justify-content-center align-items-center"
                                                            style="height:38px;font-size:18px;">
                                                            ×
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="image-box destination-row">
                                                {{-- যদি আগে কিছু না থাকে --}}
                                                <div class="row  align-items-center mb-2 p-0 m-0" style="border:none">
                                                    <div class="col-9 p-0">
                                                        <select name="destination_id[]" class="form-select">
                                                            <option value="">Select One</option>
                                                            @foreach ($destinations as $item)
                                                                <option value="{{ $item->id }}">{{ $item->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforelse



                                    </div>

                                    @foreach ($attributes as $attribute)
                                        <h3 class="mb-3">Attribute: {{ $attribute->name }}</h3>

                                        <div class="p-3 mb-4" style="background:#fff">

                                            @foreach ($attribute->terms as $term)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="attributes[{{ $attribute->id }}][]"
                                                        value="{{ $term->id }}" id="term_{{ $term->id }}"
                                                        {{ in_array($term->id, $selectedTerms) ? 'checked' : '' }}>

                                                    <label class="form-check-label" for="term_{{ $term->id }}"
                                                        style="color:black; font-size:15px">
                                                        {{ $term->name }}
                                                    </label>
                                                </div>
                                            @endforeach

                                        </div>
                                    @endforeach
                                    <h3>Destination Image Gallery</h3>
                                    <div class="mt-3 d-flex">
                                        @foreach ($images as $img)
                                            <div class="col-md-4 mb-3 position-relative existing-image"
                                                data-id="{{ $img->id }}">
                                                <img src="{{ asset('/uploads/tour_gallery/' . $img->image) }}"
                                                    style="width: 100%; object-fit:cover; border:1px solid #ddd; border-radius:4px;"
                                                    alt="Hotel Image">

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
    <!-- jQuery প্রথমে -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Bootstrap (Summernote UI এর জন্য) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote CSS + JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
    <script>
        var input = document.querySelector('#sub_destination');

        new Tagify(input, {
            delimiters: ",",
            dropdown: {
                enabled: 0
            }
        });
    </script>
    <script>
        $(document).ready(function() {

            // Add destination
            $(document).on('click', '.add-destination', function() {
                let html = `
                         <div class="image-box mt-3 destination-row">
                         <div class="row  align-items-center mb-2" style="margin:0; padding:0; border:none">
                        <div class="col-9 p-0">
                            <select name="destination_id[]" class="form-select">
                                <option value="">Select One</option>
                                @foreach ($destinations as $item)
                                    <option value="{{ $item->id }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-2 d-flex">
                            <button type="button"
                                class="btn btn-danger remove-destination w-100 d-flex justify-content-center align-items-center"
                                style="height: 38px; font-size: 18px;">
                                ×
                            </button>
                        </div>
                    </div>
                    </div>
                    `;
                $('#destination-wrapper').append(html);
            });

            // Remove destination
            $(document).on('click', '.remove-destination', function() {
                $(this).closest('.destination-row').remove();
            });
            $(document).on('click', '.delete-existing-image', function() {
                let row = $(this).closest('.existing-image');
                let imageId = row.data('id');

                if (confirm('Are you sure you want to delete this image?')) {
                    $.ajax({
                        url: "{{ route('tour.image.delete') }}", // Define this route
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
            // Summernote initialization
            $('#summernote').summernote({
                height: 150
            });

            // Select2 init
            $('.select2').select2({
                placeholder: "Select One",
                allowClear: true,
                width: '100%'
            });

            // Country change → City load by country
            $('#country_id').on('change', function() {
                let countryId = $(this).val();

                if (countryId) {

                    // 🔹 Load State
                    $.ajax({
                        url: '/admin/get-state/' + countryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#state_id').empty().append(
                                '<option value="">Select One</option>');
                            $.each(data.data, function(key, value) {
                                $('#state_id').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });

                    // 🔹 Load City by Country
                    $.ajax({
                        url: '/admin/get-city-by-country/' + countryId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#city_id').empty().append(
                                '<option value="">Select One</option>');
                            $.each(data.data, function(key, value) {
                                $('#city_id').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });

                } else {
                    $('#state_id').empty().append('<option value="">Select One</option>');
                    $('#city_id').empty().append('<option value="">Select One</option>');
                }
            });


            // State change → City refine by state + country
            $('#state_id').on('change', function() {

                let stateId = $(this).val();
                let countryId = $('#country_id').val();

                if (stateId && countryId) {
                    $.ajax({
                        url: '/admin/get-city-by-state/' + countryId + '/' + stateId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#city_id').empty().append(
                                '<option value="">Select One</option>');
                            $.each(data.data, function(key, value) {
                                $('#city_id').append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        }
                    });
                }
            });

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
        });
    </script>


    {{-- <script>
        $(document).ready(function() {



            $('#summernote').summernote({
                height: 150
            });
        });
    </script>
    <script>
        $(document).ready(function() {

            // Add new image field
            $(document).on('click', '.add-image', function() {
                let html = `
                    <div class="row image-row mb-2">
                        <div class="col-md-10 mb-2">
                            <input type="file" class="form-control" name="image[]">
                        </div>
                        <div class="col-md-2 d-flex align-items-center">
                            <!-- New row has remove (×) button -->
                            <button type="button" class="btn btn-danger remove-image" style=" padding: 5px 0; font-size: 20px; font-weight: bold;">&times;</button>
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
    </script> --}}
@endpush
