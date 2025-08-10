{{--@extends('website.layouts.main')--}}

{{--@section('content')--}}
{{--<div class="authentication-bg min-vh-100">--}}
{{--    <div class="bg-overlay"></div>--}}
{{--    <div class="container">--}}
{{--        <div class="d-flex flex-column min-vh-100 px-3 pt-4">--}}
{{--            <div class="row justify-content-center my-auto">--}}
{{--                <div class="col-md-8 col-lg-6 col-xl-5">--}}

{{--                   <div class="text-center mb-4">--}}
{{--                        <a href="javascript:;">--}}
{{--                            <img src="assets/images/logo.png" alt="" height="50px"> <span class="logo-txt"></span>--}}
{{--                        </a>--}}
{{--                   </div>--}}

{{--                    <div class="card">--}}
{{--                        <div class="card-body p-4"> --}}
{{--                            <div class="text-center mt-2">--}}
{{--                                <h5 class="text-primary">Welcome Back !</h5>--}}
{{--                                <p class="text-muted">Sign in to continue to Checkers Game</p>--}}
{{--                            </div>--}}
{{--                            <div class="p-2 mt-4">--}}
{{--                                <form action="javascript:;">--}}
{{--    --}}
{{--                                    <div class="mb-3">--}}
{{--                                        <label class="form-label" for="username">Username</label>--}}
{{--                                        <input type="text" class="form-control" id="username" placeholder="Enter username">--}}
{{--                                    </div>--}}
{{--            --}}
{{--                                    <div class="mb-3">--}}
{{--                                        <div class="float-end">--}}
{{--                                            <a href="auth-recoverpw.html" class="text-muted">Forgot password?</a>--}}
{{--                                        </div>--}}
{{--                                        <label class="form-label" for="userpassword">Password</label>--}}
{{--                                        <input type="password" class="form-control" id="userpassword" placeholder="Enter password">--}}
{{--                                    </div>--}}
{{--            --}}
{{--                                    <div class="form-check">--}}
{{--                                        <input type="checkbox" class="form-check-input" id="auth-remember-check">--}}
{{--                                        <label class="form-check-label" for="auth-remember-check">Remember me</label>--}}
{{--                                    </div>--}}
{{--                                    --}}
{{--                                    <div class="mt-3 text-end">--}}
{{--                                        <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Log In</button>--}}
{{--                                    </div>--}}

{{--                                    <!-- <div class="mt-4 text-center">--}}
{{--                                        <div class="signin-other-title">--}}
{{--                                            <h5 class="font-size-14 mb-3 title">Sign in with</h5>--}}
{{--                                        </div>--}}
{{--        --}}
{{--                                        <ul class="list-inline">--}}
{{--                                            <li class="list-inline-item">--}}
{{--                                                <a href="javascript:void()" class="social-list-item bg-primary text-white border-primary">--}}
{{--                                                    <i class="mdi mdi-facebook"></i>--}}
{{--                                                </a>--}}
{{--                                            </li>--}}
{{--                                            <li class="list-inline-item">--}}
{{--                                                <a href="javascript:void()" class="social-list-item bg-info text-white border-info">--}}
{{--                                                    <i class="mdi mdi-twitter"></i>--}}
{{--                                                </a>--}}
{{--                                            </li>--}}
{{--                                            <li class="list-inline-item">--}}
{{--                                                <a href="javascript:void()" class="social-list-item bg-danger text-white border-danger">--}}
{{--                                                    <i class="mdi mdi-google"></i>--}}
{{--                                                </a>--}}
{{--                                            </li>--}}
{{--                                        </ul>--}}
{{--                                    </div> -->--}}

{{--                                    <div class="mt-4 text-center">--}}
{{--                                        <p class="mb-0">Don't have an account ? <a href="javascript:;" class="fw-medium text-primary"> Signup now </a> </p>--}}
{{--                                    </div>--}}
{{--                                </form>--}}
{{--                            </div>--}}
{{--        --}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div><!-- end col -->--}}
{{--            </div><!-- end row -->--}}

{{--            <!-- <div class="row">--}}
{{--                <div class="col-lg-12">--}}
{{--                    <div class="text-center text-muted p-4">--}}
{{--                        <p class="text-white-50">© <script>document.write(new Date().getFullYear())</script>2022 Symox. Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div> -->--}}

{{--        </div>--}}
{{--    </div><!-- end container -->--}}
{{--</div>--}}
{{--@endsection--}}

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    {{-- <link rel="stylesheet" href="./css/style.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,500&family=Titillium+Web:wght@400;600;700&display=swap" rel="stylesheet">
  
    <title>Sign Up</title>
</head>

<style>
    body{
        background-color: #021820;
    }
    .sing-in-left-content {

        background-image: url('{{asset('public/website/images/sign-in-img.png')}}');
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        height: 100%;
        padding: 10px 0 100px;
        border-radius: 30px;
    }
    
    
/*.sing-in-left-content .logo-img img {*/
/*    height: 110px;*/
/*    padding-top: 0px;*/
/*    width: 280px;*/
/*}*/

.sing-in-left-content .logo-img img {
    height: 185px;
    padding-top: 0px;
    width: 402px;
}

/*    .text-center.logo-img {*/
/*    padding-top: 200px;*/
/*}*/

.text-center.logo-img {
    padding-top: 127px;
}

    .sing-in-left-content .heading-images {
        padding-top: 100px;
        text-align: center;
        margin: 10px auto;
    }
    .sing-in-left-content .heading-images img{
        width: 400px;
        margin-bottom: 20px;

    }


    .sing-in-right-content input {
        border-bottom: 1px solid #259e8b !important;
        border: 0;
        background-color: #021820;
        font-weight: 600;
        font-size: 20px;
    }
    
    
    /*.continue-btn {*/
    /*    background-image: url(' {{asset('public/website/images/continue-btn.png')}}');*/
    /*    background-position: center;*/
    /*    background-size: 100% 100%;*/
    /*    width: 430px;*/
    /*    height: 49px;*/
    /*    text-align: center;*/
    /*    margin-top: 50px;*/
    /*}*/
    
    .continue-btn {
    background-image: url(' {{asset('public/website/images/continue-btn.png')}}');
    background-position: center;
    background-size: 100% 100%;
    /* width: 430px; */
    /* height: 54px; */
    text-align: center;
    margin-top: 50px;
    padding: 8px 0px;
    background-repeat: no-repeat;
}
    
    .continue-btn a{
        font-family: orbitron;
        text-decoration: none;
        color: #000;
        /* padding: 20px; */
        font-weight: 900;
        font-size: 20px;
        line-height: 55px;
        /* text-align: center; */
    }
    .sing-in-right-content p{
        color: #fff;
        font-family: orbitron;
        font-size: 25px;
        text-align: center;
        margin-top: 20px;
    }
    .sign-in-page .container .col-md-10 {
        box-shadow: rgb(145 238 214 / 57%) 0px 1px 1px 0px inset, rgb(57 254 222 / 49%) 0px 50px 100px -20px, rgb(158 227 255 / 48%) 0px 30px 60px -30px;
        padding: 20px;
        border-radius: 30px;
    }
    .continue-btn img {
        width: 27px;
        border-radius: 50%;
        margin-right: 15px;
    }
    #image-preview{
        max-width: 100%;
        height: auto;
        border-radius: 20px;
        animation: fadeIn 5s;
        padding: 5px;
        margin-top: 20px;
        width: 185px;

    }
    .continue-btn button {
        font-family: orbitron;
        text-decoration: none;
        color: #000;
        font-weight: 900;
        font-size: 20px;
        line-height: 45px;
        border: none;
        background: none;
        display: inline-block;
    }
    
    
    h1{
        color: #4dbbaa;
    background: linear-gradient(to bottom, #099583 20%, #9cfff3 80%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    font-size: 60px;
    font-family: 'Orbitron';
    }
    .heading-images p{
           color: #4dbbaa;
    background: linear-gradient(to bottom, #099583 20%, #9cfff3 80%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    font-size: 40px;
    font-family: 'Orbitron';
    }
    
    .input-box {
        position: relative;
    }
    
    .input-box i {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 15px;
    color: #495057;
    cursor: pointer;
}

</style>
<body>
<section class="sign-in-page">
    <div class="container">
        <div class="row py-5">
            <div class="col-md-10 mx-auto">
                <div class="row">
                    <div class="col-md-6">
                        <div class="sing-in-left-content">
                            <div class="text-center logo-img">
                                <img src=" {{asset('public/website/images/logo-01.png')}}" class="img-fluid" alt="">
                            </div>
                            <div class="heading-images">
                                <p>Create Account</p>
                                <!--<img src=" {{asset('public/website/images/welcome-img.png')}}" class="img-fluid" alt="">-->
                                <!--<img src=" {{asset('public/website/images/sign-in-to.png')}}" class="img-fluid" alt="">-->
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 align-self-center">
                        <div class="sing-in-right-content">
                            <div class="text-center py-5">
                                <!--<img src=" {{asset('public/website/images/sign-in-1.png')}}" class="img-fluid" alt="">-->
                                <h1>SIGN UP</h1>
                            </div>
                            <form method="POST" action="{{route('signup.data')}}" id="sign-up-form" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control" id="exampleInputEmail1" placeholder="Enter User Name" autocomplete="new-username" required>
                                </div>
                                @error('username')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" autocomplete="new-email" required>
                                </div>
                                @error('email')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                <div class="form-group input-box">
                                    <input type="password" name="password" class="form-control" id="myInput" placeholder="Enter Password" required>
                                    <i class="fa-sharp fa-solid fa-eye" onclick="togglePasswordVisibility()" id="mrx_eye_show" style="display: none;"></i>
                                    <i class="fa-solid fa-eye-slash" onclick="togglePasswordVisibility()" id="mrx_eye_hide" style="display: block;"></i>
                                </div>
                                @error('password')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                <div class="form-group input-box">
                                    <input type="password" name="confirm_password" class="form-control" id="confirmInput" placeholder="Enter Confirm Password" required>
                                    <i class="fa-sharp fa-solid fa-eye" onclick="togglePasswordVisibility1()" id="mrx_eye_show1" style="display: none;"></i>
                                    <i class="fa-solid fa-eye-slash" onclick="togglePasswordVisibility1()" id="mrx_eye_hide1" style="display: block;"></i>
                                </div>
                                @error('confirm_password')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                <!--<div class="form-group">-->
                                <!--    <input type="number" name="phone" class="form-control" id="exampleInputPassword1" placeholder="Enter Phone Number" autocomplete="phone" required>-->
                                <!--</div>-->
                                <!--@error('phone')-->
                                <!--<div class="alert alert-danger">-->
                                <!--    {{$message}}-->
                                <!--</div>-->
                                <!--@enderror-->
                                <!--<div class="form-group">-->
                                <!--    <input type="file" name="image" class="form-control" id="exampleInputPassword1" onchange="loadFile(this)" required>-->
                                <!--    <div id="imagediv">-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--@error('image')-->
                                <!--<div class="alert alert-danger">-->
                                <!--    {{$message}}-->
                                <!--</div>-->
                                <!--@enderror-->
                                <div class="continue-btn">
                                    <button type="submit" id="sign-up-btn">Sign Up</button>
                                </div>
                                <p>Already have an account
                                    <a href="{{route('login')}}">Sign in</a> instead</p>
                                <!--<p>or Connect with social media</p>-->
                                <!--<div class="continue-btn">-->
                                <!--    <a href="javscript:;"><img src=" {{asset('public/website/images/twitter.jpg')}}" class="img-fluid" alt=""> SIGN IN WITH TWITTER</a>-->
                                <!--</div>-->
                                <!--<div class="continue-btn">-->
                                <!--    <a href="javscript:;"><img src=" {{asset('public/website/images/facebook.png')}}" class="img-fluid" alt=""> SIGN IN WITH FACEBOOK</a>-->
                                <!--</div>-->
                                
                                <p>A PayPal account is required to receive and disperse payments</p>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
<script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    @if(session('message'))
    Swal.fire({
        title: 'Login Failed!',
        text: 'Try again with correct email/password',
        icon: 'error',
        confirmButtonText: 'Ok'
    })
    @endif
    $('#sign-up-btn').click(function(){
        $('#sign-up-form').submit();
    })
    /*image preview starts */
    var loadFile = function (aug) {
        $("#imagediv").children().remove();
        for (var i = 0; i < aug.files.length; i++) {
            var reader = new FileReader();
            reader.onload = function (event) {
                $($.parseHTML('<img class="img-fluid" width="200" height="200" id="image-preview">')).attr('src', event.target.result).appendTo('#imagediv');
            }
            reader.readAsDataURL(aug.files[i]);
        }
    };
    /*image preview ends */
    
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById("myInput");
        var eyeShow = document.getElementById("mrx_eye_show");
        var eyeHide = document.getElementById("mrx_eye_hide");
    
        // Toggle the type attribute
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeShow.style.display = "block"; // Show the open eye icon
            eyeHide.style.display = "none"; // Hide the closed eye icon
        } else {
            passwordInput.type = "password";
            eyeShow.style.display = "none"; // Hide the open eye icon
            eyeHide.style.display = "block"; // Show the closed eye icon
        }
    }
       function togglePasswordVisibility1() {
        var passwordInput = document.getElementById("confirmInput");
        var eyeShow = document.getElementById("mrx_eye_show1");
        var eyeHide = document.getElementById("mrx_eye_hide1");
    
        // Toggle the type attribute
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeShow.style.display = "block"; // Show the open eye icon
            eyeHide.style.display = "none"; // Hide the closed eye icon
        } else {
            passwordInput.type = "password";
            eyeShow.style.display = "none"; // Hide the open eye icon
            eyeHide.style.display = "block"; // Show the closed eye icon
        }
    }

</script>
</html>
