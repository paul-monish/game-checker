<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
          integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
            integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
            integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
            crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
            integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
            crossorigin="anonymous"></script>
    {{-- <link rel="stylesheet" href="./css/style.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <title>Sign In</title>
</head>

<style>
    body {
        background-color: #021820;
    }

    .sing-in-left-content {

        background-image: url('{{asset('public/website/images/sign-in-img.png')}}');
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        /*height: 800px;*/
        height: 100%;
        padding: 10px 0 100px;
        border-radius: 30px;
        display: flex;
        align-items: center;
    }
    
    /*.text-center.logo-img {*/
    /*padding-top: 200px;*/
    /*}*/

.sing-in-left-content .logo-img img {
    height: 110px;
    padding-top: 0px;
    width: 280px;
    position: relative;
}
    .sing-in-left-content .heading-images {
        /*padding-top: 100px;*/
        text-align: center;
        /*margin: 10px auto;*/
        margin: 0px 12px;
        /*position: absolute;*/
        /*top: 24%;*/
        /*left: 33px;*/
    }

    .sing-in-left-content .heading-images img {
        width: 400px;
        margin-bottom: 20px;

    }


    .sing-in-right-content input {
        border-bottom: 1px solid #259e8b !important;
        border: 0;
        background-color: #021820;
        font-family: orbitron;
    }

    .continue-btn {
        background-image: url(' {{asset('public/website/images/continue-btn.png')}}');
        background-position: center;
        background-size: 100% 100%;
        /*width: 430px;*/
        /*height: 49px;*/
        text-align: center;
        margin-top: 50px;
        padding: 7px 0px;
    }

    .continue-btn a {
        font-family: orbitron;
        text-decoration: none;
        color: #000;
        /* padding: 20px; */
        font-weight: 900;
        font-size: 20px;
        line-height: 55px;
        /* text-align: center; */
    }

    .sing-in-right-content p {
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

    .continue-btn button {
        font-family: orbitron;
        text-decoration: none;
        color: #000;
        font-weight: 900;
        font-size: 20px;
        line-height: 45px;
        border: none;
        background: none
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

.sing-in-right-content p{
    font-family: Orbitron;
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
                            <!--<div class="text-center logo-img">-->
                            <!--    <img src=" {{asset('public/website/images/logo-01.png')}}" class="img-fluid" alt="">-->
                            <!--</div>-->
                            <div class="heading-images">
                                <img src=" {{asset('public/website/images/welcome-img.png')}}" class="img-fluid" alt="">
                                <div class="text-center logo-img py-4">
                                <img src=" {{asset('public/website/images/logo-01.png')}}" class="img-fluid" alt="">
                                </div>
                                <img src=" {{asset('public/website/images/sign-in-to.png')}}" class="img-fluid" alt="">
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6 align-self-center">
                        <div class="sing-in-right-content">
                            <div class="text-center py-5">
                                <img src=" {{asset('public/website/images/sign-in-1.png')}}" class="img-fluid" alt="">
                            </div>
                            <form method="POST" action="{{route('login.data')}}" id="login-form">@csrf
                                <div class="form-group">

                                    <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter email">
                                </div>
                                @error('email')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                <div class="form-group input-box">
                                    <input type="password" name="password" class="form-control"
                                           id="myInput" placeholder="Password">
                                    <i class="fa-sharp fa-solid fa-eye" onclick="togglePasswordVisibility()" id="mrx_eye_show1" style="display: none;"></i>
                                    <i class="fa-solid fa-eye-slash" onclick="togglePasswordVisibility()" id="mrx_eye_hide1" style="display: block;"></i>
                                </div>
                                @error('password')
                                <div class="alert alert-danger">
                                    {{$message}}
                                </div>
                                @enderror
                                
                                <a class="btn btn-link" href="{{ route('forgotpass') }}">Forget Password</a>
                                <div class="continue-btn">
                                    <button type="submit" id="login-btn">Continue</button>
                                </div>
                                <p style="font-family: Orbitron;">Don't have an account
                                    <a href="{{route('signup')}}">Sign up</a> instead</p>
                                <!--<p>or Connect with social media</p>-->
                                <!--<div class="continue-btn">-->
                                <!--    <a href="javscript:;"><img src=" {{asset('public/website/images/twitter.jpg')}}"-->
                                <!--                               class="img-fluid" alt=""> SIGN IN WITH TWITTER</a>-->
                                <!--</div>-->
                                <!--<div class="continue-btn">-->
                                <!--    <a href="javscript:;"><img src=" {{asset('public/website/images/facebook.png')}}"-->
                                <!--                               class="img-fluid" alt=""> SIGN IN WITH FACEBOOK</a>-->
                                <!--</div>-->

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
<script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM="
        crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

        @if(Session::has('success'))
            Swal.fire({
                title: 'success!',
                text: '{{ Session::get('success') }}',
                icon: 'success',
                confirmButtonText: 'Ok'
            })
        @endif
            
        @if(Session::has('error'))
        Swal.fire({
            title: 'Login Failed!',
            text: '{{ Session::get('error') }}',
            icon: 'error',
            confirmButtonText: 'Ok'
        })
            
        @endif
    
    $('#login-btn').click(function () {
        $('#login-form').submit();
    })
    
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
</script>
</html>
