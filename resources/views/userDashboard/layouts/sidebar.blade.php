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
                    <a href="{{route('user.dashbaord')}}">
                        <i class="bx bx-tachometer icon nav-icon"></i>
                        <span class="menu-item" data-key="t-dashboards">User Dashboard</span>
                    </a>
                </li>
                {{-- <li class="full-stop-required">
                    <a href="javascript:;">Connected</a>
                </li>
                <li class="full-stop-required">
                    <a href="javascript:;"><i class="fa-solid fa-circle-small" style="color: #1d7c8b;"></i> 25 Players Online</a>
                </li>

                <li class="menu-title" data-key="t-applications">GAME ROOM</li>


                <li>
                    <a href="{{route('admin.faq.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Faqs</span>
                    </a>
                </li> --}}
                <li>
                    <a href="{{route('user.active.games')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Active Game</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('user.account.balance')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Current Balance</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('user.personal.winning')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Personal Winning Games</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('user.details.edit')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Details</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('user.cancleSubscribtion.list')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Subscription</span>
                    </a>
                </li>
                
                <li>
                    <a href="{{route('user.withdrawalRequest')}}">
                        <i class="bx bx-calendar icon nav-icon"></i>
                        <span class="menu-item" data-key="t-calendar">Withdrawal Request</span>
                    </a>
                </li>

                

              

               
                        </ul>
                    </div>
                <!-- </nav> -->
            </div>
 </div>
