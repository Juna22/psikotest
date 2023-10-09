<!-- Navbar -->
{{-- main-header navbar navbar-expand bg-danger bg-info navbar-light --}}
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <a href="{{ url('/') }}" class="navbar-brand">
        <img src="{{ asset('admin/production/images/logo-pt-arna.png') }}" alt="Logo" class="brand-image"
            style="opacity: .8;width:60px;height:auto;">
        <span class="brand-text font-weight-light"><b>PT Arwana Citramulia Tbk</b></span>
    </a>

    <!-- Right navbar links -->
    <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <!-- Messages Dropdown Menu -->
        {{-- <li class="nav-item dropdown" id="li_ses_timer" style="display:none;">
            <i class="fas fa-spinner fa-spin text-danger"></i>
            <span id="time_countdown" class="mr-2 text-danger" style="font-weight: bold;font-size:22px;"></span>
        </li> --}}
        <li class="nav-item dropdown" id="li_sign_out">
            <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)" onclick="logout();">
                <i class="fas fa-power-off text-danger"></i>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
