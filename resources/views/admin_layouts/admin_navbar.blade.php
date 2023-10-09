@include('admin_layouts.admin_menu')

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('admin/home') }}" class="nav-link text-danger">PT Arwana Citramulia Tbk</a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->


<aside class="main-sidebar main-sidebar-custom sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('admin/home') }}" class="brand-link bg-light">
        <img src="{{ asset('admin/production/images/logo-pt-arna.png') }}" alt="Logo" class="brand-image"
            style="opacity: .8;width:50;height:auto;">
        <span class="brand-text font-weight-light">ADMINISTRATOR</span>
    </a>



    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('foto/user.png') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Hy, {{ Auth::user()->name }}</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent text-sm" data-widget="treeview"
                role="menu" data-accordion="false">
                {{ menu() }}
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->

    <div class="sidebar-custom">
        <a href="{{ url('admin/resetpassword') }}" class="btn btn-outline-secondary"><i class="fas fa-key"></i></a>

        <a class="btn btn-outline-danger pos-right" href="javascript:void(0)" onclick="logout();">
            <i class="fas fa-power-off"></i>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
            </form>
        </a>
    </div>
    <!-- /.sidebar-custom -->
</aside>
