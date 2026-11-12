<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Hệ thống quản trị đặt phòng khách sạn Luxury Booking - SB Admin 2">
    <meta name="author" content="Luxury Booking Admin">
    <title>@yield('title', 'Quản Trị Hệ Thống Đặt Phòng Khách Sạn - SB Admin 2')</title>

    <!-- Custom fonts for SB Admin 2 template -->
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&subset=vietnamese" rel="stylesheet">

    <!-- Custom styles for SB Admin 2 template -->
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Custom styles for DataTables (tables.html) -->
    <link href="{{ asset('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            color: #3a3b45;
        }
        .table td, .table th {
            vertical-align: middle !important;
            font-variant-numeric: tabular-nums;
        }
        .table thead th {
            background-color: #f8f9fc;
            color: #4e73df;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom-width: 2px;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.04);
        }
        .admin-flat-navy {
            background-color: #0F172B !important;
        }
        .card {
            border: 1px solid #e5e7eb !important; /* taste-skill-ignore */
            border-radius: 6px !important;
            box-shadow: none !important; /* taste-skill-ignore */
        }
        .card-header {
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e5e7eb !important; /* taste-skill-ignore */
        }
        .topbar {
            border-bottom: 1px solid #e5e7eb !important; /* taste-skill-ignore */
        }
        .btn {
            transition: transform 140ms cubic-bezier(0.23, 1, 0.32, 1), background-color 180ms ease;
        }
        .btn:active:not(:disabled) {
            transform: scale(0.98);
        }
        .tabular-nums, .h5, h5, .h4, h4, .h3, h3, .text-xs, .badge, td, th {
            font-variant-numeric: tabular-nums;
        }
        .thumb-preview {
            width: 64px;
            height: 46px;
            object-fit: cover;
            border-radius: 0.35rem;
            border: 1px solid #e3e6f0; /* taste-skill-ignore */
            box-shadow: none; /* taste-skill-ignore */
        }
        .badge-pill-status {
            padding: 0.42em 0.78em;
            font-size: 0.76rem;
            font-weight: 700;
            border-radius: 999px;
            letter-spacing: 0.01em;
        }
        .sidebar .nav-item .nav-link {
            padding: 0.65rem 1rem;
            transition: color 0.15s ease, background-color 0.15s ease;
        }
        .sidebar .sidebar-heading {
            padding: 0 1rem;
            font-weight: 800;
            font-size: 0.68rem;
            letter-spacing: 0.06em;
        }
        /* Tối ưu hóa layout toàn trang & bảng vừa vặn 100% cho Admin */
        #content-wrapper {
            flex: 1 1 auto !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        /* Ngăn các nút bấm bị dính vào nhau khi rớt xuống nhiều dòng trên mọi kích thước màn hình */
        .d-flex.flex-wrap,
        .d-sm-flex {
            row-gap: 0.5rem;
            column-gap: 0.5rem;
        }
        .d-flex.flex-wrap > .btn,
        .d-flex.flex-wrap > a.btn,
        .d-sm-flex > div > .btn,
        .d-sm-flex > div > a.btn {
            margin: 3px 4px !important;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 0;
        }
        .table {
            width: 100% !important;
            margin-bottom: 0 !important;
        }
        .table td, .table th {
            padding: 0.65rem 0.65rem !important;
            font-size: 0.84rem;
            vertical-align: middle !important;
            word-break: normal;
            overflow-wrap: break-word;
        }
        /* Cột ID luôn có độ rộng chuẩn, chống co hẹp rớt dòng từng chữ */
        .table th:first-child,
        .table td:first-child,
        .col-id,
        .table th.col-id,
        .table td.col-id {
            width: 78px !important;
            min-width: 72px !important;
            white-space: nowrap !important;
            text-align: center !important;
        }
        /* Cột Thao tác / Chức năng luôn thoáng đẹp, không bị ép co hẹp */
        .table th:last-child,
        .table td:last-child,
        td.action-btn-group,
        .table td.action-btn-group,
        .action-btn-group {
            width: 135px !important;
            min-width: 120px !important;
            white-space: nowrap !important;
            text-align: center !important;
            vertical-align: middle !important;
        }
        .action-btn-group .btn,
        td:last-child .btn {
            margin: 2px 3px !important;
            padding: 0.32rem 0.55rem !important;
            font-size: 0.8rem !important;
            line-height: 1.25 !important;
            border-radius: 0.3rem;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            vertical-align: middle;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.15s ease-in-out;
            white-space: nowrap !important;
        }
        .action-btn-group .btn:hover,
        td:last-child .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .action-btn-group form.d-inline,
        .action-btn-group form,
        td:last-child form.d-inline,
        td:last-child form {
            display: inline-block !important;
            margin: 0 !important;
            padding: 0 !important;
            vertical-align: middle;
        }
        .action-btn-group form .btn,
        td:last-child form .btn {
            margin: 2px 3px !important;
        }
        /* Đảm bảo các ô input trong form-row / row luôn thẳng hàng tuyệt đối kể cả khi nhãn rớt dòng */
        .form-row > .form-group,
        .row > .form-group {
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-end !important;
        }
        .form-row > .form-group > label,
        .row > .form-group > label {
            margin-bottom: auto !important;
            padding-bottom: 0.35rem !important;
        }
        /* Khoảng cách thoáng đẹp cho các nút ở header, toolbar và filter */
        .page-heading-actions .btn + .btn {
            margin-left: 0.5rem;
        }
        .stat-subtext {
            font-size: 0.78rem;
            color: #858796;
        }
        .h5, h5, .text-xs {
            font-variant-numeric: tabular-nums;
        }
    </style>
    @yield('css')
</head>
