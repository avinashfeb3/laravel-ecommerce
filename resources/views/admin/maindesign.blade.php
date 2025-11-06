<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Giftos</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/font-awesome/css/font-awesome.min.css') }}">
    <!-- Custom Font Icons CSS-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/font.css') }}">
    <!-- Google fonts - Muli-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.default.css') }}" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom.css') }}">
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{ asset('assets/admin/img/favicon.ico') }}">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
</head>

<body>
    <header class="header">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid d-flex align-items-center justify-content-between">
                <div class="navbar-header">
                    <!-- Navbar Header--><a href="index.html" class="navbar-brand">
                        <div class="brand-text brand-big visible text-uppercase"><strong
                                class="text-primary">GIF</strong><strong>TOS</strong></div>
                        <div class="brand-text brand-sm"><strong class="text-primary">GIF</strong><strong>TOS</strong>
                        </div>
                    </a>
                    <!-- Sidebar Toggle Btn-->
                    <button class="sidebar-toggle"><i class="fa fa-long-arrow-left"></i></button>
                </div>
                <div class="right-menu list-inline no-margin-bottom">
                    <div class="list-inline-item dropdown"><a id="navbarDropdownMenuLink1" href="http://example.com"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                            class="nav-link messages-toggle"><i class="icon-email"></i><span
                                class="badge dashbg-1">5</span></a>
                        <div aria-labelledby="navbarDropdownMenuLink1" class="dropdown-menu messages"><a href="#"
                                class="dropdown-item message d-flex align-items-center">
                                <div class="profile"><img src="{{ asset('assets/admin/img/avatar-3.jpg') }}"
                                        alt="..." class="img-fluid">
                                    <div class="status online"></div>
                                </div>
                                <div class="content"> <strong class="d-block">Nadia Halsey</strong><span
                                        class="d-block">lorem ipsum dolor sit amit</span><small
                                        class="date d-block">9:30am</small></div>
                            </a><a href="#" class="dropdown-item message d-flex align-items-center">
                                <div class="profile"><img src="{{ asset('assets/admin/img/avatar-2.jpg') }}"
                                        alt="..." class="img-fluid">
                                    <div class="status away"></div>
                                </div>
                                <div class="content"> <strong class="d-block">Peter Ramsy</strong><span
                                        class="d-block">lorem ipsum dolor sit amit</span><small
                                        class="date d-block">7:40am</small></div>
                            </a><a href="#" class="dropdown-item message d-flex align-items-center">
                                <div class="profile"><img src="img/avatar-1.jpg" alt="..." class="img-fluid">
                                    <div class="status busy"></div>
                                </div>
                                <div class="content"> <strong class="d-block">Sam Kaheil</strong><span
                                        class="d-block">lorem ipsum dolor sit amit</span><small
                                        class="date d-block">6:55am</small></div>
                            </a><a href="#" class="dropdown-item message d-flex align-items-center">
                                <div class="profile"><img src="img/avatar-5.jpg" alt="..." class="img-fluid">
                                    <div class="status offline"></div>
                                </div>
                                <div class="content"> <strong class="d-block">Sara Wood</strong><span
                                        class="d-block">lorem ipsum dolor sit amit</span><small
                                        class="date d-block">10:30pm</small></div>
                            </a><a href="#" class="dropdown-item text-center message"> <strong>See All Messages
                                    <i class="fa fa-angle-right"></i></strong></a></div>
                    </div>
                    <!-- Log out -->
                    <div class="list-inline-item logout">

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            {{-- <i class="icon-logout"></i> --}}
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div class="d-flex align-items-stretch">
        <!-- Sidebar Navigation-->
        <nav id="sidebar">
            <!-- Sidebar Header-->
            <div class="sidebar-header d-flex align-items-center">
                <div class="title">
                    <h1 class="h5">Admin</h1>
                    <p>Ecommerce</p>
                </div>
            </div>
            <!-- Sidebar Navidation Menus-->
            <ul class="list-unstyled">
                <!-- Home -->
                <li class="{{ Route::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="icon-home"></i> Home
                    </a>
                </li>

                <!-- Category -->
                <li class="{{ Route::is('admin.add-category') || Route::is('admin.add-category') ? 'active' : '' }}">
                    <a href="#addcategorydropdownDropdown" aria-expanded="false" data-toggle="collapse">
                        <i class="icon-windows"></i> Category
                    </a>
                    <ul id="addcategorydropdownDropdown"
                        class="collapse list-unstyled {{ Route::is('admin.add-category') || Route::is('admin.add-category') ? 'show' : '' }}">
                        <li class="{{ Route::is('admin.add-category') ? 'active' : '' }}">
                            <a href="{{ route('admin.add-category') }}">Add Category</a>
                        </li>
                    </ul>
                </li>

                <!-- Product -->
                <li
                    class="{{ Route::is('admin.add-product') || Route::is('admin.view-product') || Route::is('admin.view-order') ? 'active' : '' }}">
                    <a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse">
                        <i class="icon-windows"></i> Product
                    </a>
                    <ul id="exampledropdownDropdown"
                        class="collapse list-unstyled {{ Route::is('admin.add-product') || Route::is('admin.view-product') || Route::is('admin.view-order') ? 'show' : '' }}">
                        <li class="{{ Route::is('admin.add-product') ? 'active' : '' }}">
                            <a href="{{ route('admin.addproduct') }}">Add Product</a>
                        </li>
                        <li class="{{ Route::is('admin.view-product') ? 'active' : '' }}">
                            <a href="{{route('admin.viewproduct')}}">View Product</a>
                        </li>
                        <li class="{{ Route::is('admin.view-order') ? 'active' : '' }}">
                            <a href="#">View Order</a>
                        </li>
                    </ul>
                </li>
            </ul>

        </nav>
        <!-- Sidebar Navigation end-->
        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">
                    <h2 class="h5 no-margin-bottom">Admin Dashboard</h2>
                </div>
            </div>
            <section class="no-padding-top no-padding-bottom">

                {{-- Dashboard Section Start --}}
                @yield('dashboard')
                {{-- Dashboard Section End --}}

                {{-- Add Category Section Start --}}
                @yield('add-category')
                @yield('edit-category')
                {{-- Add Category Section End --}}

                {{-- Product Section Start --}}
                @yield('add-product')
                @yield('view-product')
                {{-- Product Section End --}}


            </section>
            <footer class="footer">
                <div class="footer__block block no-margin-bottom">
                    <div class="container-fluid text-center">
                        <p class="no-margin-bottom">Copyright &copy; 2025 Design & Developed By Avinash Singh | All
                            Right Reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset('assets/admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/popper.js/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery.cookie/jquery.cookie.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/charts-home.js') }}"></script>
    <script src="{{ asset('assets/admin/js/front.js') }}"></script>
</body>

</html>
