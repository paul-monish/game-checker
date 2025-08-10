@extends('admin.layouts.main')

@section('content')

            <div class="main-content">
              
                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Welcome !</h4>

                                    <!-- <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Checkers Game</a></li>
                                            
                                        </ol>
                                    </div> -->

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        <section class="user-dashboard-banner-section mb-5">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="user-dashboard-banner">
                                           <div class="profile-div">
                                           <div class="row">
                                              <div class="col-md-4">
                                                <!--<ul class="game-rating">-->
                                                <!--    <li>-->
                                                <!--        <p>Total GAme</p>-->
                                                <!--        <h5>1956</h5>-->
                                                <!--    </li>-->
                                                <!--    <li>-->
                                                <!--        <p>Win</p>-->
                                                <!--        <h5>85%</h5>-->
                                                <!--    </li>-->
                                                <!--    <li>-->
                                                <!--        <p>Loss</p>-->
                                                <!--        <h5>25%</h5>-->
                                                <!--    </li>-->
                                                <!--</ul>-->
                                              </div>
                                              <div class="col-md-4 " style="position:relative">
                                                <div class="user-img-div" >
                                                    <img src="{{ asset('public/user-images/' . auth()->user()->image) }}" class="img-fluid" alt="">
                                                    <h4 class="text-center">{{ auth()->user()->name }}</h4>
                                                </div>
                                              </div>
                                              <div class="col-md-4">
                                                <ul class="banner-location">
                                                    <li>
                                                        <p>Location</p>
                                                        <div class="d-flex align-items-center flag-div">
                                                            <img src="{{asset('public/admin/assets/images/usa-flag.png')}}" class="usa-flag img-fluid" alt="">
                                                            <h3>{{ auth()->user()->address }}</h3>
                                                        </div>
                                                    </li>
                                                    <li>
                                                    <img src="{{asset('public/admin/assets/images/chess-board-11.png')}}" class="chess-flag img-fluid" alt="">
                                                    </li>
                                                    <li>
                                                    <img src="{{asset('public/admin/assets/images/twitter-img.png')}}" class="twitter-flag img-fluid" alt="">
                                                    </li>
                                                </ul>
                                              </div>
                                            </div>
                                           </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="admin-dashboard checkers-pay-div my-5">
                            <div class="container-fluid">
                                <div class="row"> 
                                       <div class="col-md-6 text-center mx-auto">
                                            <div >
                                            <div class="inner-content">
                                                <h2>CHECKERS DASHBOARD <br> WELCOME BACK, {{ auth()->user()->name }}</h2>
                                                <!--<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Inventore molestias beatae amet et? dolorum aspernatur natus accusamus consequatur. Perspiciatis, deserunt non?</p>-->
                                                <div class="pay-btn mt-5">
                                                    <a href="{{ route('admin.profile') }}">View Profile</a>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </section>



                        <section class="admin-dashboard-card">
                            <div class="container-fluid">
                                <div class="row">
                                <div class="col-xl-12">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="avatar">
                                                    <span class="avatar-title bg-soft-primary rounded">
                                                        <i class="mdi mdi-shopping-outline text-primary font-size-24"></i>
                                                    </span>
                                                </div>
                                                <p class="text-muted mt-4 mb-0">Total Players</p>
                                                <h4 class="mt-1 mb-0">{{ $users->count() }} <sup class="text-success fw-medium font-size-14"><i class="mdi mdi-arrow-down"></i> 10%</sup></h4>
                                                <div>
                                                    <div class="py-3 my-1">
                                                        <div id="mini-1" data-colors='["#3980c0"]'></div>
                                                    </div>
                                                    <ul class="list-inline d-flex justify-content-between justify-content-center mb-0">
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Day</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Week</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Month</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Year</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="avatar">
                                                    <span class="avatar-title bg-soft-success rounded">
                                                        <i class="mdi mdi-eye-outline text-success font-size-24"></i>
                                                    </span>
                                                </div>
                                                <p class="text-muted mt-4 mb-0">Total Game</p>
                                                <h4 class="mt-1 mb-0">{{ $matchRooms->count() }} <sup class="text-danger fw-medium font-size-14"><i class="mdi mdi-arrow-down"></i> 19%</sup></h4>
                                                <div>
                                                    <div class="py-3 my-1">
                                                        <div id="mini-2" data-colors='["#33a186"]'></div>
                                                    </div>
                                                    <ul class="list-inline d-flex justify-content-between justify-content-center mb-0">
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Day</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Week</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Month</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Year</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="avatar">
                                                    <span class="avatar-title bg-soft-primary rounded">
                                                        <i class="mdi mdi-rocket-outline text-primary font-size-24"></i>
                                                    </span>
                                                </div>
                                                <p class="text-muted mt-4 mb-0">Total Subscribers</p>
                                                <h4 class="mt-1 mb-0">{{ $subscriptions->count() }}<sup class="text-success fw-medium font-size-14"><i class="mdi mdi-arrow-down"></i> 22%</sup></h4>
                                                <div>
                                                    <div class="py-3 my-1">
                                                        <div id="mini-3" data-colors='["#3980c0"]'></div>
                                                    </div>
                                                    <ul class="list-inline d-flex justify-content-between justify-content-center mb-0">
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Day</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Week</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Month</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Year</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="avatar">
                                                    <span class="avatar-title bg-soft-success rounded">
                                                        <!--<i class="mdi mdi-cash text-success font-size-24"></i>-->
                                                        <i class="mdi mdi-cash-multiple text-success font-size-24"></i>
                                                    </span>
                                                </div>
                                                <p class="text-muted mt-4 mb-0">Earnings</p>
                                                <h4 class="mt-1 mb-0">0 <sup class="text-danger fw-medium font-size-14"><i class="mdi mdi-arrow-down"></i> 18%</sup></h4>
                                                <div>
                                                    <div class="py-3 my-1">
                                                        <div id="mini-4" data-colors='["#33a186"]'></div>
                                                    </div>
                                                    <ul class="list-inline d-flex justify-content-between justify-content-center mb-0">
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Day</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Week</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Month</a></li>
                                                        <li class="list-inline-item"><a href="#" class="text-muted">Year</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                                </div>
                            </div>
                        </section>



                        <section class="">
                            <div class="container-fluid">
                                <div class="row"> 
                                <div class="col-xl-6">
                                <div class="card admin-table-div user-table-div my-5">
                                    <div class="card-header">
                                        <div class="d-flex flex-wrap align-items-center">
                                            <h5 class="card-title mb-0"> TOP PLAYERS</h5>
                                            <div class="ms-auto">
                                                <div class="dropdown">
                                                    <a class="dropdown-toggle text-reset" href="#" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="text-muted font-size-12"></span> <span class="fw-medium"> All Members</span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">
                                                        <a class="dropdown-item" href="#">Monthly</a>
                                                        <a class="dropdown-item" href="#">Yearly</a>
                                                        <a class="dropdown-item" href="#">All TIme</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if($users)
                                    <div class="card-body pt-xl-1">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-centered align-middle table-nowrap mb-0">
                                                <thead >
                                                    <tr>
                                                        <!-- <th>No</th>
                                                        <th>PLAYER</th>
                                                        <th>GAME ROOM</th>
                                                        <th>MULTIPLE</th>                                       
                                                 
                                                        <th>Edit</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    @foreach($users as $user)
                                                    <tr>
                                                        <td>1.</td>
                                                        <td>   <img src="{{ $user->image ? asset('public/user-images/'.$user->image) : asset('public/admin/assets/images/userlog-main-img.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI Mini 3 Pro</a> </td>
                                                        <td style="color:#fff">
                                                            <i class=" text-white font-size-10 me-1 align-middle " ></i> ${{ $user->balance }} 
                                                        </td>
                                                        
                                                        <!--<td>-->
                                                           
                                                        <!--  LOREM IPSUM-->
                                                        <!--</td>-->
                                                    
                                                        
                                                        <!-- <td style="width: 130px;">
                                                            <div class="progress" style="height: 6px;">
                                                                <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="75">
                                                                </div>
                                                            </div>
                                                        </td> -->
                                                        <td>
                                                            <div class="dropdown">
                                                                <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                    <i class="mdi mdi-dots-vertical"></i>
                                                                </a>
                        
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    <a class="dropdown-item" href="#">Action</a>
                                                                    <a class="dropdown-item" href="#">Another action</a>
                                                                    <a class="dropdown-item" href="#">Something else here</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="#">Separated link</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                        
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <!--<div class="col-xl-6">-->
                            <!--    <div class="card admin-table-div user-table-div my-5">-->
                            <!--        <div class="card-header">-->
                            <!--            <div class="d-flex flex-wrap align-items-center">-->
                            <!--                <h5 class="card-title mb-0"> TOP COUNTRY PLAYERS</h5>-->
                            <!--                <div class="ms-auto">-->
                            <!--                    <div class="dropdown">-->
                            <!--                        <a class="dropdown-toggle text-reset" href="#" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                            <!--                            <span class="text-muted font-size-12"></span> <span class="fw-medium">View All</span>-->
                            <!--                        </a>-->
                            <!--                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton1">-->
                            <!--                            <a class="dropdown-item" href="#">Monthly</a>-->
                            <!--                            <a class="dropdown-item" href="#">Yearly</a>-->
                            <!--                            <a class="dropdown-item" href="#">All TIme</a>-->
                            <!--                        </div>-->
                            <!--                    </div>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--        <div class="card-body pt-xl-1">-->
                            <!--            <div class="table-responsive">-->
                            <!--                <table class="table table-striped table-centered align-middle table-nowrap mb-0">-->
                            <!--                    <thead >-->
                            <!--                        <tr>-->
                            <!--                             <th>No</th>-->
                            <!--                            <th>PLAYER</th>-->
                            <!--                            <th>GAME ROOM</th>-->
                            <!--                            <th>MULTIPLE</th>                                       -->
                                                 
                            <!--                            <th>Edit</th>-->
                            <!--                        </tr>-->
                            <!--                    </thead>-->
                            <!--                    <tbody>-->
                            <!--                        <tr>-->
                            <!--                            <td>1.</td>-->
                            <!--                            <td>   <img src="{{asset('public/admin/assets/images/hist-1.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI Mini 3 Pro</a> </td>-->
                            <!--                            <td style="color:#fff">-->
                            <!--                                <i class=" text-white font-size-10 me-1 align-middle " ></i> $250.00 -->
                            <!--                            </td>-->
                                                        
                            <!--                            <td>-->
                                                           
                            <!--                              LOREM IPSUM-->
                            <!--                            </td>-->
                                                    
                                                        
                            <!--                             <td style="width: 130px;">-->
                            <!--                                <div class="progress" style="height: 6px;">-->
                            <!--                                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="75">-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                            <td>-->
                            <!--                                <div class="dropdown">-->
                            <!--                                    <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                            <!--                                        <i class="mdi mdi-dots-vertical"></i>-->
                            <!--                                    </a>-->
                        
                            <!--                                    <div class="dropdown-menu dropdown-menu-end">-->
                            <!--                                        <a class="dropdown-item" href="#">Action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Another action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Something else here</a>-->
                            <!--                                        <div class="dropdown-divider"></div>-->
                            <!--                                        <a class="dropdown-item" href="#">Separated link</a>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                        </tr>-->
                        
                            <!--                        <tr>-->
                            <!--                            <td>2.</td>-->
                            <!--                            <td>  <img src="{{asset('public/admin/assets/images/hist-1.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI Mavic 3</a> </td>-->
                            <!--                            <td style="color:#fff">-->
                            <!--                                <i class=" text-white font-size-10 me-1 align-middle " ></i> $250.00-->
                            <!--                            </td>-->
                                                        
                            <!--                            <td>-->
                            <!--                            LOREM IPSUM-->
                            <!--                            </td>-->
                                                        
                            <!--                             <td style="width: 130px;">-->
                            <!--                                <div class="progress" style="height: 6px;">-->
                            <!--                                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="75">-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                            <td>-->
                            <!--                                <div class="dropdown">-->
                            <!--                                    <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                            <!--                                        <i class="mdi mdi-dots-vertical"></i>-->
                            <!--                                    </a>-->
                        
                            <!--                                    <div class="dropdown-menu dropdown-menu-end">-->
                            <!--                                        <a class="dropdown-item" href="#">Action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Another action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Something else here</a>-->
                            <!--                                        <div class="dropdown-divider"></div>-->
                            <!--                                        <a class="dropdown-item" href="#">Separated link</a>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                        </tr>-->
                        
                            <!--                        <tr>-->
                            <!--                            <td>3.</td>-->
                            <!--                            <td>  <img src="{{asset('public/admin/assets/images/hist-1.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI Air 2S</a> </td>-->
                            <!--                            <td style="color:#fff">-->
                            <!--                                <i class=" text-white font-size-10 me-1 align-middle " ></i> $250.00-->
                            <!--                            </td>-->
                                                        
                            <!--                            <td>-->
                            <!--                            LOREM IPSUM-->
                            <!--                            </td>-->
                                                       
                                                        
                            <!--                             <td style="width: 130px;">-->
                            <!--                                <div class="progress" style="height: 6px;">-->
                            <!--                                    <div class="progress-bar progress-bar-striped bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="75">-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                            <td>-->
                            <!--                                <div class="dropdown">-->
                            <!--                                    <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                            <!--                                        <i class="mdi mdi-dots-vertical"></i>-->
                            <!--                                    </a>-->
                        
                            <!--                                    <div class="dropdown-menu dropdown-menu-end">-->
                            <!--                                        <a class="dropdown-item" href="#">Action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Another action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Something else here</a>-->
                            <!--                                        <div class="dropdown-divider"></div>-->
                            <!--                                        <a class="dropdown-item" href="#">Separated link</a>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                        </tr>-->
                            <!--                        <tr>-->
                            <!--                            <td>4.</td>-->
                            <!--                            <td> <img src="{{asset('public/admin/assets/images/hist-1.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI FPV</a> </td>-->
                            <!--                            <td style="color:#fff">-->
                            <!--                                <i class=" text-white font-size-10 me-1 align-middle " ></i> $250.00-->
                            <!--                            </td>-->
                                                        
                            <!--                            <td>-->
                            <!--                            LOREM IPSUM-->
                            <!--                            </td>-->
                                                     
                                                        
                            <!--                             <td style="width: 130px;">-->
                            <!--                                <div class="progress" style="height: 6px;">-->
                            <!--                                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="75">-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                            <td>-->
                            <!--                                <div class="dropdown">-->
                            <!--                                    <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                            <!--                                        <i class="mdi mdi-dots-vertical"></i>-->
                            <!--                                    </a>-->
                        
                            <!--                                    <div class="dropdown-menu dropdown-menu-end">-->
                            <!--                                        <a class="dropdown-item" href="#">Action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Another action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Something else here</a>-->
                            <!--                                        <div class="dropdown-divider"></div>-->
                            <!--                                        <a class="dropdown-item" href="#">Separated link</a>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                        </tr>-->
                            <!--                        <tr>-->
                            <!--                            <td>5.</td>-->
                            <!--                            <td>  <img src="{{asset('public/admin/assets/images/hist-1.png')}}" class="img-fluid" alt=""><a href="javascript: void(0);" class="text-body">DJI Mini 2</a> </td>-->
                            <!--                            <td style="color:#fff">-->
                            <!--                                <i class=" text-white font-size-10 me-1 align-middle " ></i> $250.00-->
                            <!--                            </td>-->
                                                        
                            <!--                            <td>-->
                            <!--                            LOREM IPSUM-->
                            <!--                            </td>-->
                                                    
                                                        
                            <!--                             <td style="width: 130px;">-->
                            <!--                                <div class="progress" style="height: 6px;">-->
                            <!--                                    <div class="progress-bar progress-bar-striped bg-pricing" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="75">-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                            <td>-->
                            <!--                                <div class="dropdown">-->
                            <!--                                    <a class="text-muted dropdown-toggle font-size-24" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                            <!--                                        <i class="mdi mdi-dots-vertical"></i>-->
                            <!--                                    </a>-->
                        
                            <!--                                    <div class="dropdown-menu dropdown-menu-end">-->
                            <!--                                        <a class="dropdown-item" href="#">Action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Another action</a>-->
                            <!--                                        <a class="dropdown-item" href="#">Something else here</a>-->
                            <!--                                        <div class="dropdown-divider"></div>-->
                            <!--                                        <a class="dropdown-item" href="#">Separated link</a>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </td>-->
                            <!--                        </tr>-->
                                                    
                            <!--                    </tbody>-->
                            <!--                </table>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                                </div>
                            </div>
                        </section>
                    

                    </div> 
                </div>
                <!-- End Page-content -->

 




@endsection