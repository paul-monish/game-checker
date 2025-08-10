
<header id="page-topbar" class="isvertical-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="javascript:;" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50px">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50px"> <span class="logo-txt">Checkers</span>
                    </span>
                </a>

                <a href="javascript:;" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50px">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50px"> <span class="logo-txt">Checkers</span>
                    </span>
                </a>
    
            </div>

            <!--<div class="login-btn">-->
            <!--     <a href="javascript:;" ><img src="{{asset('public/admin/assets/images/chess-board.png')}}" class="img-fluid" alt=""> LOGIN GAME  </a>-->
            <!--</div>-->

            <!--<div class="search-btn">-->
            <!--     <a href="javascript:;" >Want to find Something? <i class="fa-solid fa-magnifying-glass"></i></a>-->
            <!--</div>-->

        </div>

        <div class="d-flex">
            <div class="dropdown d-inline-block d-lg-none">
                <button type="button" class="btn header-item"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="icon-sm" data-feather="search"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0">
                    <form class="p-2">
                        <div class="search-box">
                            <div class="position-relative">
                                <input type="text" class="form-control rounded bg-light border-0" placeholder="Search...">
                                <i class="mdi mdi-magnify search-icon"></i>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

           
     
            
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item user text-start d-flex align-items-center" id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="header-profile-user" src="{{ asset('public/user-images/' . auth()->user()->image) }}"
                    alt="Header Avatar">
                </button>
                <div class="dropdown-menu dropdown-menu-end pt-0">
                    <!--<a class="dropdown-item" href="javascript:;"><i class='bx bx-user-circle text-muted font-size-18 align-middle me-1'></i> <span class="align-middle">My Account</span></a>-->
                    <!--<a class="dropdown-item" href="javascript:;"><i class='bx bx-chat text-muted font-size-18 align-middle me-1'></i> <span class="align-middle">Chat</span></a>-->
                    <!--<a class="dropdown-item" href="javascript:;"><i class='bx bx-buoy text-muted font-size-18 align-middle me-1'></i> <span class="align-middle">Support</span></a>-->
                    <!--<div class="dropdown-divider"></div>-->
                    <!--<a class="dropdown-item d-flex align-items-center" href="#"><i class='bx bx-cog text-muted font-size-18 align-middle me-1'></i> <span class="align-middle me-3">Settings</span><span class="badge badge-soft-success ms-auto">New</span></a>-->
                    <!--<a class="dropdown-item" href="javascript:;"><i class='bx bx-lock text-muted font-size-18 align-middle me-1'></i> <span class="align-middle">Lock screen</span></a>-->
                    <a class="dropdown-item" href="{{route('logout')}}"><i class='bx bx-log-out text-muted font-size-18 align-middle me-1'></i> <span class="align-middle">Logout</span></a>
                </div>
            </div>
        </div>
    </div>
</header>
@include('userDashboard.layouts.sidebar')



{{-- @include('admin.layouts.sidebar') --}}