@extends('website.layouts.main')

@section('content')
    @push('css')
        <style>
            #pay-now-btn {
                font-family: orbitron;
                text-decoration: none;
                color: #000;
                font-weight: 900;
                font-size: 20px;
                line-height: 55px;
                background: none;
                border: none;
                padding: 0px;
            }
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
        </style>
    @endpush

    <section class="payment-page-main-section" id="app">
        <div class="container">
            <div class="row">
                <div class="col-md-12" style="color: white; text-align: center; margin-bottom: 90px;">
                    <h1>Payment</h1>
                </div>
            </div>
            <div class="row only-row" style="background-color: #0a1a23;">
                <div class="col-md-8">
                    <div class="payment-form-div">
                        <form action="{{route('payment.deposit')}}" method="POST" id="subscription-form">
                            @csrf

                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="nameOnCard">NAME ON CARD</label>
                                    <p>Enter the name on the card</p>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control mb-3" id="nameOnCard" v-model="nameOnCard" name="name" placeholder="Jonathan Michael">
                                    @error('name')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="cardNumber">CARD NUMBER</label>
                                    <p>Enter the card number</p>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control mb-3" id="cardNumber" v-model="cardNumber" name="card_number" placeholder="4242424242424242">
                                    @error('card_number')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="cvc">CVC</label>
                                    <p>Enter the CVC</p>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control mb-3" id="cvc" v-model="cvc" name="cvc" placeholder="327">
                                    @error('cvc')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="expiryMonth">EXPIRY MONTH</label>
                                    <p>Enter the expiry month</p>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control mb-3" id="expiryMonth" v-model="expiryMonth" name="exp_month" placeholder="12">
                                    @error('exp_month')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="expiryYear">EXPIRY YEAR</label>
                                    <p>Enter the expiry year</p>
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control mb-3" id="expiryYear" v-model="expiryYear" name="exp_year" placeholder="23">
                                    @error('exp_year')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-6">
                                    <label for="amount">AMOUNT</label>
                                    <p>Enter your amount</p>
                                </div>
                                <div class="col-sm-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="text" class="form-control" id="amount" v-model="amount" name="amount" placeholder="5" maxlength="6">
                                    </div>
                                    @error('amount')
                                    <div class="alert alert-danger">
                                        {{$message}}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <input type="checkbox" name="save_card" id="saveCardCheckbox" checked>&nbsp;
                            <label for="saveCardCheckbox">Save card for future use</label>

                            <!--<div class="continue-btn text-center mx-auto">-->
                            <!--    <button type="submit"-->
                            <!--            class="btn btn-primary" id="pay-now-btn">PAY NOW</button>-->
                            <!--</div>-->
                            <div class="continue-btn text-center mx-auto">
                                <button type="button" class="btn btn-primary" id="pay-now-btn">PAY NOW</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="company-right">
                        <div class="card-info">
                            <div class="card-info-img">
                                <div>
                                    <img src="{{ asset('public/website/images/sim-chip-img.png') }}" class="img-fluid" alt="">
                                </div>
                                <div>
                                    <img src="{{ asset('public/website/images/wifi-img.png') }}" class="img-fluid" alt="">
                                </div>
                            </div>
                            <div class="user-name">
                                <h6>@{{ nameOnCard }}</h6>
                                <h5><span></span> <span class="span1"></span> <span class="span2"></span> @{{ last4Digits }}</h5>
                            </div>
                            <div class="user-name-bottom">
                                <h5>@{{ expiryMonth }}/@{{ expiryYear }}</h5>
                                <div class="text-center">
                                    <img src="{{ asset('public/website/images/payment-dot.png') }}" class="img-fluid" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="pay-bottom-line">
                            <h6>You have to Pay</h6>
                            <h1>@{{ amount }} <span> USD</span></h1>
                            <h5>is to cover gameplay costs</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="newDisclaimerModal" tabindex="-1" role="dialog" aria-labelledby="disclaimerModalLabel" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="disclaimerModalLabel">Disclaimer</h5>
                </div>
                <div class="modal-body">
                    <p style="color:white;">This website is intended for entertainment purposes only. By using this website, 
                    you acknowledge that gambling involves risk and may not be suitable for everyone. 
                    Please gamble responsibly and only wager what you can afford to lose. Checkers4Money does not guarantee any winnings, and all outcomes are based on chance.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"><a href="{{ route('home') }}">Close</a></button>
                    <button type="button" class="btn btn-primary" id="continueButton" style="background-color:#fed501;">
                        <span style="color:black;">Continue</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        const app = Vue.createApp({
            data() {
                return {
                    nameOnCard: '',
                    cardNumber: '',
                    cvc: '',
                    expiryMonth: '',
                    expiryYear: '',
                    amount: '',
                };
            },
            computed: {
                last4Digits() {
                    const cardNumber = `${this.cardNumber}`;
                    if (cardNumber.length >= 4) {
                        return cardNumber.slice(-4);
                    }
                    return '';
                },
            },
            methods: {
            },
        });

        app.mount('#app');
        
        document.addEventListener('DOMContentLoaded', function () {
            // Get references to elements
            const payNowButton = document.getElementById('pay-now-btn');
            const disclaimerModal = new bootstrap.Modal(document.getElementById('newDisclaimerModal'));
            const continueButton = document.getElementById('continueButton');
            const paymentForm = document.getElementById('subscription-form');
        
            // Prevent form submission and open modal on "PAY NOW" button click
            payNowButton.addEventListener('click', function (event) {
                event.preventDefault(); // Prevent default form submission
                disclaimerModal.show(); // Show the modal
            });
        
            // Submit the form on "Continue" button click in the modal
            continueButton.addEventListener('click', function () {
                paymentForm.submit(); // Submit the form programmatically
            });
        });


    </script>
@endpush
