<div class="vertical-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="javascript:;" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="22"> 
            </span>
            <span class="logo-lg">
                <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50"> <span class="logo-txt">Checkers Game</span>
            </span>
        </a>

        <a href="{{route('home')}}" class="logo logo-light">
            <span class="logo-lg">
                <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="50">
            </span>
            <span class="logo-sm">
                <img src="{{asset('public/admin/assets/images/logo.png')}}" alt="" height="22">
            </span>
        </a>
    </div>

    <button type="button" class="btn btn-sm px-3 font-size-16 header-item vertical-menu-btn">
        <i class="fa fa-fw fa-bars"></i>
    </button>

    <div data-simplebar class="sidebar-menu-scroll">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Game Room</li>

               

                <li>
                    <a href="{{route('admin')}}">
                        <i class="bx bx-tachometer icon nav-icon"></i>
                        <span class="menu-item" data-key="t-dashboards">Admin Dashboard</span>
                    </a>
                </li>
                {{-- <li class="full-stop-required">
                    <a href="javascript:;">Connected</a>
                </li>
                <li class="full-stop-required">
                    <a href="javascript:;"><i class="fa-solid fa-circle-small" style="color: #1d7c8b;"></i> 25 Players Online</a>
                </li> --}}

                <!--<li class="menu-title" data-key="t-applications">GAME ROOM</li>GAME ROOM-->

                <!--<li>-->
                <!--    <a href="{{route('admin.matchrooms')}}">-->
                <!--        <i class="bx bx-calendar icon nav-icon"></i>-->
                <!--        <span class="menu-item" data-key="t-calendar">GAME ROOM</span>-->
                <!--    </a>-->
                <!--</li>-->

                <li>
                    <a href="{{route('admin.faq.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Faqs</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.inquries.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Inquries</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.users.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Users</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.subscriptions.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Subscriptions</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('admin.matchRoomIndex.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Match Room</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i class="bx bx-envelope icon nav-icon"></i>
                        <span class="menu-item" data-key="t-email">CMS</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{route('admin.config')}}" data-key="t-inbox">Website Config</a></li>
                        <!--<li><a href="javascript: void(0);" data-key="t-read-email">LOREM IPSUM</a></li>-->
                        <!--<li><a href="javascript: void(0);" data-key="t-read-email">LOREM IPSUM</a></li>-->
                    </ul>
                </li>
                
                <li>
                    <a href="{{route('admin.withdrawalRequests')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Withdrawal Requests</span>
                    </a>
                </li>

                <li>
                    <!--<a href="javascript: void(0);" class="has-arrow">-->
                    <!--    <i class="bx bx-store icon nav-icon"></i>-->
                    <!--    <span class="menu-item" data-key="t-ecommerce">LOREM IPSUM</span>-->
                    <!--</a>-->
                    <ul class="sub-menu" aria-expanded="false">
                        <!--<li><a href="javascript: void(0);" data-key="t-products">LOREM IPSUM</a></li>-->
                        <!--<li><a href="javascript: void(0);" data-key="t-product-detail">LOREM IPSUM</a></li>-->
                        <!--<li><a href="javascript: void(0);" data-key="t-orders">LOREM IPSUM</a></li>-->
                        <!--<li><a href="javascript: void(0);" data-key="t-customers">LOREM IPSUM</a></li>-->
                        <!-- <li><a href="javascript:;" data-key="t-shops">Shops</a></li> -->
                        <!--<li><a href="javascript: void(0);" data-key="t-add-product">LOREM IPSUM</a></li>-->
                    </ul>
                </li>

                <!--<li>-->
                <!--    <a href="javascript: void(0);" class="has-arrow">-->
                <!--        <i class="bx bx-receipt icon nav-icon"></i>-->
                <!--        <span class="menu-item" data-key="t-invoices">LOREM IPSUM</span>-->
                <!--    </a>-->
                <!--    <ul class="sub-menu" aria-expanded="false">-->
                <!--        <li><a href="javascript: void(0);" data-key="t-invoice-list">LOREM IPSUM</a></li>-->
                <!--        <li><a href="javascript: void(0);" data-key="t-invoice-detail">LOREM IPSUM</a></li>-->
                <!--    </ul>-->
                <!--</li>-->

                <!--<li>-->
                <!--    <a href="javascript: void(0);" class="has-arrow">-->
                <!--        <i class="bx bxs-user-detail icon nav-icon"></i>-->
                <!--        <span class="menu-item" data-key="t-contacts">LOREM IPSUM</span>-->
                <!--    </a>-->
                <!--    <ul class="sub-menu" aria-expanded="false">-->
                <!--    <li><a href="javascript: void(0);" data-key="t-user-list">LOREM IPSUM</a></li>-->
                <!--        <li><a href="javascript: void(0);" data-key="t-user-list">LOREM IPSUM</a></li>-->
                <!--        <li><a href="javascript: void(0);" data-key="t-user-settings">LOREM IPSUM</a></li>-->
                <!--        <li><a href="javascript: void(0);" data-key="t-user-plus">LOREM IPSUM</a></li>-->
                <!--    </ul>-->
                <!--</li>-->
                        </ul>
                    </div>
                <!-- </nav> -->
            </div>
 </div>
