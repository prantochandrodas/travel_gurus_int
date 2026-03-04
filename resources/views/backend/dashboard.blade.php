@extends('layouts.backend')

@section('main')
    <style>
        .app-container {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .my-button {
            color: white;
            border: 1px solid white !important;
            padding: 4px 15px !important;
        }

        .my-button:hover {
            color: black;
            border-color: black;
        }

        .card-icon {
            color: white !important;
            font-size: 30px !important;
        }

        .card-background-icon {
            font-size: 90px !important;
            color: white !important;
        }

        .product-summary-card {
            background: linear-gradient(135deg, #ff5c5c, #ff7b7b);
            color: white;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .product-summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .dashboard-section-title {
            font-weight: 700;
            color: #444;
            margin-bottom: 20px;
            border-left: 5px solid #ff3b3b;
            padding-left: 10px;
        }

        .branch-card {
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .branch-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .branch-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0 0 0 100%;
        }

        .branch-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
            background: green;
            padding: 4px;
            border-radius: 5px;
        }

        .sale-info {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 12px;
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
        }

        .sale-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .sale-amount {
            font-size: 24px;
            font-weight: 800;
            color: #000000;
            font-size: 12px;
            opacity: 0.9;
        }

        .summary-card {
            border-radius: 12px;
            padding: 25px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .summary-card::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .summary-title {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .summary-value {
            font-size: 32px;
            font-weight: 800;
        }
    </style>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">

        </div>
    </div>
@endsection
@push('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "{{ __('messages.select_one') }}",
                allowClear: true,
                width: '100%' // make it responsive
            });
        });
    </script>
@endpush
