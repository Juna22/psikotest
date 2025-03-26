@include('layouts.inc')

@php
    date_default_timezone_set('Asia/Jakarta');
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

    <link rel="icon" type="image/x-icon" href="{{ asset('foto/arna-logo.png') }}">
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
    <link rel="stylesheet" href="{{ asset('admin/endusers/plugins/bs-stepper/css/bs-stepper.min.css') }}">
    <link href="{{ asset('admin/vendors/toastr/toastr.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/endusers/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/endusers/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/endusers/plugins/summernote/summernote-bs4.min.css') }}">

</head>

<body class="hold-transition sidebar-mini layout-fixed layout-footer-fixed layout-navbar-fixed">
    <div class="wrapper">

        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="{{ asset('admin/production/images/logo-pt-arna.png') }}" alt=""
                width="240">
        </div>

        @include('admin_layouts.admin_navbar')

        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-12">
                            {{-- <h5 class="text-secondary">{{ $head_title }}</h5> --}}
                        </div>
                    </div>
                </div>
            </section>
            <!-- /.content-header -->
            <section class="content">
                @yield('content')
            </section>

        </div>

        <div class="main_container">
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
    <script src="{{ asset('admin/endusers/plugins/bs-stepper/js/bs-stepper.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/endusers/js/iftech-id.js?' . date('Y-m-d H:i:s')) }}"></script>
    <script src="{{ asset('admin/endusers/plugins/summernote/summernote-bs4.min.js') }}"></script>

    <script>
        $(function() {
            $('.select2').select2();
            $('#summernote').summernote();
        });



        $(document).ready(function() {

        });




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
