@extends('website.layouts.main')

@section('content')
    @push('css')
        <style>
            .modal-body ul li {
                color: #fff;
                font-size: 20px;
                text-align: center;
                list-style: none;
                /* border-bottom: 1px solid #fbd52b; */
                margin-bottom: 10px;
                border-radius: 24px;
                margin: 12px auto;
                padding: 7px 0;
                width: 85%;
                background: #2f938352;
            }

            .modal-body ul li:hover {
                background: #2f9383fa;
            }

            .modal-body ul li a {

                text-decoration: none;
                color: #fff;
            }

            .modal-content {
                border: 3px dotted white !important;
                border: 3px dotted white !important;
                border-radius: 41px !important;
                background: #041820;

            }

            .modal-footer .btn-background-img {
                /*background-image: url('../images/btn-background-img.png');*/
                height: 68px;
                width: 199px;
                margin: auto;
                margin-bottom: 1px;
            }

            .modal-title {
                color: #fbd52b;
                font-family: Orbitron;
                font-size: 34px;
                font-weight: bold;
            }

            .modal-header {
                background: #259e8b;
                border-top-left-radius: 40px;
                border-top-right-radius: 40px;
                text-align: center;
                justify-content: center;

            }

            .modal-footer .btn-secondary {
                color: #000;
                background-color: #041820 !important;
                border-color: #041820 !important;
                font-family: 'Orbitron' !important;
                font-weight: 900 !important;
            }

            #joinGameModal .code-input {
                width: 90% !important;
                margin: 20px !important;
                padding: 25px;
            }

            .new-game-modal .box-container {
                flex-wrap: wrap;
            }

            .new-game-modal .box {
                color: #fff;
                font-size: 20px;
                text-align: center;
                list-style: none;
                border-radius: 24px;
                padding: 7px 0;
                width: 100%;
                background: #2f938352;
                cursor: pointer;
            }

            .new-game-modal .box:hover {
                background: #2f9383fa;
            }

            .new-game-modal .col-6:last-child {
                margin: auto
            }
        </style>
    @endpush
    
    <!--<section class="play-game-banner ">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-md-10 text-center mx-auto ">-->
    <!--                <img src="{{asset('public/website/images//play-game-img.png')}}" class="img-fluid" alt="">-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    <div class="modal" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" data-backdrop="static" data-keyboard="false" aria-modal="true" style="padding-right: 17px; display: block;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>-->
                </div>
                <div class="modal-body">
                    <p style="color:white;">This website is intended for entertainment purposes only. By using this website, you acknowledge that gambling involves risk and may not be suitable for everyone. Please gamble responsibly and only wager what you can afford to lose. Checkers4Money does not guarantee any winnings, and all outcomes are based on chance.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"><a href="{{ route('home') }}">Close</a></button>
                    <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;"><p style="color:black;">Continue</p></button>
                </div>
            </div>
        </div>
    </div>


    <section class="play-game-main-section">
        <div class="container">
            <div class="row frame">
                <div class="col-md-10 mx-auto mt-5">
                    <div class="text-center py-5">
                        <img src="{{asset('public/website/images//checkers-heading.png')}}" class="img-fluid" alt="">
                    </div>
                    <p>Welcome to Checkers4Money, it is a gambling site where you pay a monthly subscription of $14.99 for access. We are your premier online gambling platform designed to provide you with an unparalleled gaming experience. We are committed to delivering top-tier entertainment while ensuring the utmost safety and fairness for our valued customers. In this article, we will delve into the world of Checkers4Money, outlining our core values, the wide array of games we offer, and our dedication to responsible gambling.!</p>
                </div>
                <div class="col-md-12">
                    <div class="play-now-left">
                        <div class="play-now-div">
                            <h1>PLAY NOW</h1>
                            <div class="btn-background-img">
                                <h6><a href="javascript:void(0);" data-toggle="modal" data-target="#newGameModal">NEW
                                        GAME</a></h6>
                            <!-- <img src="{{asset('public/website/images//btn-background-img.png')}}" class="img-fluid" alt=""> -->
                            </div>
                            <!--<div class="btn-background-img">-->
                            <!--    <h6>-->
                            <!--        <a href="javascript:void(0);" data-toggle="modal" data-target="#gameModal">SPECTATE-->
                            <!--            GAME</a>-->
                                    <!--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#gameModal">SPECTATE GAME</button>-->
                            <!--    </h6>-->
                            <!-- <img src="{{asset('public/website/images//btn-background-img.png')}}" class="img-fluid" alt=""> -->
                            <!--</div>-->
                            <div class="btn-background-img">
                                <h6><a href="javascript:void(0);" data-toggle="modal" data-target="#joinGameModal">JOIN
                                        GAME</a></h6>
                            </div>
                            <div class="btn-background-img">
                                <h6>
                                    <a href="{{ route('payment.authorization') }}">PAYMENT PAGE</a>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="play-game-content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center py-4 ">
                        <img src="{{asset('public/website/images//che-rules.png')}}" class="img-fluid" alt="">
                    </div>
                    <p>Welcome to Checkers4Money, where we take the game of checkers to a whole new level! To ensure that every player enjoys a fair and exciting experience, it's crucial to understand the rules of checkers inside and out. Whether you're a seasoned pro or a newcomer to the game, this comprehensive guide will walk you through the intricacies of checkers rules, providing you with the knowledge you need to compete, strategize, and win. Get ready to embark on your checkers journey with confidence, knowing that you've got the rules on your side.</p>
                    <h3 style="color:#259e8b;">The Basics of Checkers</h3>
                    <p>Checkers, also known as draughts, is a classic two-player board game played on an 8x8 grid. Each player controls 12 pieces, typically represented by discs of contrasting colors—traditionally, red and black or white and black. The primary objective of the game is to capture all of your opponent's pieces or immobilize them, leaving them with no legal moves.</p>
                    <h4 style="color:#259e8b;">Steup</h4>
                    <ol>
                        <li style="color:white;">The board consists of 64 squares arranged in an 8x8 grid.</li>
                        <li style="color:white;">Players set up their 12 pieces on the three rows closest to them (the first three rows for each player).</li>
                        <li style="color:white;">The pieces should be placed on the dark squares, leaving the two rows closest to each player empty.</li>
                    </ol>
                    <h4 style="color:#259e8b;">Movement</h4>
                    <ol>
                        <li style="color:white;">Pieces move diagonally forward one square at a time.</li>
                        <li style="color:white;">Capturing an opponent's piece is mandatory if it's adjacent diagonally and there's an empty square immediately beyond it</li>
                        <li style="color:white;">Kings: When a piece reaches the opponent's back row, it becomes a "king." Kings can move diagonally in any direction and capture pieces forwards and backwards.</li>
                    </ol>
                    <h4 style="color:#259e8b;">Capturing</h4>
                    <ol>
                        <li style="color:white;">You must jump over your opponent's piece if it's diagonally adjacent and there's an empty square behind it.</li>
                        <li style="color:white;">Multiple captures: If a piece captures an opponent's piece and lands in a position to capture another, it must continue capturing until no more captures are possible.</li>
                    </ol>
                    <h4 style="color:#259e8b;">Winning</h4>
                    <ol>
                        <li style="color:white;">The game is won when one player captures all of their opponent's pieces or blocks them so they cannot make any legal moves.</li>
                    </ol>
                    <h4 style="color:#259e8b;">Checkers4Money Gameplay</h4>
                    <p>At Checkers4Money, we've incorporated these classic rules into our online platform, making it easy for you to enjoy checkers with real money stakes. Here's how it works:</p>
                    <ol>
                        <li style="color:white;">Sign up and deposit funds: Register an account on Checkers4Money and deposit the amount you want to wager into your account balance.</li>
                        <li style="color:white;">Find a match: Browse available matches or challenge other players to a game.</li>
                        <li style="color:white;">Make your move: Use our intuitive interface to move your pieces following the rules of checkers.</li>
                        <li style="color:white;">Capture and win: Strategically capture your opponent's pieces, aiming for victory and cash rewards.</li>
                    </ol>
                    <h4 style="color:#259e8b;">Fair Play and Responsible Gambling</h4>
                    <p>Checkers4Money takes fairness and responsible gambling seriously. Our platform ensures that all players abide by the rules, and we have mechanisms in place to prevent cheating or unfair practices. We also encourage responsible gambling and offer features to help players set limits and take breaks when needed.</p>
                    <div class="text-center py-4">
                        <img src="{{asset('public/website/images//game-play-heading.png')}}" class="img-fluid" alt="">
                    </div>
                    <h4 style="color:#259e8b;">Introduction:</h4>
                    <p>In the dynamic world of online gambling, the success of a platform is often measured by the quality of its gameplay. At Checkers4Money, we take pride in offering an unparalleled gaming experience that combines professionalism, excitement, and engagement. Our commitment to excellence in gameplay sets us apart in the industry, making us the preferred choice for discerning gamblers. Join us as we delve into the core aspects of our gameplay that make Checkers4Money a true standout in the online gambling business.</p>
                    <ol>
                        <li style="color:white;"><h4>Diverse Range of Games:</h4><p>Checkers4Money boasts a vast and diverse selection of games to cater to every gambling enthusiast's preferences. Whether you're a fan of classic casino games like blackjack, roulette, and poker or you prefer cutting-edge video slots and live dealer games, we have it all. Our expansive game library ensures that players always have something new and exciting to explore, keeping the gameplay experience fresh and engaging.</p></li>
                        <li style="color:white;"><h4>User-Friendly Interface:</h4><p>Navigating through Checkers4Money's platform is a breeze, thanks to our intuitive and user-friendly interface. We have invested in creating a seamless and responsive website that allows players to easily access their favorite games, manage their accounts, and enjoy a hassle-free gambling experience. Our user-centric design ensures that players can focus on the gameplay without any distractions.</p></li>
                        <li style="color:white;"><h4>Cutting-Edge Technology:</h4><p>To deliver a top-notch gameplay experience, Checkers4Money leverages the latest in gaming technology. Our games are powered by industry-leading software providers, ensuring stunning graphics, smooth animations, and fair gameplay. Whether you're playing on a desktop or a mobile device, you can expect a visually immersive and technologically advanced gaming experience.</p></li>
                        <li style="color:white;"><h4>Live Dealer Games:</h4><p>For those seeking the thrill of a land-based casino from the comfort of their own home, Checkers4Money offers an impressive array of live dealer games. Interact with professional dealers in real-time while playing classics like blackjack, roulette, and baccarat. Our live dealer games add an authentic touch to the gameplay, creating a captivating and immersive atmosphere.</p></li>
                        <li style="color:white;"><h4>Secure and Fair Gameplay:</h4><p>We understand the importance of trust in the online gambling industry. That's why Checkers4Money is committed to providing a secure and fair gaming environment. Our platform is equipped with state-of-the-art security measures to protect player data, and our games are regularly audited for fairness by independent agencies. Players can rest assured that they are getting a fair shot at winning.</p></li>
                        <li style="color:white;"><h4>Promotions and Loyalty Programs:</h4><p>To enhance the gameplay experience, Checkers4Money offers a range of promotions and loyalty programs. From welcome bonuses for new players to ongoing rewards for our loyal patrons, we ensure that our players receive added value for their gameplay. These incentives make the gaming experience even more exciting and rewarding.</p></li>
                    </ol>
                  

                    <div class="text-center py-4">
                        <img src="{{asset('public/website/images//winning.png')}}" class="img-fluid" alt="">
                    </div>
                    <p>Welcome to Checkers4Money, where winning isn't just a stroke of luck, but a calculated journey. Our platform offers a world of possibilities, from classic casino games to cutting-edge slots and sports betting, catering to your unique gaming preferences. Trust is our foundation, as we operate under strict regulations and prioritize security, ensuring your personal information and transactions are safeguarded. We empower you with winning strategies, from beginner tutorials to expert advice, and reward your dedication with enticing bonuses and promotions. Our 24/7 customer support team is here to assist, making your path to victory smoother. Checkers4Money is your partner in the pursuit of success in online gambling, where every moment is an opportunity to win big. Join us and start your winning journey today.</p>

                </div>
                <div class="col-md-6 mx-auto back-btn text-center">
                    <a href="javascript:;">BACK TO GAME</a>
                </div>
            </div>
        </div>
    </section>



    <!-- New Game Modal -->
    <div class="modal fade " id="newGameModal" tabindex="-1" role="dialog" aria-labelledby="newGameModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newGameModalLabel">Match Rooms</h5>
                </div>
                <form action="{{route('new.Game')}}" id="box-form" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="betting_amount" value="">

                        <div class="new-game-modal">
                            <div class="box-container">
                                <div class="row">
                                    @for ($i = 0; $i < 5; $i++)
                                        <div class="col-6" style="flex-basis: 50%;padding: 5px;">
                                            <div class="box" data-price="{{ ($i + 1) * 5 }}">
                                                ${{ ($i + 1) * 5 }}
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <div id="error-message" class="alert alert-danger" style="width: 90%;margin: 20px;display: none"></div>

                        @error('betting_amount')
                        <div class="alert alert-danger" id="second-error" style="width: 90%;margin: 20px;">
                            {{$message}}
                        </div>
                        @enderror
                        @push('script')
                            <script>
                                $(document).ready(function () {
                                    var hasError = '{{ $errors->first("betting_amount") }}';
                                    if (hasError) {
                                        $('#newGameModal').modal('show');
                                    }
                                });
                                const boxes = document.querySelectorAll('.new-game-modal .box');
                                const errorMessage = document.getElementById('error-message');

                                boxes.forEach(box => {
                                    box.addEventListener('click', () => {
                                        document.querySelector('input[name="betting_amount"]').value = box.dataset.price;
                                        boxes.forEach(box => {
                                            box.style.background = '';
                                        });
                                        box.style.background = '#2f9383fa';
                                    });
                                });
                                // Handle form submission
                                document.getElementById('box-form').addEventListener('submit', (event) => {
                                    const bettingAmount = document.querySelector('input[name="betting_amount"]').value;
                                    if (!bettingAmount) {
                                        event.preventDefault(); // Prevent form submission
                                        errorMessage.style ="width: 90%;margin: 20px;display: block"; // Display error message
                                        errorMessage.textContent = 'Please select a price'; // Display error message
                                        document.getElementById('second-error').style =" display: none";
                                    } else {
                                        errorMessage.style ="display: none"; // Display error message
                                        errorMessage.textContent = ''; // Clear error message if a price is selected
                                    }
                                });
                            </script>
                        @endpush
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close
                        </button>
                        <button type="submit" class="btn btn-secondary btn-background-img">Submit</button>

                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Spectators Modal -->
    <div class="modal fade " id="gameModal" tabindex="-1" role="dialog" aria-labelledby="gameModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="gameModalLabel">Match Rooms</h5>
                    <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                    <!--<span aria-hidden="true">&times;</span>-->
                    <!--</button>-->
                </div>
                <div class="modal-body">
                    <ul>
                        @foreach($rooms as $key=> $room)
                            <li><a href="{{route('add.Spectators',$room->id)}}">Match Room {{$key+1}}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!--Join Game Modal -->
    <div class="modal fade " id="joinGameModal" tabindex="-1" role="dialog" aria-labelledby="joingameModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="joingameModalLabel">Join A Game</h5>
                    <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                    <!--<span aria-hidden="true">&times;</span>-->
                    <!--</button>-->
                </div>
                <form action="{{route('enter.Game')}}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="text" class="form-control code-input" name="room_code"
                               placeholder="Paste Code here..."/>
                        @error('room_code')
                        <div class="alert alert-danger" style="width: 90%;margin: 20px;">
                            {{$message}}
                        </div>
                        @enderror
                        @push('script')
                            <script>
                                $(document).ready(function () {
                                    var hasError = '{{ $errors->first("room_code") }}';
                                    if (hasError) {
                                        $('#joinGameModal').modal('show');
                                    }
                                });
                            </script>
                        @endpush
                    </div>
                    <div class="modal-footer" style="margin: 10px;">
                        <button type="button" class="btn btn-secondary btn-background-img" data-dismiss="modal">Close
                        </button>
                        <button type="submit" class="btn btn-secondary btn-background-img">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
