@include('layouts.inc')

@php
    
    date_default_timezone_set('Asia/Jakarta');
    
    if (session()->has('ses_timer')) {
        $ses_timer = session()->get('ses_timer');
    } else {
        $ses_timer = '';
    }
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ARWANA TEST</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link href="{{ asset('admin/endusers/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <!-- Theme style -->
    <link href="{{ asset('admin/endusers/css/adminlte.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/endusers/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}"
        rel="stylesheet">
    <link href="{{ asset('admin/endusers/plugins/plugins/toastr/toastr.min.css') }}" rel="stylesheet">

    <link rel="stylesheet"
        href="{{ asset('admin/endusers/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('admin/endusers/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('admin/endusers/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/endusers/dist/css/adminlte.min.css') }}">
    <link href="{{ asset('admin/vendors/toastr/toastr.min.css') }}" rel="stylesheet">

    <style>
        .floattimer {
            position: fixed;
            width: 285px;
            height: 60px;
            bottom: 5vh;
            right: 10px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }
    </style>
</head>

<body class="hold-transition layout-top-nav layout-navbar-fixed accent-danger layout-footer-fixed">
    <!--<body class="nav-sm">-->
    <div class="wrapper">



        <a href="javascript:void(0)" class="floattimer btn btn-lg btn-danger" id="li_ses_timer" style="display:none;">
            <b>Sisa Waktu </b>
            <i class="fas fa-spinner fa-spin text-white"></i>
            <span id="time_countdown" class="mr-2 text-white" style="font-weight: bold;font-size:24px;"></span>

        </a>


        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="{{ asset('admin/production/images/logo-pt-arna.png') }}" alt=""
                width="240">
        </div>
        <div class="main_container">
            <!-- Main Sidebar -->
            @include('layouts.navbar')
            <!-- Left side column. contains the logo and sidebar -->
            <!-- top navigation Header-->
            {{-- @include('layouts.header') --}}
            <!-- /top navigation Header-->
            <!-- page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <div class="content-header">
                    <div class="container">
                        <div class="row mb-2">

                        </div><!-- /.row -->
                    </div><!-- /.container-fluid -->
                </div>
                <!-- /.content-header -->
                <section class="content">
                    @yield('content')
                </section>
            </div>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Control sidebar content goes here -->
            </aside>
            <!-- /.control-sidebar -->

            <!-- /page content -->
            @include('layouts.footer')
        </div>
    </div>


    <!-- jQuery -->
    <script src="{{ asset('admin/endusers/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/endusers/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/endusers/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/jquery-validation/additional.methods.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    {{-- <script src="{{ asset('admin/endusers/js/demo.js') }}"></script> --}}

    <script src="{{ asset('admin/endusers/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/js/iftech-id.js?' . date('Y-m-d H:i:s')) }}"></script>

    <script>
        $(document).ready(function() {
            if ('{{ $ses_timer }}' != '') {
                set_timer('{{ $ses_timer }}');
            } else {
                $("#li_ses_timer").hide();
                $("#li_sign_out").show();
            }
        });

        function hanyanumerik(id, value) {
            if (/([^-.0123456789]|)/g.test(value)) {
                $("#" + id).val(value.replace(/([^-.0123456789])/g, ''));
            }
        }


        @if (session('errors'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
        @if (Session::has('success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('success') }}");
        @endif
        @if (Session::has('error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
        @endif
    </script>

    @stack('js')
</body>

</html>
