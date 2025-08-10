@extends('website.layouts.main')
@section('content')

@push('css')

<style>
h1.on-going-head {
    margin-top: 280px;
    color: #0f9d8b;
    background: linear-gradient(to bottom, #099583 20%, #9cfff3 80%);
    font-size: 70px;
    font-weight: bold;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family: 'Orbitron';
}

.on-going-inner-div img {
    width: 85%;
}
.on-going-inner-div h5 {
    color: white;
    font-size: 40px;
    margin-left: 170px;
}
            
.fourth-wrap .latest-game {
    position: relative;
    text-align: center;
    width: 100% !important;
    cursor: pointer;
}
.latest-game button {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 40px;
    color: #7feddc;
    background: #041820;
    height: 63px;
    width: 50%;
    padding: 6px 0;
    margin: 10px auto;
    text-align: center;
    font-size: 18px;
    font-weight: 500;
}
.latest-game button::before {
    content: url('{{ asset("public/website/images/lt-1.png") }}');
    position: absolute;
    left: -10px;
    top: -10px;
}
.latest-game button::after {
    content: url('{{ asset("public/website/images/lt-2.png") }}');
    position: absolute;
    right: -10px;
    top: -10px;
}
</style>
@endpush


 

    <section class="blog-banner contact-us-page-banner ongoing_game_banner">
        <div class="container">
            <div class="row">
                <div class="col-md-10 text-center mx-auto">
                    <h1 class="on-going-head">ON GOING GAMES</h1>
                    {{--                    <img src="{{asset('public/website/images/about-us.png')}}" class="img-fluid" alt="">--}}
                </div>
            </div>
        </div>
    </section>

    <!--<section class="second-wrap-on-going">-->
    <!--    <div class="container ">-->
    <!--        <div class="row ">-->
    <!--            @foreach($on_going_games as $key=>$value)-->
    <!--                <div class="col-6">-->
    <!--                    <div class="on-going-inner-div">-->
    <!--                        <img src="{{asset('public/website/images/c-1.png')}}" class="img-fluid" alt="">-->
    <!--                        <h5>Match {{$key +1}}</h5>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            @endforeach-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    <section class="fourth-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- <h1>LATEST GAMES</h1> -->
                    <div class="text-center">
                        <!--<img src="{{asset('public/website/images/lates-h1.png')}}" class="img-fluid heading-image" alt="">-->
                    </div>
                </div>

            </div>
        </div>
        
        <div class="latest-games owl-carousel owl-theme">
            <div class="item latest-game">
                <form action="{{ route('new.Game') }}" id="box-form" method="POST">
                    @csrf
                    <input type="hidden" name="betting_amount" value="5">
                    
                    <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>
                    <img src="{{asset('public/website/images/latest-0.png')}}" class="img-fluid" alt="">
                    <button type="submit">BET ON THIS GAME $5</button>
                    <div id="bet-form-container"></div>
                </form>
            </div>
            <div class="item latest-game">
                <form action="{{ route('new.Game') }}" id="box-form" method="POST">
                    @csrf
                    <input type="hidden" name="betting_amount" value="10">
                    
                    <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>
                    <img src="{{asset('public/website/images/latest-0.png')}}" class="img-fluid" alt="">
                    <button type="submit">BET ON THIS GAME $10</button>
                    <div id="bet-form-container"></div>
                </form>
            </div>
            <div class="item latest-game">
                <form action="{{ route('new.Game') }}" id="box-form" method="POST">
                    @csrf
                    <input type="hidden" name="betting_amount" value="15">
                    
                    <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>
                    <img src="{{asset('public/website/images/latest-0.png')}}" class="img-fluid" alt="">
                    <button type="submit" class="bet-on-game">BET ON THIS GAME $15</button>
                    <div id="bet-form-container"></div>
                </form>
            </div>
            <div class="item latest-game">
                <form action="{{ route('new.Game') }}" id="box-form" method="POST">
                    @csrf
                    <input type="hidden" name="betting_amount" value="20">
                    
                    <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>
                    <img src="{{asset('public/website/images/latest-0.png')}}" class="img-fluid" alt="">
                    <button type="submit">BET ON THIS GAME $20</button>
                    <div id="bet-form-container"></div>
                </form>
            </div>
            <div class="item latest-game">
                <form action="{{ route('new.Game') }}" id="box-form" method="POST">
                    @csrf
                    <input type="hidden" name="betting_amount" value="25">
                    
                    <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>
                    <img src="{{asset('public/website/images/latest-0.png')}}" class="img-fluid" alt="">
                    <button type="submit">BET ON THIS GAME $25</button>
                    <div id="bet-form-container"></div>
                </form>
            </div>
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
