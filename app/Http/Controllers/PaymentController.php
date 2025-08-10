<?php

namespace App\Http\Controllers;

use App\Models\CustomerStripeDeposit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Stripe;
use Stripe\Checkout\Session;
use Stripe\Customer;
use App\Models\WithdrawlRequest;
use App\Models\SubscriptionModel;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Exception;

class PaymentController extends Controller
{
    // Subscription Page with disclaimer
    public function subscriptionPage()
    {
        $disclaimer = "I understand that this is a recurring monthly charge, which will continue until manually canceled in my PayPal or Stripe account.";
        return view('website.subscription', compact('disclaimer'));
    }

    // Create Stripe Subscription
    public function createStripeCheckoutSession(Request $request)
    {
        $user = Auth::user();
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $customer = Customer::create([
            'email' => $user->email,
        ]);

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Monthly Subscription',
                    ],
                    'unit_amount' => 2499, // $24.99 in cents
                    'recurring' => [
                        'interval' => 'month',
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('subscription.cancel'),
        ]);

        return redirect($checkout_session->url);
    }

    public function subscriptionSuccess(Request $request)
    {
        $session_id = $request->get('session_id');
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $session = Session::retrieve($session_id);

        $subscription = new SubscriptionModel();
        $subscription->user_id = Auth::id();
        $subscription->stripe_session_id = $session->id;
        $subscription->is_active = 1;
        $subscription->save();

        return redirect()->route('home')->with('success', 'Subscription activated successfully.');
    }

    public function subscriptionCancel()
    {
        return redirect()->route('home')->with('error', 'Subscription canceled.');
    }

    // Existing PayPal Deposit System (kept as you have)
    public function payment_authorization()
    {
        return view('website.payments.payment-authorization');
    }

    public function payment_deposit(Request $request)
    {
        $request->validate([
            "name" => "required|string",
            "exp_month" => "required|numeric|digits_between:1,2|between:1,12",
            "exp_year" => "required|numeric|digits:2|gte:23",
            'amount' => 'required|numeric|min:1|max:999999',
        ]);

        $user = auth()->user();
        $amount = $request->amount;
        $description = 'Payment Deposit';

        try {
            $accessToken = $this->getAccessToken();
            $client = new Client();

            $orderResponse = $client->post('https://api-m.paypal.com/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'amount' => [
                                'currency_code' => 'USD',
                                'value' => number_format($amount, 2, '.', ''),
                            ],
                            'description' => $description,
                        ],
                    ],
                    'application_context' => [
                        'brand_name' => 'Checkers4Money',
                        'return_url' => route('paypal.deposit.success'),
                        'cancel_url' => route('paypal.deposit.cancel'),
                    ],
                ],
            ]);

            $orderData = json_decode($orderResponse->getBody(), true);
            $approvalUrl = collect($orderData['links'])->firstWhere('rel', 'approve')['href'];

            return redirect($approvalUrl);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function handlePayPalDepositSuccess(Request $request)
    {
        $accessToken = $this->getAccessToken();
        $client = new Client();

        try {
            $orderId = $request->query('token');

            $captureResponse = $client->post('https://api-m.paypal.com/v2/checkout/orders/' . $orderId . '/capture', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
            ]);

            $captureData = json_decode($captureResponse->getBody(), true);
            if ($captureData['status'] === 'COMPLETED') {
                $user = auth()->user();
                $amount = $captureData['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
                $transactionId = $captureData['purchase_units'][0]['payments']['captures'][0]['id'];

                $deposit = new CustomerStripeDeposit();
                $deposit->user_id = $user->id;
                $deposit->amount = $amount;
                $deposit->currency = 'USD';
                $deposit->customer_id = $user->id;
                $deposit->charge_id = $transactionId;
                $deposit->payment_intent_id = $transactionId;
                $deposit->receipt_url = '';
                $deposit->description = 'Payment Deposit';
                $deposit->save();

                $user->balance += $amount;
                $user->save();

                return redirect()->route('play.Game')->with('success', 'Deposit successful!');
            } else {
                return redirect()->route('home')->with('error', 'Payment not completed.');
            }
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function getAccessToken()
    {
        $client = new Client();
        $response = $client->post('https://api-m.paypal.com/v1/oauth2/token', [
            'auth' => [env('PAYPAL_CLIENT_ID'), env('PAYPAL_CLIENT_SECRET')],
            'form_params' => [
                'grant_type' => 'client_credentials',
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['access_token'];
    }

    // Withdrawals Logic (preserved exactly as you had)
    public function withdrawalRequest()
    {
        $user = auth()->user();
        $withdrawls = WithdrawlRequest::where('user_id', $user->id)->get();
        return view('userDashboard.withdrawalRequest', compact('user', 'withdrawls'));
    }

    public function withdrawalRequestPost(Request $request)
    {
        try {
            $request->validate([
                'paypal_email' => 'required|email',
                'amount' => 'required|numeric|min:1'
            ]);

            $user = auth()->user();

            if ($user->balance < $request->amount) {
                return back()->with('error', 'Insufficient balance for this withdrawal.');
            }

            WithdrawlRequest::create([
                'user_id' => $user->id,
                'paypal_email' => $request->paypal_email,
                'amount' => $request->amount,
                'status' => 'pending',
            ]);

            $user->balance -= $request->amount;
            $user->save();

            return back()->with('success', 'Your withdrawal request has been submitted.');
        } catch (Exception $ex) {
            return back()->with('error', 'Error: ' . $ex->getMessage());
        }
    }
}
