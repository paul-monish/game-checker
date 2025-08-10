@extends('website.layouts.main')

@section('content')

    <section class="banner-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mx-auto">
                    <div class="banner-content">
                        <h5>DO YOU LOVE WINNING?</h5>
                        <!-- <h1>PLAY WITH US</h1> -->
                        <div class="py-5">
                            <img src="{{asset('public/website/images/banner-h1.png')}}" class="img-fluid" alt="">
                        </div>
                        <div class="primary-btn bet-btn">
                            <a href="{{route('play.Game')}}">BET NOW</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="stack-1">
            <img src="{{asset('public/website/images/stack-1.png')}}" class="img-fluid vert-move" alt="">
        </div>
        <div class="stack-2">
            <img src="{{asset('public/website/images/stack-2.png')}}" class="img-fluid vert-move" alt="">
        </div>

    </section>


    <section class="second-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center py-5">
                        <img src="{{asset('public/website/images/plat-h1.png')}}" class="img-fluid heading-image" alt="">
                    </div>
                    <!-- <h1>OUR PLATFORM</h1> -->
                </div>
   <!--             <div class="platform-carousel owl-carousel owl-theme">-->
   <!--                 <div class="item platform-item">-->
   <!--                     <img src="{{asset('public/website/images/c-1.png')}}" class="img-fluid" alt="">-->
   <!--                     <h5>CHECKERS</h5>-->
   <!--                     <div class="read-btn">-->
   <!--                         <a href="{{ route('about') }}">READ MORE <i class="fa-solid fa-circle-chevron-right"></i></a>-->
   <!--                     </div>-->
   <!--                 </div>-->
   <!--             </div>-->
   <!--             <div class="my-owl-nav1">-->
			<!--<span class="my-next-button1">-->
			<!-- <i class="fa-solid fa-angle-left" aria-hidden="true"></i> -->
			<!--<img src="{{asset('public/website/images/left-arrow.png')}}" class="img-fluid" alt="">-->
			<!--</span>-->
   <!--                 <span class="my-prev-button1">-->
			<!-- <i class="fa-solid fa-angle-right" aria-hidden="true"></i> -->
			<!--<img src="{{asset('public/website/images/right-arrow.png')}}" class="img-fluid" alt="">-->
			<!--</span>-->
   <!--             </div>-->
   <div class="item platform-item m-auto">
                        <img src="{{asset('public/website/images/c-1.png')}}" class="img-fluid" alt="">
                        <h5>CHECKERS</h5>
                        <div class="read-btn">
                            <a href="{{ route('about') }}">READ MORE <i class="fa-solid fa-circle-chevron-right"></i></a>
                        </div>
                    </div>

            </div>
        </div>
    </section>

    <section class="third-wrap">
        <div class="container ">
            <div class="row frame">
                <div class="col-md-12">
                    <!-- <h1>HOW IT WORKS</h1> -->
                    <div class="text-center py-5">
                        <img src="{{asset('public/website/images/work-h1.png')}}" class="img-fluid heading-image" alt="">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inner-div first">
                        <a href="javascript:;"><img src="{{asset('public/website/images/h1.png')}}" class="img-fluid"
                                                   alt=""></a>
                        <h5>Game Registration</h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inner-div second">
                        <img src="{{asset('public/website/images/h2.png')}}" class="img-fluid" alt="">
                        <h5>Place Bets and Wagers </h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inner-div third">
                        <img src="{{asset('public/website/images/h3.png')}}" class="img-fluid" alt="">
                        <h5>Gameplay and Moves </h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inner-div">
                        <img src="{{asset('public/website/images/h4.png')}}" class="img-fluid" alt="">
                        <h5>Payouts and Winnings </h5>
                    </div>
                </div>
                <div class="ws-stack-1">
                    <img src="{{asset('public/website/images/ws-stack-1.png')}}" class="img-fluid vert-move" alt="">
                </div>
                <div class="ws-stack-2">
                    <img src="{{asset('public/website/images/ws-stack-2.png')}}" class="img-fluid vert-move" alt="">
                </div>
            </div>
        </div>

    </section>

   

    <section class="payment-authorize-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 frame">
                    <!-- <h1>Payment Authorization</h1> -->
                    <div class="text-center py-5 pay-h1">
                        <img src="{{asset('public/website/images/pay-h1.png')}}" class="img-fluid heading-image" alt="">
                    </div>
                    <p>In the ever-evolving landscape of online gaming, "Checkers4Money" strives to provide players with an engaging and competitive environment for playing checkers while ensuring a seamless and secure payment experience. To maintain the integrity of our platform, we have implemented a robust payment authorization system designed to protect both players and the platform itself. </p>
                    <div class=" pay-btn text-center">
                        <a href="{{route('payment.authorization')}}">PAY NOW</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="stack-1">
            <img src="{{asset('public/website/images/stack-1.png')}}" class="img-fluid vert-move" alt="">
        </div>
        <div class="stack-2">
            <img src="{{asset('public/website/images/stack-2.png')}}" class="img-fluid vert-move" alt="">
        </div>
    </section>


@endsection
@push('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // jQuery click event handler
        $(document).on('click', '.bet-on-game', function (e) {
            e.preventDefault();

            // Extract room code from the data-room attribute of the clicked link
            var roomCode = $(this).data('room');

            // Create a form with the necessary fields
            var $form = $('<form>', {
                'action': '{{route('enter.Game')}}', // Replace with the actual form submission URL
                'method': 'POST' // or 'GET' if applicable
            }).append($('<input>', {
                'type': 'hidden',
                'name': '_token',
                'value': '{{csrf_token()}}' // Add the CSRF token to the form data
            })).append($('<input>', {
                'type': 'hidden',
                'name': 'room_code',
                'value': roomCode
            }));

            // Append the form to the container and submit it
            $('#bet-form-container').empty().append($form);
            $form.submit();
        });
    </script>

@endpush
