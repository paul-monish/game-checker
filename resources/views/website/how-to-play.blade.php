@extends('website.layouts.main')

@section('content')



<style>
.gamebling_content h1{
    padding-top:50px;
    color: #4dbbaa;
    background: linear-gradient(to bottom, #099583 20%, #9cfff3 80%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 900;
    font-size: 65px;
    font-family: 'orbitron';
    padding-bottom: 25px;

    text-align:center;
    text-transform: uppercase;
    font-family: "Orbitron";
}
.gamebling_content h4{
 
    font-size: 20px;
    text-transform: capitalize;
    font-family: "Orbitron";
    padding:20px 0;
    font-weight:600;
}
.gamebling_content ul li{
    margin-left:20px;
    font-size: 16px;
    font-family: "Orbitron";
    width:80%;
}
</style>


<section class="blog-banner contact-us-page-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 text-center mx-auto">
                <img src="{{asset('public/website/images/how-to-play.png')}}" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>

<section class="how-to-play-main-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="tabs">
                    <li data-tab-target="#home" class=" tab tab1">
                     <h2>01</h2>
                     <p>Registration</p>
                    </li>
                    <li data-tab-target="#pricing" class="active tab tab2">
                        <h2>02</h2>
                     <p>Wagering </p></li>
                    <li data-tab-target="#about" class="tab tab3">
                    <h2>03</h2>
                     <p>Gameplay </p>
                    </li>
                    <li data-tab-target="#news" class="tab tab4">
                    <h2>04</h2>
                     <p>Winning </p>
                    </li>
                </ul>

                <div class="tab-content">
                    <div id="home" data-tab-content class="active">
                       <div class="row pt-5 tab-heading">
                        <div class="col-md-3">
                            <h5>Account Registration and Deposit</h5>
                            <p>Players begin by creating an account on the Checkers4Money platform. They provide necessary information and set up a secure payment method to deposit funds into their gaming account.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Game Selection and Wagering</h5>
                            <p>Once their accounts are funded, players can browse through a variety of checkers games available on the platform.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Gameplay and Strategies</h5>
                            <p>Players are matched with opponents of similar skill levels, ensuring a fair and competitive gaming experience.    </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Winning and Withdrawal </h5>
                            <p>After the game concludes, the winner receives the predetermined amount based on the game's stakes. If the player loses, the betting amount is deducted from their account balance.  </p>
                        </div>
                       </div>
                    </div>
                    <div id="pricing" data-tab-content>
                    <div class="row pt-5 tab-heading">
                        <div class="col-md-3">
                            <h5>Account Registration and Deposit</h5>
                            <p>Players begin by creating an account on the Checkers4Money platform. They provide necessary information and set up a secure payment method to deposit funds into their gaming account.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Game Selection and Wagering</h5>
                            <p>Once their accounts are funded, players can browse through a variety of checkers games available on the platform.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Gameplay and Strategies</h5>
                            <p>Players are matched with opponents of similar skill levels, ensuring a fair and competitive gaming experience.    </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Winning and Withdrawal </h5>
                            <p>After the game concludes, the winner receives the predetermined amount based on the game's stakes. If the player loses, the betting amount is deducted from their account balance.  </p>
                        </div>
                       </div>
                    </div>
                    <div id="about" data-tab-content>
                    <div class="row pt-5 tab-heading">
                        <div class="col-md-3">
                            <h5>Account Registration and Deposit</h5>
                            <p>Players begin by creating an account on the Checkers4Money platform. They provide necessary information and set up a secure payment method to deposit funds into their gaming account.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Game Selection and Wagering</h5>
                            <p>Once their accounts are funded, players can browse through a variety of checkers games available on the platform.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Gameplay and Strategies</h5>
                            <p>Players are matched with opponents of similar skill levels, ensuring a fair and competitive gaming experience.    </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Winning and Withdrawal </h5>
                            <p>After the game concludes, the winner receives the predetermined amount based on the game's stakes. If the player loses, the betting amount is deducted from their account balance.  </p>
                        </div>
                       </div>
                    </div>
                    <div id="news" data-tab-content>
                    <div class="row pt-5 tab-heading">
                        <div class="col-md-3">
                            <h5>Account Registration and Deposit</h5>
                            <p>Players begin by creating an account on the Checkers4Money platform. They provide necessary information and set up a secure payment method to deposit funds into their gaming account.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Game Selection and Wagering</h5>
                            <p>Once their accounts are funded, players can browse through a variety of checkers games available on the platform.  </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Gameplay and Strategies</h5>
                            <p>Players are matched with opponents of similar skill levels, ensuring a fair and competitive gaming experience.    </p>
                        </div>
                        <div class="col-md-3">
                            <h5>Winning and Withdrawal </h5>
                            <p>After the game concludes, the winner receives the predetermined amount based on the game's stakes. If the player loses, the betting amount is deducted from their account balance.  </p>
                        </div>
                       </div>
                    </div>

                </div>
                <div class="primary-btn bet-btn text-center mt-5">
						<a href="{{ route('play.Game') }}">PLAY NOW</a>
					</div>

            </div>
        </div>
        <div class="row">
        <div class="col-md-12">
        <div class="gamebling_content">
            <h1>Welcome to our Gambling Checkers Website!</h1>
            
            <h4>1. Sign up for a monthly subscription:</h4>
            <ul>
                <li>To access all the features of our website, including the ability to play checkers for real money, you need to subscribe for $19.99 per month.</li>
                <li>Click on the "Sign Up" button and follow the prompts to create your account and subscribe. Payment options will be provided during the signup process.</li>
            </ul> 
            <h4>2. Deposit funds:</h4>
            <ul>
                <li>Before you can start playing checkers with real money, you need to deposit funds into your account.</li>
                <li>Choose one of the available deposit options and follow the instructions to add funds to your account balance.</li>
            </ul> 
            <h4>3. Choose a betting option:</h4>
            <ul>
                <li>We offer different betting options to suit your preference. You can choose to bet $5, $10, $15, $20, or $25 per game.</li>
                <li>Make sure you have sufficient funds in your account balance to cover the chosen bet amount.</li>
            </ul> 
            <h4>4. Start a game:</h4>
            <ul>
                <li>Once you have deposited funds and selected a betting option, you are ready to start a game of checkers.</li>
                <li>Navigate to the game lobby and choose an opponent or join an open game.</li>
            </ul> 
            <h4>5. Play the game:</h4>
            <ul>
                <li>Follow the standard rules of checkers gameplay.</li>
                <li>Use the provided interface to make your moves and interact with the game board.</li>
                <li>The game will automatically calculate and display the status of your bet during the gameplay.</li>
            </ul> 
            
            <h4>6. Winning and losing:</h4>
            <ul>
                <li>If you win the game, the specified amount will be added to your account balance.</li>
                <li>If you lose the game, the specified amount will be deducted from your account balance.</li>
                <li>In case of a draw or tie, the bet amount will be refunded to your account.</li>
            </ul> 
            <h4>7. Withdraw funds:</h4>
            <ul>
                <li>If you accumulate winnings and want to withdraw funds from your account, navigate to the withdrawal section.</li>
                <li>Follow the instructions to request a withdrawal, and the funds will be transferred to your designated account.</li>
               
            </ul> 
            <h4>8. Enjoy responsibly:</h4>
            <ul>
                <li>Remember to play responsibly and within your means.</li>
                <li>Set limits for your betting and gambling activities to ensure a positive and enjoyable experience.</li>
                <li>If you need assistance or support with responsible gambling, refer to the provided resources on our website.</li>
            </ul> 
            
        
            </div>
            </div>
            
            </div>
    </div>
</section>












@endsection