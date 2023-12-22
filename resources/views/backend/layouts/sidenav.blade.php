<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link text-center">
        {{--        <img src="{{asset('frontend/assets/imgs/avatar.jpeg')}}"--}}
        {{--             alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">--}}
        <span class="brand-text font-weight-light">Noman Nafees</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->

        <!-- SidebarSearch Form -->
    {{--        <div class="form-inline">--}}
    {{--            <div class="input-group" data-widget="sidebar-search">--}}
    {{--                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">--}}
    {{--                <div class="input-group-append">--}}
    {{--                    <button class="btn btn-sidebar">--}}
    {{--                        <i class="fas fa-search fa-fw"></i>--}}
    {{--                    </button>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}

    <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{url('home')}}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('/')}}" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Site View
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('message')}}" class="nav-link">
                        <i class="nav-icon fas fa-comment"></i>
                        <p>
                            Message
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('hero.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-image"></i>
                        <p>
                            Hero
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('features.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-th"></i>
                        <p>
                            Feature
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('about.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-image"></i>
                        <p>
                            Logo
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('info.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-info"></i>
                        <p>
                            Personal Info
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('expertise.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>
                            Expertise
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('education.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Education
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-won-sign"></i>
                        <p>
                            Skills
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{route('skill.index')}}" class="nav-link">
                                <i class="nav-icon fas fa-won-sign"></i>
                                <p>
                                    Design Skills
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('dev-skill.index')}}" class="nav-link">
                                <i class="nav-icon fas fa-won-sign"></i>
                                <p>
                                    Development Skills
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{route('testimonial.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-grin-stars"></i>
                        <p>
                            Testimonial
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('portfolio.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-images"></i>
                        <p>
                            Portfolio
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-dollar-sign"></i>
                        <p>
                            Pricing
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{route('static-pricing.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-dollar-sign"></i>
                            <p>
                                Static Pricing
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('standard-pricing.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-dollar-sign"></i>
                            <p>
                                Standard Pricing
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('premium-pricing.index')}}" class="nav-link">
                            <i class="nav-icon fas fa-dollar-sign"></i>
                            <p>
                                Premium Pricing
                            </p>
                        </a>
                    </li>
                </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
