@extends('website.layouts.main')

@section('content')
@push('css')
<style>
.why-choose-section .inner-div img{
    width:100px;
    height:100px;
    margin-top:20px;
}
</style>
@endpush


<section class="blog-banner contact-us-page-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 text-center mx-auto">
                <img src="{{asset('public/website/images/about-us.png')}}" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>

<section class="who-we-are">
    <!-- <div class="who-we-are-right">
        <img src="{{asset('public/website/images/w1.png')}}" class="img-fluid">
    </div> -->
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center py-3">
                <h1 class="about-us-mainheading">Welcome to our Gambling Checkers Website!</h1>
                </div>
            <div class="col-md-6">
                <div class="who-img-set">
                    <img src="{{asset('public/website/images/about-us-img.png')}}" width="100%" class="img-fluid">
                </div>
                
                
            </div>
            <div class="col-md-6">
                <div class="who-content-set">
                    <!-- <h2>WHAT WE DO</h2> -->
                    <div class="pt-4">
                        <!--<img src="{{asset('public/website/images/what-we-heading.png')}}" class="img-fluid" alt="">-->
                        <h2 class="about-us-subheading">Mission Statement:</h2>
                    </div>
                    <p class="pb-4">Our overarching mission is to establish an environment that seamlessly combines safety and entertainment for our valued players, offering them the exhilaration of their favorite game while presenting the prospect to earn tangible rewards. 
                    Our unwavering commitment rests on upholding the highest standards of integrity, security, and transparency, thereby ensuring an equitable opportunity for every participant to achieve success. </p>
                    <h2 class="about-us-subheading">Gameplay and Betting Experience:</h2>
                    <p>At Checkers4Money, we have meticulously designed a user-centric platform that guarantees a hassle-free and gratifying experience for all enthusiasts of checkers, irrespective of their skill level. Our interface is intuitively crafted, facilitating effortless 
                    navigation and enjoyment. Players can select from a range of betting options, spanning from $5 to $25 per game, enabling them to tailor their gaming experience to their comfort level and desired level of challenge. With each strategic move, the thrill of competition 
                    escalates as participants engage in exhilarating contests against adept adversaries.</p>
                </div>
            </div>
             <div class="col-md-12">
                 <div class="who-content-set pt-5">
                     <h2>1. Register for a monthly subscription</h2>
                     <p>•	To access all features on our website, including the option to play checkers for real money, you must subscribe for $14.99 per month.</p>
                     <p>•	Click the "Sign Up" button and follow the on-screen instructions to create your account and subscribe. Payment choices will be presented during the sign-up process.</p>
                     
                    <h2>2.	Fund your account</h2>
                    <p>•	Before you can commence playing checkers with real money, it's necessary to deposit money into your account.</p>
                    <p>•	Select one of the available deposit methods and adhere to the provided instructions to add funds to your account balance.</p>
                    
                     <h2>3.	Select a betting preference</h2>
                     <p>•	We provide various betting alternatives to accommodate your preferences. You can opt to wager $5, $10, $15, $20, or $25 per game.</p>
                     <p>•	Ensure that your account balance has sufficient funds to cover your chosen betting amount.</p>
                     
                     <h2>4.	Initiate a game</h2>
                     <p>•	After you have successfully deposited funds and chosen a betting preference, you're ready to start a game of checkers.</p>
                     <p>•	Navigate to the game lobby and either select an opponent or join an open game.</p>
                     
                     <h2>5.	Play the game</h2>
                     <p>•	Abide by the standard rules of checkers gameplay.</p>
                     <p>•	Utilize the provided interface to execute your moves and interact with the game board.</p>
                     <p>•	The game will automatically calculate and display the status of your bet during gameplay.</p>
                     
                     <h2>6.	Victories and losses</h2>
                     <p>•	If you emerge victorious in the game, the specified amount will be added to your account balance.</p>
                     <p>•	In the event of a loss, the specified amount will be deducted from your account balance.</p>
                     <p>•	Should the game end in a draw or tie, the bet amount will be reimbursed to your account.</p>
                     
                     <h2>7.	Withdraw your funds</h2>
                     <p>•	If you accumulate winnings and wish to withdraw funds from your account, navigate to the withdrawal section.</p>
                     <p>•	Follow the provided instructions to initiate a withdrawal, and the funds will be transferred to your designated account.</p>
                     
                     <h2>8.	Play responsibly</h2>
                     <p>•	Always bear in mind the importance of responsible gaming.</p>
                     <p>•	Establish limits for your betting and gambling activities to ensure a positive and enjoyable gaming experience.</p>
                     <p>•	If you require assistance or support with responsible gambling, consult the available resources on our website.</p>
                     
                     </div>
                 </div>
            
        </div>

        <!-- <div class="row">
            <div class="col-md-12 pt-5">
                <div class="we-are">
                    <h2>Our Founders</h2>
                    <p>when an unknown printer took a glley of type and scrambled it to make a type secimen book It has surived not only five centuries, but also the leap into
                        electronic typesetting, remaining essentially unchanged. popularised in the 1960s with the release Letraset sheets conaining Ipsum passages and more
                        recently with desktop publising software like Aldus PageMaker including versions of Lorem Ipsum s simply dummy text printing a typesetting industry
                        Lorem Ipsum has been the idustry's standard dummy text ever since the when an unknown prinera glley of type and scrambled it to make type secimen
                        book It has surived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchngedpopularised make type secimen
                        book It has surived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. popularised in the 1960s with
                        the release Letraset sheets conaining Ipsum passages and more recently with desktop publising software like Aldus PageMaker including vrsions Lorem
                        Ipsum s simply dummy text printing a typesetting industry Lorem Ipsum has been .</p>

                    <h2>Our Moonshot</h2>
                    <p>when an unknown printer took a glley of type and scrambled it to make a type secimen book It has surived not only five centuries, but also the leap into
                        electronic typesetting, remaining essentially unchanged. popularised in the 1960s with the release Letraset sheets conaining Ipsum passages and more
                        recently with desktop publising software like Aldus PageMaker including versions of Lorem Ipsum s simply dummy text printing a typesetting industry
                        Lorem Ipsum has been the idustry's standard dummy text ever since the when an unknown prinera glley of type and scrambled it to make type secimen
                        book It has surived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchngedpopularised make type secimen
                        book It has surived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. popularised in the 1960s with
                        the release Letraset sheets conaining Ipsum passages and more recently with desktop publising software like Aldus PageMaker including vrsions Lorem
                        Ipsum s simply dummy text printing a typesetting industry Lorem Ipsum has been .</p>


                   
                </div>
            </div>
        </div> -->
    </div>
</section>

<section class="third-wrap why-choose-section">
    <div class="container ">
        <div class="row frame">
            <div class="col-md-10 mx-auto">
                <!-- <h1>HOW IT WORKS</h1> -->
                <div class="text-center py-3">
                    <img src="{{asset('public/website/images/why-chhose-heading.png')}}" class="img-fluid heading-image" alt="">
                </div>
                <p>At Checkers4Money, we understand that choosing the right online gambling platform is a decision that should be made with careful consideration. With so many options available in the digital realm, it's essential to select a platform that not only provides an enjoyable gaming experience but also guarantees security, fairness, and exceptional value for your money. We are proud to present compelling reasons why Checkers4Money should be your top choice when it comes to online checkers gambling.</p>
            </div>
            <div class="col-md-4">
                <div class="inner-div first">
                    <a href="javscript:;"><img src="{{asset('public/website/images/wc-1.png')}}" class="img-fluid" alt=""></a>
                    <h5>Unmatched Gaming Experience</h5>
                    <!--<p>Unmatched Gaming Experience</p>-->
                </div>
            </div>
            <div class="col-md-4">
                <div class="inner-div second">
                    <img src="{{asset('public/website/images/wc-2.png')}}" class="img-fluid" alt="">
                    <h5>Fair Play and Transparency</h5>
                    <!--<p>Lorem ipsum dolor sit amet.</p>-->
                </div>
            </div>
            <div class="col-md-4">
                <div class="inner-div third">
                    <img src="{{asset('public/website/images/wc-3.png')}}" class="img-fluid" alt="">
                    <h5>Affordable Monthly Subscription</h5>
                    <!--<p>Affordable Monthly Subscription</p>-->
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


<section>
    <div class="container">
        <div id="accordion" class="py-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center pb-5">
                        <img src="{{asset('public/website/images/faq.png')}}" class="img-fluid" alt="">
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-239">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-239" aria-expanded="true" aria-controls="#collapse-239"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>Is Checkers4Money a safe and trustworthy platform?</button>
                        </div>
                        <div id="collapse-239" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>Yes, Checkers4Money prioritizes the safety and security of our users. We employ cutting-edge encryption technology to protect your personal and financial information. Additionally, our games are fair and regularly audited to ensure transparency and integrity.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-240">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-240" aria-expanded="true" aria-controls="#collapse-239"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>What payment methods can I use on Checkers4Money?</button>
                        </div>
                        <div id="collapse-240" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>We offer a wide range of payment options, including credit/debit cards, e-wallets, bank transfers, and cryptocurrency. You can choose the method that suits you best, and all transactions are processed securely.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3 ">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-239">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-241" aria-expanded="true" aria-controls="#collapse-241"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>Can I play Checkers4Money games on my mobile device?</button>
                        </div>
                        <div id="collapse-241" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>Absolutely! Checkers4Money is fully optimized for mobile play. You can access our platform on smartphones and tablets via your web browser or by downloading our dedicated mobile app for an immersive gaming experience on the go.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-239">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-242" aria-expanded="true" aria-controls="#collapse-239"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>Do you offer any bonuses or promotions? </button>
                        </div>
                        <div id="collapse-242" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>Yes, we frequently run promotions and offer bonuses to our players. These can include welcome bonuses for new users, cashback offers, and special promotions tied to specific games or events. Be sure to check our promotions page regularly to take advantage of these exciting offers.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-239">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-243" aria-expanded="true" aria-controls="#collapse-239"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>What responsible gambling features are available on Checkers4Money?</button>
                        </div>
                        <div id="collapse-243" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>At Checkers4Money, we are committed to promoting responsible gambling. We provide tools such as deposit limits, self-exclusion options, and links to support organizations for those who may need assistance. Our goal is to ensure that your gambling experience remains enjoyable and within your control.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card border-0">
                        <div class="card-header p-0 border-0" id="heading-239">
                            <button class="btn btn-link accordion-title border-0 collapse" data-toggle="collapse" data-target="#collapse-244" aria-expanded="true" aria-controls="#collapse-239"><i class="fas fa-minus text-center d-flex align-items-center justify-content-center h-100"></i>Is customer support available 24/7, and how can I contact Checkers4Money for assistance?</button>
                        </div>
                        <div id="collapse-244" class="collapse " aria-labelledby="heading-239" data-parent="#accordion">
                            <div class="card-body accordion-body">
                                <p>Yes, our customer support team is available 24/7 to assist you with any queries or concerns. You can contact us through our live chat feature on the website, email us at C4CBusiness@protonmail.com. We're here to provide you with the best possible assistance whenever you need it.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    [data-toggle="collapse"] i:before {
        content: " \f078";
    }

    [data-toggle="collapse"].collapsed i:before {
        content: " \f078";
    }

    #accordion .card-header {
        margin-bottom: 0px;
        background: #16423a !important;
        border-radius: 15px;
    }

    #accordion .accordion-title {
        position: relative;
        display: block;
        padding: 18px 0 18px 50px;
        background: #12423a;
        font-family: 'Orbitron';
        border-radius: 10px;
        overflow: hidden;
        text-decoration: none;
        color: #fff;
        font-size: 20px;
        font-weight: 400;
        width: 100%;
        text-align: left;
        transition: all 0.4s ease-in-out;
    }

    #accordion .accordion-title i {
        position: absolute;
        width: 40px;
        height: 100%;
        left: 0;
        top: 0;
        color: #fff;
        background: radial-gradient(rgb(22 66 58), #16423a);
        text-align: center;
        border-right: 1px solid transparent;
    }

    #accordion .accordion-title:hover {
        padding-left: 60px;
        background: #12423a;
        color: #fff;
    }

    #accordion .accordion-title:hover i {
        border-right: 1px solid #fff;
    }

    #accordion .accordion-body {
        padding: 40px 55px;
        background-color: #16423aa6;
        color: #fff;
        margin: 0px 15px;
        box-shadow: rgb(19 51 49 / 56%) 0px 50px 100px -20px, rgb(19 51 49) 0px 30px 60px -30px, rgb(19 51 49) 0px -2px 6px 0px inset;
        /* border: 2px solid #319791; */
        border-left: 2px solid #319791;
        border-right: 2px solid #319791;
        border-bottom: 2px solid #319791;
        /* border-radius: 10px; */
        border-bottom-right-radius: 10px;
        border-bottom-left-radius: 10px;
    }

    #accordion .accordion-body ul {
        list-style: none;
        margin-left: 0;
        padding-left: 0;
    }

    #accordion .accordion-body li {
        padding-left: 1.2rem;
        text-indent: -1.2rem;
    }

    #accordion .accordion-body li:before {
        content: "\f10a";
        padding-right: 5px;
        font-family: "Flaticon";
        font-size: 16px;
        font-style: normal;
        color: #213744;
    }

    div#collapse-239 {
        background-color: #041820;
    }

    .border-0 {
        border: 0 !important;
        background: #041820;
    }
</style>

@endsection