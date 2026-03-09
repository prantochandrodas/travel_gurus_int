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
                        Agent Edit</h1>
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
                        <li class="breadcrumb-item text-muted"> Agent Edit</li>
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
                        <h4 class="card-title  mb-0">Agent Edit</h4>
                    </div>
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <form id="purchaseForm" action="{{ route('agent.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row" style="padding: 0px!important; border:none!important;">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" id="first_name"
                                        placeholder="Enter First Name" value="{{ $data->first_name }}">
                                    @error('first_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control" id="last_name"
                                        placeholder="Enter Last Name" value="{{ $data->last_name }}">
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        placeholder="Enter Email" value="{{ $data->email }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" id="phone"
                                        placeholder="Enter Mobile Number" value="{{ $data->mobile }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Address </label>
                                    <textarea name="address" id="address" cols="30" rows="3" class="form-control" placeholder="Address">{{ $data->address }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Country <span class="text-danger">*</span></label>
                                    <select name="country_id" id="country_id" class="form-select select2">
                                        <option value="">Select One</option>
                                        @foreach ($countries as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $data->country_id ? 'selected' : '' }}>{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">State </label>
                                    <select name="state_id" id="state_id" class="form-select select2">
                                        <option value="">Select One</option>
                                        @foreach ($states as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $data->state_id ? 'selected' : '' }}>{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('state_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">City </label>
                                    <select name="city_id" id="city_id" class="form-select select2">
                                        <option value="">Select One</option>
                                        @foreach ($cities as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $data->city_id ? 'selected' : '' }}>{{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('city_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Zip/Postal </label>
                                    <input type="text" class="form-control" name="zip_postal_code"
                                        placeholder="Enter Zip Code" value="{{ $data->zip_postal_code }}">
                                    @error('zip_postal_code')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Admin Commission (%) </label>
                                    <input type="text" class="form-control" name="admin_commission"
                                        placeholder="Enter Admin Commission (%)" value="{{ $data->admin_commission }}">
                                    @error('admin_commission')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12 mt-4">
                                    <h3>Agency Info</h3>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Agency Name </label>
                                    <input type="text" class="form-control" name="agency_name"
                                        placeholder="Enter Agency Name" value="{{ $agency->agency_name }}">
                                    @error('agency_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Agency Email </label>
                                    <input type="email" class="form-control" name="agency_email"
                                        placeholder="Enter Agency Email" value="{{ $agency->agency_email }}">
                                    @error('agency_email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Agency Phone </label>
                                    <input type="number" class="form-control" name="agency_phone"
                                        placeholder="Enter Agency Phone" value="{{ $agency->agency_phone }}">
                                    @error('agency_phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Agency Address </label>
                                    <input type="text" class="form-control" name="agency_address"
                                        placeholder="Enter Agency Address" value="{{ $agency->agency_address }}">
                                    @error('agency_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Agency Logo </label>
                                    <input type="file" class="form-control" name="agency_logo">
                                    <img src="{{ asset('/uploads/agency/' . $agency->logo) }}" class="mt-2"
                                        style="width: 100px" alt="Image">
                                    @error('agency_logo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Cover Photo </label>
                                    <input type="file" class="form-control" name="cover_photo">
                                    <img src="{{ asset('/uploads/agency/' . $agency->cover_photo) }}" class="mt-2"
                                        style="width: 100px" alt="Image">
                                    @error('cover_photo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Facebook Link </label>
                                    <input type="text" class="form-control" name="facebook_link"
                                        placeholder="Enter Facebook Link" value="{{ $agency->facebook_link }}">
                                    @error('facebook_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Twitter Link</label>
                                    <input type="text" class="form-control" name="twitter_link"
                                        placeholder="Enter Twitter Link" value="{{ $agency->twitter_link }}">
                                    @error('twitter_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Linkedin Link</label>
                                    <input type="text" class="form-control" name="linkedin_link"
                                        placeholder="Enter Linkedin Link" value="{{ $agency->linkedin_link }}">
                                    @error('linkedin_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Instagram Link</label>
                                    <input type="text" class="form-control" name="instagram_link"
                                        placeholder="Enter Instagram Link" value="{{ $agency->instagram_link }}">
                                    @error('instagram_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Youtube Link</label>
                                    <input type="text" class="form-control" name="youtube_link"
                                        placeholder="Enter Youtube Link" value="{{ $agency->youtube_link }}">
                                    @error('youtube_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12 mt-4">
                                    <h3>Agency Info</h3>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="username"
                                        placeholder="Enter Username" value="{{ $data->user_name }}">
                                    @error('username')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="password"
                                        placeholder="Enter Password">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="confirm_password"
                                        placeholder="Enter Confirm Password">
                                    @error('confirm_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>





                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Profile Picture <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="image">
                                    <img src="{{ asset('/uploads/marchant/' . $data->image) }}" class="mt-2"
                                        style="width: 100px" alt="Image">
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 ">
                                <input type="submit" class="btn btn-primary" value="Update">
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

    <script>
        $(document).ready(function() {

            // Summernote init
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



        });
    </script>
@endpush
