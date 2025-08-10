
<!DOCTYPE html>
<html lang="en">
<head>
    
  
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('public/checkers-game/style.css') }}"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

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
    <link
        rel="stylesheet"
        href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"
        integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm"
        crossorigin="anonymous"
    />
</head>


  <style>
    .btn-background-img {

    height: 45px;
    width: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-bottom: 27px;
}

.timing_background {
    font-size: 20px;
    padding: 15px;
    margin-top: 70px;
}
.timing_background {
    font-size: 20px;
    padding: 15px;
    margin: 20px 0 0 49px !important;
}
.btn-background-img {
    height: 45px;
    margin-left: 50px;
    width: 155px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-bottom: 27px;
    margin-top: 0px;
}
    </style>
    
    
<style>
body , html{
		transition: 1s ease-in-out;
		width: 100%;
		height : 100%;
		margin : 0 0;
		padding: 0  0;
}
.square{
	float: left;
	width: 80px;
	height: 80px;
}

.white_square{
	/*background-color:#F0D2B4;*/
	background-image: url("https://checkers4money.site/public/checkers-game/img/background_for_white_square.png");
	background-size: cover;
	background-repeat: no-repeat;
}
.black_square{
	/*background-color :#BA7A3A;*/
	background-image: url("https://checkers4money.site/public/checkers-game/img/background_for_black_square.png");
	background-size: cover;
	background-repeat: no-repeat;
}
.clear_float{
	clear: both;
}

.table{
	position: relative;
	/*width: 640px;*/
	/*height: 640px;*/
	
	height: 100%;
	height: 100%;
	margin: 0 auto;
	/*background-image: url("https://checkers4money.site/public/checkers-game/img/chess_img_for_game.png") !important;*/
	/*background-image: url("https://checkers4money.site/public/checkers-game/img/new02_bkg_for_chess.png");*/
	/*background-image: url("./images/chess_img_for_game.png");*/
	background-size: contain;
	background-repeat: no-repeat;
	margin-left: 70px;
}

.highlighted {     
    border: 2px solid yellow; /* Example highlight effect */ 
    
}




.score{
/*	background-color: #1aaaad;*/
	color: white;
	display: none;
	font-size: 45px;
	font-weight: 900;
	height:150px;
	border-radius: 10%;
	left: 0px;
	letter-spacing: 1px;
	margin : 0 auto;
	padding-top: 30px;
	overflow: hidden;
	position: absolute;
	right: 0px;
	text-align: center;
	top: 15%;
	width: 200px;
	z-index: 8;
	font-family: Calibri, Candara, Segoe, 'Segoe UI', Optima, Arial, sans-serif;
	 -webkit-transition: 5s ease-in-out;
	-moz-transition: 5s ease-in-out;
  -o-transition: 5s ease-in-out;
  transition: 5s ease-in-out;
}

.checker{
	top:10px;
	left:10px;
	width: 54px;
	height: 54px;
	border-radius: 50%;
	position: absolute;
	/*border: 4px solid white;*/
	cursor: pointer;
	box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;

}
/*
.white_checker {
    /* background: #CC0000; */
    /* background-color: #144400; */
    -webkit-transition: 0.3s ease-in-out;
    -moz-transition: 0.3s ease-in-out;
    -o-transition: 0.3s ease-in-out;
    transition: 0.3s ease-in-out;
    /* background-image: url(https://checkers4money.site/public/admin/assets/images/white-checker.png); */
    /* background-image: url("https://custom.mystagingserver.site:2083/cpsess1929749323/viewer/home%2fcutommystgngs%2fpublic_html%2fcheckers%2fpublic%2fwebsite%2fimages/white-checkers-edit.png"); */
    /* background-image: url("https://custom.mystagingserver.site:2083/cpsess1929749323/viewer/home%2fcutommystgngs%2fpublic_html%2fcheckers%2fpublic%2fwebsite%2fimages/white-checkers-edit-02.png"); */
    /* background-image: url("https://custom.mystagingserver.site:2083/cpsess4321829442/viewer/home%2fcutommystgngs%2fpublic_html%2fcheckers%2fpublic%2fwebsite%2fimages/white-checkers-edit-02.png"); */
    background-image: url("../website/images/white-checkers-edit-02.png");
    background-size: 100%;
}

.black_checker {
    /* background: #00001F; */
    background-color: #3b3b3b;
    -webkit-transition: 0.3s ease-in-out;
    -moz-transition: 0.3s ease-in-out;
    -o-transition: 0.3s ease-in-out;
    transition: 0.3s ease-in-out;
    background-image: url(https://checkers4money.site/public/admin/assets/images/black-checker.png);
    background-size: 100%;
}
*/


.white_checker {
    background-color: #FBD52B !important; /* Gold color for white pieces */
    border: 4px solid #FFFFFF;
    border-radius: 50%;
    width: 54px;
    height: 54px;
    position: absolute;
    background-image: none !important;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    transition: 0.3s ease-in-out;
}

.black_checker {
    background-color: #259E8B !important; /* Teal color for black pieces */
    border: 4px solid #FFFFFF;
    border-radius: 50%;
    width: 54px;
    height: 54px;
    position: absolute;
    background-image: none !important;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    transition: 0.3s ease-in-out;
}

.black_background{
	position: fixed;
	width: 100%;
	height: 100%;
	background-color: black;
	opacity: 0.5;
	z-index:  7;
	display: none;
}

.lost_checker.checker {
    top: 54px;
    left: 97px;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    position: absolute;
    border: 4px solid white;
    cursor: pointer;
}

.lost_checker.white_checker {
    /*background: #b9b9b9;*/
    -webkit-transition: 0.3s ease-in-out;
    -moz-transition: 0.3s ease-in-out;
    -o-transition: 0.3s ease-in-out;
    transition: 0.3s ease-in-out;
}

.timing_background {
    background-image: url(https://checkers4money.site/public/checkers-game/img/btn-background-img.png);
    background-position: center;
    background-repeat: no-repeat;
    background-size: 100% 100%;
    font-size: 28px;
    padding: 30px 0px;
    color: #000;
    font-weight: 600;
}

.lost_checkers_black{
    /*top: 54px !important;*/
    left: 45px !important;
}

.lost_checkers_white{
    /*top: 54px !important;*/
    left: 145px !important;
}

.lost_checkers_white_count{
        font-size: 20px;
    color: #fff;
    font-weight: 500;
    position: absolute;
    left: 209px;
    top: 118px;
}

.lost_checkers_black_count{
        font-size: 20px;
    color: #fff;
    font-weight: 500;
    position: absolute;
    left: 108px;
    top: 118px;
}


.turn_white_checker{
    top: 55px;
    left: 20px;
}

.turn_black_checker{
    top: 55px;
    left: 20px;
}


/*background-image: url(https://checkers4money.site/public/checkers-game/img/btn-background-img.png);*/


/*. total-spectators-btn{*/
    
/*}*/



@media  only screen and (max-width : 640px){
	.table{
		width: 400px;
		height: 400px;	
	}

	.square{
		width: 50px;
		height: 50px;
	}

	.checker{
		width: 32px;
		height: 32px;
	}
}

/* New CSS*/

/*.square{*/
/*    background-color:transparent !important;*/
/*}*/

</style>




<body style="background-color: #001f02 !important">



<!-- Check for error message in the session -->
    <div class="alert alert-danger" id="error-message">You are currently in a game.</div>
<script>
    // Function to hide a specific element after a delay
    function hideElementAfterDelay(elementId, delay) {
        setTimeout(function() {
            var element = document.getElementById(elementId);
            if (element) {
                element.style.display = 'none';
            }
        }, delay);
    }
    // Hide success message after 5 seconds (5000 milliseconds)
    hideElementAfterDelay('success-message', 5000);
    // Hide error message after 5 seconds (5000 milliseconds)
    hideElementAfterDelay('error-message', 5000);
</script>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 mt-5">
            <div class="btn-background-img mt-3">
                <a class=" exit-btn" href="{{route('leave.Game',$game->id)}}">Exit</a>
            </div>
        </div>
        
    

    
    
    
    <!-- Disclaimer Modal -->
<div class="modal fade" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
                <button type="button" class="btn btn-secondary" ><a href="{{ route('home') }}">Close</a></button>
                <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;"><p style="color:black;" >Continue</p></button>
            </div>
        </div>
    </div>
</div>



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
                background: #041820;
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





    <style>
        #exit-confirmation-popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #041820;
     border: 3px dotted white !important;
    padding: 20px;
    text-align: center;
    z-index: 9999;
    color:white;
    border-radius:50px;
    
}
#confirm-exit-btn{
   width:50px;
height:40px;
    
}
#cancel-exit-btn{
     width:50px;
}
    </style>
    
    <div class="modal-body" id="exit-confirmation-popup" style="display: none;background-color:#041820">
         <div class="modal-header">
                <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
            <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
            </div>
   <p style="color:white;">Game will be lost causing other player to win are you sure you want to continue?</p>
   
    <!--<button id="confirm-exit-btn">Yes</button>-->
     <button  id="confirm-exit-btn" class="btn btn-primary" style="background-color:#fed501;"><p style="color:black;" >Yes</p></button>
    <button id="cancel-exit-btn" class="btn btn-primary">No</button>
</div>

    
        
        <script>

 

          // Function to handle player exit
function handlePlayerExit() {
    // Show exit confirmation popup
    showExitPopup();
}

// Function to show exit confirmation popup
function showExitPopup() {
    $('#exit-confirmation-popup').show();
}

// Function to declare the winner
function declareWinner(winnerColor) {
    console.log("Player with color " + winnerColor + " wins!");
    // Add any additional logic here such as displaying a message or updating the UI
}

// Attach click event listener to the "Exit" button
$('.exit-btn').click(function(event) {
    event.preventDefault(); // Prevent default link behavior

    // Call function to handle player exit
    handlePlayerExit();
});

// Handle exit confirmation
$('#confirm-exit-btn').click(function() {
    // Hide the popup
    $('#exit-confirmation-popup').hide();

    // Your logic to determine the winner
    console.log("Player exited the game.");
    // Assuming 'the_checker' array contains information about the players
    if (the_checker[1].color == "white") {
        // White player exited the game, black player wins
        declareWinner("black");
    } else {
        // Black player exited the game, white player wins
        declareWinner("white");
    }
});

// Handle cancel exit
$('#cancel-exit-btn').click(function() {
    // Hide the popup
    $('#exit-confirmation-popup').hide();
});

        </script>
        
        
        
        <style>
            .timing_background{
                font-size:20px;
                padding:15px;
            }
            .py-3{
                padding-bottom:0rem!important;
            }
        </style>
        
        
        
        <div class="col-md-4 pt-5">
            
            <div class="text-center pt-2" style="color:white; font-size:55px; font-family:orbitron;">
              
                <h1>Room Code: {{$game->room_code}}</h1>
                @if ($game)
                    @if($game->getMatchUserOne && $game->getMatchUserOne->id == auth()->user()->id )
                        <p> player 1 </p>   
                    @elseif($game->getMatchUserTwo && $game->getMatchUserTwo->id == auth()->user()->id)
                        <p> player 2 </p>
                    @else
                        <p> spectating </p>
                    @endif

                @endif
            </div>
        </div>
        

    </div>
</div>



<div class="container">
    <div class="row">
        <div class="col-md-9">
            <div class="container_1">

                <div class="next-player counter py-3">
                    <div class="occupied whitePiece" id="next-player"></div>
                    <img src="{{ asset('public/checkers-game/img/user-1.jpg') }}" class="user-img img-fluid" alt="">
                    <span
                        style="font-family: Orbitron;">{{$game && $game->getMatchUserOne ? $game->getMatchUserOne->username : ""}}</span>
                        <!--<p class="timing_background">Time Left to decide: <span class="js-timeout">1:45</span>.</p>-->
                </div>
                
                <!--<div class="game" id="game"></div>-->
                
                <!-- astea 2 sunt puse ca indexarea claselor sa inceapa de la 1 -->
                
<div class="checker white_checker" style="visibility: hidden;"> </div>
<div class="checker black_checker" style="visibility: hidden;"> </div>


<div class="square" style="display: none" id ="ht"> </div>
<div class="black_background" id="black_background"> </div>

	<div class="score" id="score">
		<br>
	</div>
<div class="table" id="table">

	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>	
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>
	<div class="checker white_checker"> </div>	

	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>
	<div class="checker black_checker"> </div>


	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="clear_float"> </div>
	
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="clear_float"> </div>

	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="clear_float"> </div>

	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="clear_float"> </div>

	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="clear_float"> </div>

	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="clear_float"> </div>

	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="clear_float"> </div>

	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="square white_square"> </div>
	<div class="square black_square"> </div>
	<div class="clear_float"> </div>

</div>
                
                <div class="counter pb-5">

                    <div>
                        <div class="occupied whitePiece"></div>
                        <span id="white-player-count-pieces"></span>
                        @if($game && $game->getMatchUserTwo)
                            <img src="{{asset('checkers-game/img/user-1.jpg')}}" class="user-img img-fluid" alt="">
                        @else
                            <a href="#"> <i class="fa-solid fa-plus"></i></a>
                        @endif
                        <span
                            style="font-size: 20px;font-family: Orbitron;">{{$game && $game->getMatchUserTwo ? $game->getMatchUserTwo->username : ""}}</span>
                    </div>
                    
                    <div>
                        <!-- <div class="occupied "></div> -->
                        <span id="black-player-count-pieces"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">

	
            <div class="play-game-right scrollbar" id="style-4">
                <div class="force-overflow"></div>
                
                <!--<h1 style="color: #fff;padding: 20px 1px; font-size: 27px; text-align: center; font-family: Orbitron;">Total Spectators</h1>-->
                
                <!--PLACING THE YELLOW BUTTON-->
                
                <div class="exit_btn_background_btn ">
                <a class="total-spectators-btn" href="javascript:;">Active Game</a>
                </div>
                
                <ul>
                                    </ul>
                
                
          
        
                 <div class="row">
                      <div class="col-md-12  mb-5">
                          
                          <div>
                              <h1 style="color: #fff;padding: 20px 1px; font-size: 27px;
                            text-align: center; font-family: Orbitron;">Turn</h1>
                          </div>
                	  
                	  <div id = "white_turn" class="turn_white_checker lost_checkers_white  checker white_checker text-center ml-5 mt-2"></div> 
                      <div id = "black_turn" class="turn_black_checker lost_checkers_black  checker black_checker text-center ml-5 mt-2"> </div>
                       
                    </div>
                    
                           <div class="nuc-mar">
                         @if ($game)
                    @if($game->getMatchUserOne && $game->getMatchUserOne->id == auth()->user()->id )
                         <p class="timing_background">Time Left to decide: <span class="js-timeout">1:45</span>.</p>
                    @elseif($game->getMatchUserTwo && $game->getMatchUserTwo->id == auth()->user()->id)
                    
                    @else
                        
                    @endif

                @endif
                        </div>
                        
                 <div class="col-md-12 mt-2 mb-5">
                   
                     <h1 style="color: #fff;padding: 20px 1px; font-size: 27px;
                            text-align: center; font-family: Orbitron;">Lost Checkers</h1>
                    <div>
                	    <div class="lost_checkers_white lost_checker checker white_checker text-center ml-5 mt-2"> </div>
                	    <p id="lost_checkers_white_count" class="lost_checkers_white_count">0</p>
                        <div class="lost_checkers_black lost_checker checker black_checker text-center ml-5 mt-2"> </div>
                        <p id="lost_checkers_black_count" class="lost_checkers_black_count">0</p>
                    </div>
                    
             
                
                     </div>
                     </div>
                     
     <!-- Custom modal HTML -->
    <div id="confirmDrawModal" class="modal" style="width:50%;margin-left:25%;margin-top:25%">
        
        <center><div class="modal-content">
             <div class="modal-header">
                <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
            <!--    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>-->
            </div>
            <!--<div class="modal-title">Confirm Draw</div>-->
            <p style="color:white;">Other player would like to draw the game, which causes neither player to win nor lose. Both parties have to agree.</p>
            <div class="modal-footer">
                <button class="btn btn-confirm" onclick="handleConfirm(true)">Confirm</button>
                <button class="btn btn-cancel" onclick="handleConfirm(false)">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Link that triggers the custom confirmation modal -->
    <div class="col-md-3 mt-5" style="margin-left:5%">
        <div class="btn-background-img">
            <a class="exits-btn" href="{{route('leave.Game',$game->id)}}" onclick="return handleLinkClick(event)">Draw</a>
        </div>
    </div>
<style>
    a.exits-btn {
    padding: 20px 100px;
    text-decoration: none;
    color: #000;
    text-align: center;
    line-height: 77px;
    margin-top: 20px;
    border-radius: 5px;
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
}
</style>
    <script>
        // Function to open the modal
        function confirmDraw() {
            document.getElementById('confirmDrawModal').style.display = 'block';
            return new Promise((resolve) => {
                window.handleConfirm = (choice) => {
                    document.getElementById('confirmDrawModal').style.display = 'none';
                    resolve(choice);
                };
            });
        }

        // Function to handle link click
        async function handleLinkClick(event) {
            event.preventDefault(); // Prevent the default action
            const result = await confirmDraw();
            if (result) {
                window.location.href = event.target.href; // Redirect if confirmed
            }
        }
    </script>         
                    <!--<div class="exit_btn_background_btn mt-5">-->
                    <!--    <a class="total-spectators-btn" href="javascript:;">Quit</a>-->
                    <!--</div>-->
                    
                    
                    <div class="container-fluid">
    <div class="row">
        <div class="col-md-3 mt-1" style="margin-left:5%">
            <div class="btn-background-img ">
                <a class=" exit-btn" href="{{route('leave.Game',$game->id)}}">Quit</a>
            </div>
        </div>
        </div>
    </div>

    
    
    
    <!-- Disclaimer Modal -->
<div class="modal fade" id="disclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
                <button type="button" class="btn btn-secondary" ><a href="{{ route('home') }}">Close</a></button>
                <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;"><p style="color:black;" >Continue</p></button>
            </div>
        </div>
    </div>
</div>
    <style>
        #exit-confirmation-popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: black;
    border: 1px solid black;
    padding: 20px;
    text-align: center;
    z-index: 9999;
    color:white;
    border-radius:50px;
    
}
#confirm-exit-btn{
    width:50px;
}
#cancel-exit-btn{
     width:50px;
}
    </style>
    
    <div id="exit-confirmation-popup" style="display: none;">
    <p>Game will be lost causing other player to win are you sure you want to continue?</p>
    <button id="confirm-exit-btn">Yes</button>
    <button id="cancel-exit-btn">No</button>
</div>

    
        
        <script>

 

          // Function to handle player exit
function handlePlayerExit() {
    // Show exit confirmation popup
    showExitPopup();
}

// Function to show exit confirmation popup
function showExitPopup() {
    $('#exit-confirmation-popup').show();
}

// Function to declare the winner
function declareWinner(winnerColor) {
    console.log("Player with color " + winnerColor + " wins!");
    // Add any additional logic here such as displaying a message or updating the UI
}

// Attach click event listener to the "Exit" button
$('.exit-btn').click(function(event) {
    event.preventDefault(); // Prevent default link behavior

    // Call function to handle player exit
    handlePlayerExit();
});

// Handle exit confirmation
$('#confirm-exit-btn').click(function() {
    // Hide the popup
    $('#exit-confirmation-popup').hide();

    // Your logic to determine the winner
    console.log("Player exited the game.");
    // Assuming 'the_checker' array contains information about the players
    if (the_checker[1].color == "white") {
        // White player exited the game, black player wins
        declareWinner("black");
    } else {
        // Black player exited the game, white player wins
        declareWinner("white");
    }
});

// Handle cancel exit
$('#cancel-exit-btn').click(function() {
    // Hide the popup
    $('#exit-confirmation-popup').hide();
});

        </script>
        
        
        
        <style>
            .timing_background{
                font-size:20px;
                padding:15px;
            }
            .py-3{
                padding-bottom:0rem!important;
            }
        </style>
        
        
        

    </div>
</div>

                <!-- <div>
                        <img src="./images/playgame-heading.png" class="img-fluid" alt="">
                    </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">RESIGN</a></h6>

                </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">DRAW</a></h6>

                </div>
                <div class="btn-background-img">
                    <h6><a href="javscript:;">QUITE</a></h6>
                </div>

                <div>
                    <img src="./images/white-img.png" class="img-fluid" alt="">
                </div>
                <div>
                    <img src="./images/dot-btn.png" class="img-fluid" alt="">
                </div>
                <div>
                    <img src="./images/your-t.png" class="img-fluid" alt="">
                </div> -->
            </div>

        </div>
    </div>
</div>

<div class="d-none">
    <audio controls id="moveSound">
        <source src="https://checkers4money.site/resources/views/website/drag.mp3" type="audio/mpeg">
    </audio>
</div>

<div class="d-none">
    <audio controls id="winSound">
        <source src="https://checkers4money.site/resources/views/website/winning.mp3" type="audio/mpeg">
    </audio>
</div>

<div id="easyModal" class="modal">
    <div class="modal-content">
        <div class="modal-body">
            <p>The <strong id="winner"></strong> player won the game !!</p>
            <p><span id="loser"></span>, whould you take your revenge ???</p>

            <div class="btn-container">
                <button class="btn" onclick="location.reload()">Yes</button>
                <button class="btn" onclick="modalClose()">No</button>
            </div>
        </div>
    </div>
</div>
<!--<script src="{{ asset('public/checkers-game/function.js') }}"></script>-->
<script src="{{ asset('public/checkers-game/script.js') }}"></script>
<script>

/*=========variabile globale=========================*/


var square_class = document.getElementsByClassName("square");
var white_checker_class = document.getElementsByClassName("white_checker");
var black_checker_class = document.getElementsByClassName("black_checker");
var table = document.getElementById("table");
var score = document.getElementById("score");
var black_background = document.getElementById("black_background");
var moveSound = document.getElementById("moveSound");
var winSound = document.getElementById("winSound");
var windowHeight = window.innerHeight
|| document.documentElement.clientHeight
|| document.body.clientHeight;  ;
var windowWidth =  window.innerWidth
|| document.documentElement.clientWidth
|| document.body.clientWidth;
var moveLength = 80 ;
var moveDeviation = 10;
var Dimension = 1;
var selectedPiece,selectedPieceindex;
var upRight,upLeft,downLeft,downRight;  // toate variantele posibile de mers pt o  dama
var contor = 0 , gameOver = 0;
var bigScreen = 1;

var block = [];
var w_checker = [];
var b_checker = [];
var the_checker ;
var oneMove;
var anotherMove;
var mustAttack = false;
var multiplier = 1 // 2 daca face saritura 1 in caz contrat

var tableLimit,reverse_tableLimit ,  moveUpLeft,moveUpRight, moveDownLeft,moveDownRight , tableLimitLeft, tableLimitRight;

/*================================*/
	getDimension();
	if(windowWidth > 640){
		moveLength = 80;
		moveDeviation = 10;
	}
	else{
		moveLength = 50;
		moveDeviation = 6;
	}

/*================declararea claselor=========*/

var square_p = function(square,index){
	this.id = square;
	this.ocupied = false;
	this.pieceId = undefined;
	this.id.onclick = function() {
		makeMove(index);
	}
}

var checker = function(piece,color,square) {
	this.id = piece;
	this.color = color;
	this.king = false;
	this.ocupied_square = square;
	this.alive = true;
	this.attack = false;
	if(square%8){
		this.coordX= square%8;
		this.coordY = Math.floor(square/8) + 1 ;
	}
	else{
		this.coordX = 8;
		this.coordY = square/8 ;
	}
	this.id.onclick = function  () {
		showMoves(piece);	
	}
}

checker.prototype.setCoord = function(X,Y){
	var x = (this.coordX - 1  ) * moveLength + moveDeviation;
	var y = (this.coordY - 1 ) * moveLength  + moveDeviation;
	this.id.style.top = y + 'px';
	this.id.style.left = x + 'px';
}

checker.prototype.changeCoord = function(X,Y){
	this.coordY +=Y;
	this.coordX += X;
}

// checker.prototype.checkIfKing = function () {
// 	if(this.coordY == 8 && !this.king &&this.color == "white"){
// 		this.king = true;
// 		this.id.style.border = "4px solid #FFFF00";
// 	}
// 	if(this.coordY == 1 && !this.king &&this.color == "black"){
// 		this.king = true;
// 		this.id.style.border = "4px solid #FFFF00";
// 	}
// }


checker.prototype.checkIfKing = function () {
    if (this.coordY == 8 && !this.king && this.color == "white") {
        this.king = true;
        this.id.style.border = "4px solid #FFFF00";
        // Add crown image for white king
        if (this.color == "white") {
            this.id.style.backgroundImage = "url('https://checkers4money.site/public/user-images/green_cro.png')"; // Assuming white crown image path is 'white_crown.png'
            this.id.style.backgroundSize = "contain";
            this.id.style.backgroundRepeat = "no-repeat";
        }
    }
    if (this.coordY == 1 && !this.king && this.color == "black") {
        this.king = true;
        this.id.style.border = "4px solid #FFFF00";
        // Add crown image for black king
        if (this.color == "black") {
            this.id.style.backgroundImage = "url('https://checkers4money.site/public/user-images/black_cro_.png')"; // Assuming black crown image path is 'black_crown.png'
            this.id.style.backgroundSize = "contain";
            this.id.style.backgroundRepeat = "no-repeat";
        }
    }
}


/*===============Initializarea campurilor de joc =================================*/


for (var i = 1; i <=64; i++)
	block[i] =new square_p(square_class[i],i);

/*==================================================*/


/*================initializarea damelor =================================*/

	// damele albe 
for (var i = 1; i <= 4; i++){
	w_checker[i] = new checker(white_checker_class[i], "white", 2*i -1 );
	w_checker[i].setCoord(0,0);
	block[2*i - 1].ocupied = true;
	block[2*i - 1].pieceId =w_checker[i];
}

for (var i = 5; i <= 8; i++){
	w_checker[i] = new checker(white_checker_class[i], "white", 2*i );
	w_checker[i].setCoord(0,0);
	block[2*i].ocupied = true;
	block[2*i].pieceId = w_checker[i];
}

for (var i = 9; i <= 12; i++){
	w_checker[i] = new checker(white_checker_class[i], "white", 2*i - 1 );
	w_checker[i].setCoord(0,0);
	block[2*i - 1].ocupied = true;
	block[2*i - 1].pieceId = w_checker[i];
}

//damele negre
for (var i = 1; i <= 4; i++){
	b_checker[i] = new checker(black_checker_class[i], "black", 56 + 2*i  );
	b_checker[i].setCoord(0,0);
	block[56 +  2*i ].ocupied = true;
	block[56+  2*i ].pieceId =b_checker[i];
}

for (var i = 5; i <= 8; i++){
	b_checker[i] = new checker(black_checker_class[i], "black", 40 +  2*i - 1 );
	b_checker[i].setCoord(0,0);
	block[ 40 + 2*i - 1].ocupied = true;
	block[ 40 + 2*i - 1].pieceId = b_checker[i];
}

for (var i = 9; i <= 12; i++){
	b_checker[i] = new checker(black_checker_class[i], "black", 24 + 2*i  );
	b_checker[i].setCoord(0,0);
	block[24 + 2*i ].ocupied = true;
	block[24 + 2*i ].pieceId = b_checker[i];
}

/*========================================================*/



/*================SELECTIA UNEI PIESE==============*/
the_checker = w_checker;

function showMoves (piece) {
	/* daca a fost selectat inainte o piesa stergem drumurile ei actualizand nu drumurile  Game made by Cojocaru Calin George all rights reserved piesei noi s
	electat
  
	*/
	
	var match = false;
	mustAttack = false;
	if(selectedPiece){
			erase_roads(selectedPiece);
	}
	selectedPiece = piece;
	var i,j; // retine indicele damei
	for ( j = 1; j <= 12; j++){
		if(the_checker[j].id == piece){
			i = j;
			selectedPieceindex = j;
			match = true;
		}
	}

	if(oneMove && !attackMoves(oneMove)){
		changeTurns(oneMove);
		oneMove = undefined;
		return false;
	}
	if(oneMove && oneMove != the_checker[i] ){
		return false;
	}

	if(!match) {
	 return 0 ; // daca nu a fost gasit nicio potrivire ; se intampla cand de exemplu rosu muta iar tu apasi pe negru
	}

	/*===acum in functie de culoarea lor setez marginile si miscarile damei===*/
	if(the_checker[i].color =="white"){
		tableLimit = 8;
		tableLimitRight = 1;
		tableLimitLeft = 8;
		moveUpRight = 7;
		moveUpLeft = 9;
		moveDownRight = - 9;
		moveDownLeft = -7;
	}
	else{
		tableLimit = 1;
		tableLimitRight = 8;
		tableLimitLeft = 1;
		moveUpRight = -7;
		moveUpLeft = -9;
		moveDownRight = 9;
		moveDownLeft = 7;
	}
 	/*===========VERIFIC DACA POT ATACA====*/


		attackMoves(the_checker[i]); // verifica daca am vreo miscare de atac
	

	/*========DACA NU POT ATACA VERIFIC DACA POT MERGE======*/

 	if(!mustAttack){
 	  downLeft = checkMove( the_checker[i] , tableLimit , tableLimitRight , moveUpRight , downLeft);
		downRight = checkMove( the_checker[i] , tableLimit , tableLimitLeft , moveUpLeft , downRight);
		if(the_checker[i].king){
			upLeft = checkMove( the_checker[i] , reverse_tableLimit , tableLimitRight , moveDownRight , upLeft);
			upRight = checkMove( the_checker[i], reverse_tableLimit , tableLimitLeft , moveDownLeft, upRight)
		}
	}
	if(downLeft || downRight || upLeft || upRight){
			return true;
		}
	return false;
	
}


function erase_roads(piece){
	if(downRight) block[downRight].id.style.background = "#BA7A3A";
	if(downLeft) block[downLeft].id.style.background = "#BA7A3A";
	if(upRight) block[upRight].id.style.background = "#BA7A3A";
	if(upLeft) block[upLeft].id.style.background = "#BA7A3A";
}
		
/*=============MUTAREA PIESEI======*/

// function makeMove (index) {
// 	var isMove = false;
// 	if(!selectedPiece) // daca jocu de abea a inceput si nu a fost selectata nicio piesa
// 		return false;
// 	if(index != upLeft && index != upRight && index != downLeft && index != downRight){
// 		erase_roads(0);
// 		selectedPiece = undefined;
// 		return false;
// 	}

//  /* =========perspectiva e a jucatorului care muta ======*/
// 	if(the_checker[1].color=="white"){
// 		cpy_downRight = upRight;
// 		cpy_downLeft = upLeft;
// 		cpy_upLeft = downLeft;
// 		cpy_upRight = downRight;
// 	}
// 	else{
// 		cpy_downRight = upLeft;
// 		cpy_downLeft = upRight;
// 		cpy_upLeft = downRight;
// 		cpy_upRight = downLeft;
// 	}  

// 	if(mustAttack)  // ca sa stiu daca sar doar un rand sau 2 
// 		multiplier = 2;
// 	else
// 		multiplier = 1;


// 		if(index == cpy_upRight){
// 			isMove = true;		
// 			if(the_checker[1].color=="white"){
// 				// muta piesa
// 				executeMove( multiplier * 1, multiplier * 1, multiplier * 9 );
// 				//elimina piesa daca a fost executata o saritura
// 				if(mustAttack) eliminateCheck(index - 9);
// 			}
// 			else{
// 				executeMove( multiplier * 1, multiplier * -1, multiplier * -7);
// 				if(mustAttack) eliminateCheck( index + 7 );
// 			}
// 		}

// 		if(index == cpy_upLeft){
	
// 			isMove = true;
// 			if(the_checker[1].color=="white"){
// 				executeMove( multiplier * -1, multiplier * 1, multiplier * 7);
// 			 	if(mustAttack)	eliminateCheck(index - 7 );				
// 			}
// 			else{
// 				executeMove( multiplier * -1, multiplier * -1, multiplier * -9);
// 				if (mustAttack) eliminateCheck( index + 9 );
// 			}
// 		}

// 		if(the_checker[selectedPieceindex].king){

// 			if(index == cpy_downRight){
// 				isMove = true;
// 				if(the_checker[1].color=="white"){
// 					executeMove( multiplier * 1, multiplier * -1, multiplier * -7);
// 					if(mustAttack) eliminateCheck ( index  + 7) ;
// 				}
// 				else{
// 					executeMove( multiplier * 1, multiplier * 1, multiplier * 9);
// 					if(mustAttack) eliminateCheck ( index  - 9) ;
// 				}
// 			}

// 		if(index == cpy_downLeft){
// 			isMove = true;
// 				if(the_checker[1].color=="white"){
// 					executeMove( multiplier * -1, multiplier * -1, multiplier * -9);
// 					if(mustAttack) eliminateCheck ( index  + 9) ;
// 				}
// 				else{
// 					executeMove( multiplier * -1, multiplier * 1, multiplier * 7);
// 					if(mustAttack) eliminateCheck ( index  - 7) ;
// 				}
// 			}
// 		}

// 	erase_roads(0);
// 	the_checker[selectedPieceindex].checkIfKing();

// 	// schimb randul
// 	if (isMove) {
// 			playSound(moveSound);
// 			anotherMove = undefined;
// 		 if(mustAttack) {
// 			 	anotherMove = attackMoves(the_checker[selectedPieceindex]);
// 		 }
// 		if (anotherMove){
// 			oneMove = the_checker[selectedPieceindex];
// 			showMoves(oneMove);
// 		}
// 		else{
// 			oneMove = undefined;
// 		 	changeTurns(the_checker[1]);
// 		 	gameOver = checkIfLost();
// 		 	if(gameOver) { setTimeout( declareWinner(),3000 ); return false};
// 		 	gameOver = checkForMoves();
// 		 	if(gameOver) { setTimeout( declareWinner() ,3000) ; return false};
// 		}
// 	}
// }

/*===========MUTAREA PIESEI-SCHIMBAREA COORDONATELOR======*/

function executeMove (X,Y,nSquare){
	// schimb coordonate piesei mutate
	the_checker[selectedPieceindex].changeCoord(X,Y); 
	the_checker[selectedPieceindex].setCoord(0,0);
	// eliberez campul pe care il ocupa piesa si il ocup pe cel pe care il va ocupa
	block[the_checker[selectedPieceindex].ocupied_square].ocupied = false;			
	//alert (the_checker[selectedPieceindex].ocupied_square);
	block[the_checker[selectedPieceindex].ocupied_square + nSquare].ocupied = true;
	block[the_checker[selectedPieceindex].ocupied_square + nSquare].pieceId = 	block[the_checker[selectedPieceindex].ocupied_square ].pieceId;
	block[the_checker[selectedPieceindex].ocupied_square ].pieceId = undefined; 	
	the_checker[selectedPieceindex].ocupied_square += nSquare;

}

function checkMove(Apiece,tLimit,tLimit_Side,moveDirection,theDirection){
	if(Apiece.coordY != tLimit){
		if(Apiece.coordX != tLimit_Side && !block[ Apiece.ocupied_square + moveDirection ].ocupied){
			block[ Apiece.ocupied_square + moveDirection ].id.style.background = "#704923";
			theDirection = Apiece.ocupied_square + moveDirection;
		}
	else
			theDirection = undefined;
	}
	else
		theDirection = undefined;
	return theDirection;
}



function  checkAttack( check , X, Y , negX , negY, squareMove, direction){
	if(check.coordX * negX >= 	X * negX && check.coordY *negY <= Y * negY && block[check.ocupied_square + squareMove ].ocupied && block[check.ocupied_square + squareMove].pieceId.color != check.color && !block[check.ocupied_square + squareMove * 2 ].ocupied){
		mustAttack = true;
		direction = check.ocupied_square +  squareMove*2 ;
		block[direction].id.style.background = "#704923";
		return direction ;
	}
	else
		direction =  undefined;
		return direction;
}

function eliminateCheck(indexx){
	if(indexx < 1 || indexx > 64)
		return  0;

	var x =block[ indexx ].pieceId ;
	x.alive =false;
	block[ indexx ].ocupied = false;
	x.id.style.display  = "none";
}

 	
function attackMoves(ckc){

 		upRight = undefined;
 		upLeft = undefined;
 		downRight = undefined;
 		downLeft = undefined;

 	if(ckc.king ){
 		if(ckc.color == "white"){
			upRight = checkAttack( ckc , 6, 3 , -1 , -1 , -7, upRight );
			upLeft = checkAttack( ckc, 3 , 3 , 1 , -1 , -9 , upLeft );
		}
		else{
	 		downLeft = checkAttack( ckc , 3, 6, 1 , 1 , 7 , downLeft );
			downRight = checkAttack( ckc , 6 , 6 , -1, 1 ,9 , downRight );		
		}
	}
	if(ckc.color == "white"){
	 	downLeft = checkAttack( ckc , 3, 6, 1 , 1 , 7 , downLeft );
		downRight = checkAttack( ckc , 6 , 6 , -1, 1 ,9 , downRight );
	}
	else{
		upRight = checkAttack( ckc , 6, 3 , -1 , -1 , -7, upRight );
		upLeft = checkAttack( ckc, 3 , 3 , 1 , -1 , -9 , upLeft );
	}
 	
 	if(ckc.color== "black" && (upRight || upLeft || downLeft || downRight ) ) {
	 	var p = upLeft;
	 	upLeft = downLeft;
	 	downLeft = p;

	 	p = upRight;
	 	upRight = downRight;
	 	downRight = p;

	 	p = downLeft ;
	 	downLeft = downRight;
	 	downRight = p;

	 	p = upRight ;
	 	upRight = upLeft;
	 	upLeft = p;
 	}
 	if(upLeft != undefined || upRight != undefined || downRight != undefined || downLeft != undefined){
 		return true;

 	}
 	return false;
}

function changeTurns(ckc){
		if(ckc.color=="white")
	the_checker = b_checker;
else
	the_checker = w_checker;
 }

function checkIfLost(){
	var i;
	for(i = 1 ; i <= 12; i++)
		if(the_checker[i].alive)
			return false;
	return true;
}

function  checkForMoves(){
	var i ;
	for(i = 1 ; i <= 12; i++)
		if(the_checker[i].alive && showMoves(the_checker[i].id)){
			erase_roads(0);
			return false;
		}
	return true;
}



function declareWinner() {
    playSound(winSound);
    black_background.style.display = "none";
    score.style.display = "block";
score.style.width = "400px";
score.style.height = "400px";
    setTimeout(function() {
        var winner;
        if (the_checker[1].color == "white") {
            winner ='<img src="https://checkers4money.site/public/user-images/Trophy_black.png" height="380px">';
            text= "Black";
        } else {
            winner = '<img src="https://checkers4money.site/public/user-images/Trophy_green.png" height="380px">';
            text= "Green";
        }

        score.innerHTML = winner + " wins";
        //score.innerHTML = text + " wins";

        // Redirect to a new game after 3 seconds
        setTimeout(function() {
            window.location.href = "{{ route('play.Game') }}"; // Replace "new_game_url" with the URL of your new game
        }, 5000);
    }, 3000); // Pause for 3 seconds before displaying the winner message and redirecting
}

function playSound(sound){
	if(sound) sound.play();
}


function getDimension (){
	contor ++;
 windowHeight = window.innerHeight
	|| document.documentElement.clientHeight
	|| document.body.clientHeight;  ;
 windowWidth =  window.innerWidth
	|| document.documentElement.clientWidth
	|| document.body.clientWidth;
}




document.getElementsByTagName("BODY")[0].onresize = function(){

	getDimension();
	var cpy_bigScreen = bigScreen ;

if(windowWidth < 650){
		moveLength = 50;
		moveDeviation = 6; 
		if(bigScreen == 1) bigScreen = -1;
	}
if(windowWidth > 650){
		moveLength = 80;
		moveDeviation = 10; 
		if(bigScreen == -1) bigScreen = 1;
	}

	if(bigScreen !=cpy_bigScreen){
	for(var i = 1; i <= 12; i++){
		b_checker[i].setCoord(0,0);
		w_checker[i].setCoord(0,0);
	}
	}
}

// Timer CountDown

console.log(the_checker[1].color);
var interval;


function countdown() {
    interval = setInterval(function() {
        var timer = $('.js-timeout').html();
        timer = timer.split(':');
        var minutes = parseInt(timer[0], 10);
        var seconds = parseInt(timer[1], 10);
        seconds -= 1;
        if (minutes < 0) return;
        else if (seconds < 0 && minutes != 0) {
            minutes -= 1;
            seconds = 45;
        } else if (seconds < 10 && String(seconds).length != 2) seconds = '0' + seconds;

        $('.js-timeout').html(minutes + ':' + seconds);

        if (minutes == 0 && seconds == 0) {
            clearInterval(interval);
            // Switch turns
            changeTurns(the_checker[1]);
            // Restart the timer for the next turn
            $('.js-timeout').text("1:45");
            countdown();
        }
    }, 1000);
}

$('.js-timeout').text("1:45");
countdown();

$('#js-resetTimer').click(function() {
    $('.js-timeout').text("1:45");
    clearInterval(interval);
});
// code added//
function makeMove(index) {
    var isMove = false;
    if (!selectedPiece) // If no piece is selected
        return false;
    
    // Check if the index corresponds to valid movement directions
    if (index != upLeft && index != upRight && index != downLeft && index != downRight) {
        erase_roads(0); // Clear any displayed movement paths
        selectedPiece = undefined; // Deselect the piece
        return false;
    }

    // Define movement directions for black pieces
    if (the_checker[1].color == "white") {
        cpy_downRight = upRight;
        cpy_downLeft = upLeft;
        cpy_upLeft = downLeft;
        cpy_upRight = downRight;
    } else {
        cpy_downRight = upLeft;
        cpy_downLeft = upRight;
        cpy_upLeft = downRight;
        cpy_upRight = downLeft;
    }

    // Define the multiplier based on attack status
    if (mustAttack)
        multiplier = 2;
    else
        multiplier = 1;

    // Check the movement direction and execute the move accordingly
    if (index == cpy_upRight) {
        isMove = true;
        if (the_checker[1].color == "white") {
            executeMove(multiplier * 1, multiplier * 1, multiplier * 9);
            if (mustAttack) eliminateCheck(index - 9);
        } else {
            executeMove(multiplier * 1, multiplier * -1, multiplier * -7);
            if (mustAttack) eliminateCheck(index + 7);
        }
    }

    if (index == cpy_upLeft) {
        isMove = true;
        if (the_checker[1].color == "white") {
            executeMove(multiplier * -1, multiplier * 1, multiplier * 7);
            if (mustAttack) eliminateCheck(index - 7);
        } else {
            executeMove(multiplier * -1, multiplier * -1, multiplier * -9);
            if (mustAttack) eliminateCheck(index + 9);
        }
    }
if(the_checker[selectedPieceindex].king){

			if(index == cpy_downRight){
				isMove = true;
				if(the_checker[1].color=="white"){
					executeMove( multiplier * 1, multiplier * -1, multiplier * -7);
					if(mustAttack) eliminateCheck ( index  + 7) ;
				}
				else{
					executeMove( multiplier * 1, multiplier * 1, multiplier * 9);
					if(mustAttack) eliminateCheck ( index  - 9) ;
				}
			}

		if(index == cpy_downLeft){
			isMove = true;
				if(the_checker[1].color=="white"){
					executeMove( multiplier * -1, multiplier * -1, multiplier * -9);
					if(mustAttack) eliminateCheck ( index  + 9) ;
				}
				else{
					executeMove( multiplier * -1, multiplier * 1, multiplier * 7);
					if(mustAttack) eliminateCheck ( index  - 7) ;
				}
			}
		}

    // Similar logic for downRight and downLeft...

    erase_roads(0); // Clear any displayed movement paths
    the_checker[selectedPieceindex].checkIfKing(); // Check if the selected piece becomes a king

    // Restart the timer after the move
    restartTimer();

    // Check if the move resulted in another possible move
    if (isMove) {
        playSound(moveSound); // Play move sound effect
        anotherMove = undefined;
        if (mustAttack) {
            anotherMove = attackMoves(the_checker[selectedPieceindex]);
        }
        if (anotherMove) {
            oneMove = the_checker[selectedPieceindex];
            showMoves(oneMove); // Show possible moves for the piece
        } else {
            oneMove = undefined;
            changeTurns(the_checker[1]); // Change turns
            gameOver = checkIfLost(); // Check if the game is over
            if (gameOver) {
                setTimeout(declareWinner(), 3000); // Declare winner after a delay
                return false;
            }
            gameOver = checkForMoves(); // Check if there are any available moves
            if (gameOver) {
                setTimeout(declareWinner(), 3000); // Declare winner after a delay
                return false;
            }
        }
    }




    // Rest of your makeMove function...

    // Restart the timer after the move
    restartTimer();
}

function restartTimer() {
    clearInterval(interval); // Clear the existing interval
    $('.js-timeout').text("1:45"); // Reset the timer to initial value
    countdown(); // Start the timer again
}


// code end//










const divs = document.querySelectorAll('.checker');

const abc = ()=> {
    var audio = new Audio("https://www.fesliyanstudios.com/play-mp3/389");

    audio.oncanplaythrough = function(){
    audio.play();
    audio.loop = false;    
  }
}

divs.forEach(el => el.addEventListener('click', event => {
    return abc();
}));


// FOR COUNTING LOST CHECKER
setInterval( function() {
    
    if(the_checker[1].color == "white")
    {
        document.getElementById("white_turn").classList.add("highlighted");
        document.getElementById("black_turn").classList.remove("highlighted");
    }
    else
    {
         document.getElementById("black_turn").classList.add("highlighted");
        document.getElementById("white_turn").classList.remove("highlighted");
    }
    
const blackCheckers = document.querySelectorAll('.black_checker'); 
const whiteCheckers = document.querySelectorAll('.white_checker');

let blackSpanCount = document.getElementById("lost_checkers_black_count");
let whiteSpanCount = document.getElementById("lost_checkers_white_count");

let hiddenBlackCheckersCount = 0; 
let hiddenWhiteCheckersCount = 0; 

blackCheckers.forEach(checker => { 
    console.log(window.getComputedStyle(checker).getPropertyValue('display'));
    if (window.getComputedStyle(checker).getPropertyValue('display') === 'none') 
        {    
          
            hiddenBlackCheckersCount++;    
            blackSpanCount.innerHTML  = hiddenBlackCheckersCount;
        } 
    
    }
    
); // Check for display: none property for white checkers 



whiteCheckers.forEach(checker => {     
    if (window.getComputedStyle(checker).getPropertyValue('display') === 'none') 
    {
        hiddenWhiteCheckersCount++;     
        whiteSpanCount.innerHTML  = hiddenWhiteCheckersCount;
    } 
    }
); // Output the counts of hidden black and white checkers 

console.log("Hidden black checkers count: ", hiddenBlackCheckersCount); 
console.log("Hidden white checkers count: ", hiddenWhiteCheckersCount);
}, 1000)



// lost_checkers_black_count.textContent = `${hiddenBlackCheckersCount}`;
// lost_checkers_white_count.textContent = `${hiddenWhiteCheckersCount}`;


console.log()

const checkers = document.querySelectorAll('.black_checker, .white_checker'); // Function to toggle highlight effect 



function toggleHighlight() 
{     // Remove highlight from previously highlighted checkers     
    document.querySelectorAll('.highlighted').forEach(element => 
        {         
            element.classList.remove('highlighted');     
            
        });     // Add highlight to the clicked checker     
        
        this.classList.toggle('highlighted'); 
    
} // Attach click event listener to each checker 

checkers.forEach(checker => {     
    checker.addEventListener('click', toggleHighlight); 
    
});


</script>



</body>
</html>
