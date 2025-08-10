<!doctype html>
<html>

<head>
{{--    It will load in every 2 seconds--}}
{{--    <meta http-equiv="refresh" content="2;{{route('home')}}">--}}

    <title>Checkers Game</title>
	@include('website.layouts.styles')
</head>

<body>
	<header>
		<div class="mobile-menu">
			<div class="container">
				<div class="row">
<!--
					<div class="dropdown">
						<button class="dropbtn">Dropdown</button>
						<div class="dropdown-content">
							<a href="#">Link 1</a>
							<a href="#">Link 2</a>
							<a href="#">Link 3</a>
						</div>
					</div> -->

					<div class="col-md-12 p-0">
						<div class="mobile-top">
							<div class="img-div">
								<img src="{{asset('public/website/images/logo-01.png')}}" class="img-fluid" alt="logo not found">
							</div>
							<div class="circle" id="navbar"><i class="fa fa-bars" aria-hidden="true"></i></div>
						</div>
					</div>
				</div>
			</div>
	        <div class="nveMenu text-left">
				<div class="mobile-cross close-btn-nav" id="navbar"><i class="fas fa-times" aria-hidden="true"></i></div>
				<div>
					<a href="index.php"><img src="{{asset('public/website/images/logo-01.png')}}" class="img-fluid" alt="logo not found"></a>
				</div>
				<ul class="navlinks  p-0 mt-4">
					<!--<li class="dropdown"><a class="ropbtn" href="about-us.php">About us</a>-->
    					<div class="dropdown-content">
    						@if(isset(auth()->user()->id) && auth()->user()->role == 1)
                                <div class="header-top-right text-center">
									<p class="login-btn"><a class="slide" href="{{route('admin')}}">Dashboard</a></p>
								</div>
								@elseif(isset(auth()->user()->id) && auth()->user()->role == 2)
								<div class="header-top-right text-center">
									<p class="login-btn"><a class="slide" href="{{route('payment.authorization')}}">Payment Page</a></p>
								</div>
                                @endif

								@if(!Auth::user())
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('login')}}">SIGN IN</a></p>
									<p class="login-btn"><a class="slide" href="{{route('signup')}}">SIGN UP</a></p>
								</div>
								
							
								@elseif(isset(auth()->user()->id) && auth()->user()->role == 2)
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('user.dashbaord')}}" >Dashboard</a></p>
								</div>
									<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('logout')}}" >Logout</a></p>
								</div>
								@else
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('logout')}}" >Logout</a></p>
								</div>
								@endif
    					</div>
    				</li>

					<li class="nav-item">
                        <a class="nav-link" href="{{route('home')}}">Home</a>
                    </li>
                      <li class="nav-item dropdown">
        			    <a class="nav-link" href="{{route('play.Game')}}">Play Game</a>
        			</li>
        			<li class="nav-item">
                        <a class="nav-link" href="{{route('about')}}">About Us</a>
                    </li>
        
                   <li class="logo-img">
        		   <a class="d-none d-lg-block " href="{{route('home')}}"><img src="{{asset('public/website/images/logo-01.png')}}" class="img-fluid"></a>
        		   </li>
        		   
        		   <li class="nav-item dropdown">
        			<a class="nav-link" href="{{route('on.going.games')}}">On Going Games</a>
        			</li>
        		   
        			<li class="nav-item"><a class="nav-link" href="{{route('howTo.Play')}}">How it Works</a></li>
				</ul>
			</div> 
			<div class="overlay"></div>
		</div>
		<div class="desktop-header">
			<div class="header-top">
				<div class="container">
					<div class="row">
						<div class="px-0 col-md-12">
							<div class="header-top-inner">
								<div class="header-top-left">

									<div class="phone-img " >
									<i class="fa-solid fa-envelope"></i>
									</div>

									<a href="tel:4773464747">
									<span>EMAIL : InquiriesTeam@protonmail.com</span>
									</a>

								</div>
                                <p style="color:white;font-size: 14px; font-weight: 600;">Balance Amount : {{!Auth::user() ? "0" : '$'.Auth::user()->balance }}</p>
                                @if(isset(auth()->user()->id) && auth()->user()->role == 1)
                                <div class="header-top-right text-center">
									<p class="login-btn"><a class="slide" href="{{route('admin')}}">Dashboard</a></p>
								</div>
								@elseif(isset(auth()->user()->id) && auth()->user()->role == 2)
								<div class="header-top-right text-center">
									<p class="login-btn"><a class="slide" href="{{route('payment.authorization')}}">Payment Page</a></p>
								</div>
                                @endif

								@if(!Auth::user())
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('login')}}">SIGN IN</a></p>
									<p class="login-btn"><a class="slide" href="{{route('signup')}}">SIGN UP</a></p>
								</div>
								
							
								@elseif(isset(auth()->user()->id) && auth()->user()->role == 2)
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('user.dashbaord')}}" >Dashboard</a></p>
								</div>
									<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('logout')}}" >Logout</a></p>
								</div>
								@else
								<div class="header-top-right">
									<p class="login-btn"><a class="slide" href="{{route('logout')}}" >Logout</a></p>
								</div>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>


			<div class="container">
			<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #0b4436;">
    <a class="navbar-brand d-lg-none" href="#"><img src="{{asset('public/website/images/logo.png')}}"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#myNavbarToggler7"
        aria-controls="myNavbarToggler7" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="myNavbarToggler7">
        <ul class="navbar-nav mx-auto">
          
			
            <li class="nav-item">
                <a class="nav-link" href="{{route('home')}}">Home</a>
            </li>
              <li class="nav-item dropdown">
			    <a class="nav-link" href="{{route('play.Game')}}">Play Game</a>
			</li>
			<li class="nav-item">
                <a class="nav-link" href="{{route('about')}}">About Us</a>
            </li>

           <li class="logo-img">
		   <a class="d-none d-lg-block " href="{{route('home')}}"><img src="{{asset('public/website/images/logo-01.png')}}" class="img-fluid"></a>
		   </li>
		   
		   <li class="nav-item dropdown">
			<a class="nav-link" href="{{route('on.going.games')}}">On Going Games</a>
			</li>
		   
			<li class="nav-item"><a class="nav-link" href="{{route('howTo.Play')}}">How it Works</a></li>

		

			<li class="nav-item search-icon">
			<a href="javascript:;" class="search-btn"><i class=" fa-solid fa-magnifying-glass"></i></a>
			<div class="search-div">
				<label for="Search">Search</label>
	     	<input class="form-control" placeholder="Search Here" type="text">
	       </div>
            </li>

        </ul>
    </div>
</nav>

			</div>

		</div>

	</header>





	<!--
	fancybox images link
	<a data-fancybox="gallery" href="images/logo.png"><img src="images/logo.png"></a>
	<a data-fancybox="gallery" href="images/logo.png"><img src="images/logo.png"></a>
 -->
