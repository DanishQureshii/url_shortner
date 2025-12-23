<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ env('APP_NAME') }} | Admin - Dashboard </title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('panel/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- daterange picker -->
    <link rel="stylesheet" href="{{ url('panel/plugins/daterangepicker/daterangepicker.css') }}">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{ url('panel/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="{{ url('panel/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ url('panel/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ url('panel/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ url('panel/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="{{ url('panel/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css') }}">
    <!-- BS Stepper -->
    <link rel="stylesheet" href="{{ url('panel/plugins/bs-stepper/css/bs-stepper.min.css') }}">
    <!-- dropzonejs -->
    <link rel="stylesheet" href="{{ url('panel/plugins/dropzone/min/dropzone.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('panel/dist/css/adminlte.min.css') }}">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ url('panel/plugins/toastr/toastr.min.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body class="sidebar-mini accent-info ">

    <style>
        body {
            font-family: 'Public Sans', sans-serif;
        }

        .content-header .breadcrumb {
            display: none;
        }

        th,
        td {
            white-space: nowrap;
        }

        .table.text-center,
        .table.text-center td,
        .table.text-center th {
            text-align: left !important;
        }

        .nav-pills .nav-link:not(.active):hover {
            color: #ff36b8;
        }

        .table-responsive {
            border-radius: 20px;
        }

        .content-wrapper {
            background: #fff;
        }

        .text-capitalize {
            background: linear-gradient(to right, #0cebeb, #20e3b2, #29ffc6);
        }

        .text-dark {
            padding: 8px 25px !important;
            font-family: 'Public Sans', sans-serif !important;
            border: 1px solid #dbf7e9;
            letter-spacing: 1px;
            font-weight: 700
        }

        @media (min-width: 1200px) .col-lg-3 .small-box h3,
        .col-md-3 .small-box h3,
        .col-xl-3 .small-box h3 {
            font-size: 1.9rem !important;
        }

        .small-box h3 {
            font-size: 1.7rem;
            font-weight: 700;
            margin: 0 0 10px 0;
            padding: 0;
            white-space: nowrap;
        }

        @media (max-width: 767.98px) {
            .small-box .icon {
                display: block;
            }

            .small-box>.inner {
                padding: 10px;
                text-align: left;
            }
        }

        .sidebar-dark-info .nav-sidebar>.nav-item>.nav-link.active,
        .sidebar-light-info .nav-sidebar>.nav-item>.nav-link.active {
            color: rgb(0, 167, 111) !important;
            background-color: rgba(0, 167, 111, 0.08) !important;
            box-shadow: none;
            /*border-radius: 25px;*/
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
            font-weight: 500;
            width: 98%;

        }

        .nav-link {
            color: rgb(99, 115, 129) !important;
            letter-spacing: 0.5px;
            margin-top: 2px;
            padding: 0.8rem 1rem;
        }

        .user-panel {
            background: linear-gradient(45deg, #316d77b3, #5f2e6f9e);
            padding-top: 15px;
            color: white;
            border-radius: 15px;
        }

        .d-block {
            color: white !important;
            font-weight: bold;
        }

        .nav-item>.nav-link.active {
            background-color: rgb(2 0 0 / 82%) !important;
            color: #212529;
        }

        .text-dark {
            display: inline-block;
            width: fit-content;
            background: #fff;
            margin-top: 10px;
            padding: 8px 25px;
            border-radius: 35px;
            border: 1px solid #eee;
            margin-bottom: 15px;
            text-align: left;
            color: rgba(118, 118, 118, 1.0) !important;
            font-size: 22px !important;
            font-weight: 600;
            font-family: sans-serif;
            padding: 15px 20px 16px 20px;

        }

        .btn-danger {
            color: #fff;
            background: linear-gradient(to right, #fb5155 0, #f92a75 50%, #fb5155 100%);
            box-shadow: none;
            padding: 7px 24px;
            font-weight: bold;
        }

        .btn-success {
            color: #fff;
            background: linear-gradient(to right, #2aa245 0, #28a444 50%, #1f8236 100%);
            box-shadow: none;
            padding: 7px 24px;
            font-weight: bold;
            border: none;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(to right, #2aa245 0, #28a444 50%, #1f8236 100%);
            box-shadow: none;
            padding: 7px 24px;
            font-weight: bold;
            border: none;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: rgb(0, 167, 111) !important;
        }

        .dashboard_main_headings {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #222;
            /* font-family: 'Rubik', sans-serif; */
            margin-bottom: 20px;

        }
    </style>

    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark navbar-info" style="background: #dbf7e9 !important; height: 60px; box-shadow: 0 2px 4px rgb(33 33 33 / 20%);">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>


            <ul class="navbar-nav center" style="margin: auto;">
                <li class="nav-item">
                    @if(Auth::guard('super_admin')->check())
                    <span class="nav-link">
                        Welcome, {{ Auth::guard('super_admin')->user()->name }}
                    </span>
                    @endif
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fas fa-user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right d-none">
                        <span class="dropdown-item dropdown-header">Last Login</span>

                        <p class="dropdown-item">
                            <a href="{{ url('admin-panel/logout') }}">
                                <i class="icon-power"></i> Logout
                            </a>
                        </p>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <div class="container">
            @yield('content')
        </div>

    </div>


    <aside class="main-sidebar elevation-4 sidebar-light-info sidebar-bg">

        <a href="{{ url('/super-admin-panel/dashboard') }}" class="brand-link navbar-info" style="background: #000 !important;">
            <center>
                <p style="color: #fff;">URL Shortner</p>
            </center>
        </a>

        <li class="nav-item bg-blue" style="list-style: none;">
            <a href="{{ url('/super-admin-panel/dashboard') }}" class="nav-link">
                <p>Super Admin Dashboard</p>
            </a>
        </li>

        <li class="nav-item bg-blue" style="list-style: none;">
            <a href="{{ url('super-admin-panel/logout') }}" class="nav-link">
                <p>Logout</p>
            </a>
        </li>

    </aside>


    <!-- jQuery -->
    <script src="{{ url('panel/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ url('panel/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ url('panel/dist/js/adminlte.min.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ url('panel/dist/js/demo.js') }}"></script>
    <!-- Page specific script -->
    <script src="{{ url('panel/dist/js/pages/dashboard2.js') }}"></script>
    <!-- Toastr -->
    <script src="{{ url('panel/plugins/toastr/toastr.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    @if(Session::has('success'))
    <script>
        toastr.success("{{ Session::get('success') }}");
    </script>
    @endif

    @if(Session::has('warning'))
    <script>
        toastr.warning("{{ Session::get('warning') }}");
    </script>
    @endif

    @if(Session::has('error'))
    <script>
        toastr.error("{{ Session::get('error') }}");
    </script>
    @endif

    @if(Session::has('info'))
    <script>
        toastr.info("{{ Session::get('info') }}");
    </script>
    @endif

</body>

</html>