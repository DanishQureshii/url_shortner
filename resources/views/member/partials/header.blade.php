<body class="sidebar-mini accent-info ">

    <div class="wrapper">
        <!-- Navbar -->
        <div class="main-header navbar navbar-expand navbar-dark navbar-info" style="background: #000 !important;">

            <div class="col-md-12 col-lg-12">
                <nav class="navbar navbar-expand navbar-dark navbar-info" style="background: #000 !important; height: 60px; ">

                    <ul class="navbar-nav">
                        <li class="nav-item" style="color: white !important; margin-top: 10px;">
                            <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="background: none;"><i class="fas fa-bars" style="background: none; color: yellow !important;"></i></a>

                        </li>

                    </ul>
                  
                   <ul class="navbar-nav center" style="margin: auto;">
                        <li class="nav-item">
                            @if(Auth::guard('member')->check())
                                <span class="nav-link">
                                    Welcome, {{ Auth::guard('member')->user()->name }}
                                </span>
                            @endif
                        </li>
                    </ul>


                    <ul class="navbar-nav">

                        <li class="nav-item dropdown ">

                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                <span class="dropdown-item dropdown-header">Last Login</span>
                                <div class="dropdown-divider"></div>
                                <p class="dropdown-item"> IP : </p>
                                <p class="dropdown-item"> </p>
                            </div>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false" style="background: none;">
                                <i class="fas fa-user" style="color: yellow !important;"></i>
                            </a>

                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    @include('member.partials.aslide')