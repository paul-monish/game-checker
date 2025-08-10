<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionModel;
use Illuminate\Http\Request;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\InvalidRequestException;
use Stripe;
use PayPal\Rest\ApiContext;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Product;
use PayPal\Api\Plan;
use PayPal\Api\PricingScheme;
use PayPal\Api\BillingCycle;
use PayPal\Api\PaymentPreferences;
use PayPal\Api\Agreement;
use PayPal\Api\Payer;
use Carbon\Carbon;
use GuzzleHttp\Client;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Plans\PlansCreateRequest;
use PayPalCheckoutSdk\Subscriptions\SubscriptionsCreateRequest;

class SubscriptionController extends Controller
{
    public function view_subscription()
    {
        if (auth()->user()->userActiveSubscription != 'active') {
            return view('website.payments.subscription-page');
        } else {
            return redirect()->route('home');
        }
    }

//     public function buy_subscription(Request $request)
//     {
//         $request->validate([
//             "name" => "required|string",
//             "card_number" => "required|numeric|digits:16",
//             "cvc" => "required|numeric|digits_between:3,4",
// //            "save_card" => "required",
//             "exp_month" => "required|numeric|digits_between:1,2|between:1,12",
//             "exp_year" => "required|numeric|digits:2|gte:23",
//             // Add the custom validation rule for future expiry date
//             function ($attribute, $value, $fail) use ($request) {
//                 $expiryDate = Carbon::createFromDate($request->year, $request->month);
//                 if ($expiryDate->isPast()) {
//                     $fail('The card has expired. Please provide a valid expiry date.');
//                 }
//             },
//         ]);
//         $user = auth()->user();
//         // Set Stripe API key
//         Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

// //        try {
// //            $paymentMethod = \Stripe\PaymentMethod::create([
// //                'type' => 'card',
// //                'card' => [
// //                    'number' => $request->card_number,
// //                    'exp_month' => $request->exp_month,
// //                    'exp_year' => $request->exp_year,
// //                    'cvc' => $request->cvc,
// //                ],
// //            ]);
// //        } catch (ApiErrorException $e) {
// //            return back()->with('error', $e->getMessage());
// //        }

//         // Check if the user has an active subscription in our table
//         $subscriptionModel = SubscriptionModel::where('user_id', $user->id)->first();
//         if ($subscriptionModel) {
//             $stripeSubscription = Stripe\Subscription::retrieve($subscriptionModel->subscription_id);
//             if ($stripeSubscription->status === 'active') {
//                 return redirect()->route('home')->with('success', 'Already a member.');
//             }
//         }
//         try {

//             // Create a new customer
//             $customer = \Stripe\Customer::create([
//                 'name' => auth()->user()->username,
//                 'email' => auth()->user()->email,
//                 'phone' => auth()->user()->phone ?? '',
//                 'source' => 'tok_visa',
// //                'payment_method' => $paymentMethod->id,
// //                'invoice_settings' => [
// //                    'default_payment_method' => $paymentMethod->id,
// //                ],
//             ]);
//             // Create a subscription for the customer
//             $subscription = Stripe\Subscription::create([
//                 'customer' => $customer->id,
//                 'items' => [
//                     [
//                         // 'price' => 'price_1NVcLTDcUavgDqd58CLDparY',
//                         'price' => 'price_1Q8DQALba3AvvBFnJZCGkHqR',
//                     ],
//                 ],
//                 'collection_method' => 'charge_automatically',
// //                "collection_method" => "send_invoice",
// //                'days_until_due' => 1, // Number of days until the invoice is due for payment

//             ]);
//             // Store subscription details in the database or perform any other necessary actions
//             if ($subscription->status === 'active') {
//                 if (!$subscriptionModel) {
//                     $subscription_model = new SubscriptionModel();
//                 }else{
//                     $subscription_model = $subscriptionModel;
//                 }
//                 $subscription_model->user_id = $user->id;
//                 $subscription_model->subscription_id = $subscription['id'];

//                 /** columns can be removed -> */
//                 $subscription_model->amount = $subscription['items']['data'][0]['price']['unit_amount'] / 100;
//                 // dd($subscription_model->amount);
//                 $subscription_model->starts_at = date('Y-m-d H:i:s', $subscription['current_period_start']);
//                 $subscription_model->ends_at = date('Y-m-d H:i:s', $subscription['current_period_end']);
//                 /** columns can be removed <- */
// //                $subscription_model->payment_id = $paymentMethod->id;
//                 $subscription_model->customer_id = $customer->id;
//                 $subscription_model->response = $subscription;
//                 $subscription_model->status = 'active';
//                 $subscription_model->save();
//                 $user->membership_status = 1;
//                 $user->save();
//                 return redirect()->route('home')->with('success', 'Subscription successful!');
//             }
//         } catch (InvalidRequestException $e) {
//             return redirect()->route('home')->with('error', $e->getMessage());
//         }
//     }


    private function getAccessToken()
    {
        $client = new Client();
        $response = $client->post('https://api-m.paypal.com/v1/oauth2/token', [
        // $response = $client->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
            'auth' => [env('PAYPAL_CLIENT_ID'), env('PAYPAL_CLIENT_SECRET')],
            'form_params' => [
                'grant_type' => 'client_credentials',
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['access_token'];
    }
    
    public function buy_subscription(Request $request)
    {
        $request->validate([
            "name" => "required|string",
            "exp_month" => "required|numeric|digits_between:1,2|between:1,12",
            "exp_year" => "required|numeric|digits:2|gte:23",
            function ($attribute, $value, $fail) use ($request) {
                $expiryDate = Carbon::createFromDate($request->exp_year, $request->exp_month);
                if ($expiryDate->isPast()) {
                    $fail('The card has expired. Please provide a valid expiry date.');
                }
            },
        ]);
        $user = auth()->user();

        // Check if the user already has an active subscription
        $subscriptionModel = SubscriptionModel::where('user_id', $user->id)->first();
        if ($subscriptionModel) {
            return redirect()->route('home')->with('success', 'Already a member.');
        }

        try {
            $accessToken = $this->getAccessToken();
            $client = new Client();

            // Step 1: Create a product
             $productResponse = $client->post('https://api-m.paypal.com/v1/catalogs/products', [
            // $productResponse = $client->post('https://api-m.sandbox.paypal.com/v1/catalogs/products', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'name' => 'Premium Subscription Product',
                    'description' => 'Access to premium subscription service',
                    'type' => 'SERVICE',
                ],
            ]);
            $productData = json_decode($productResponse->getBody(), true);
            $productId = $productData['id'];

            // Step 2: Create a plan
            $planResponse = $client->post('https://api-m.paypal.com/v1/billing/plans', [
            // $planResponse = $client->post('https://api-m.sandbox.paypal.com/v1/billing/plans', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'product_id' => $productId,
                    'name' => 'Monthly Subscription Plan',
                    'billing_cycles' => [
                        [
                            'frequency' => [
                                'interval_unit' => 'MONTH',
                                'interval_count' => 1,
                            ],
                            'tenure_type' => 'REGULAR',
                            'sequence' => 1,
                            'total_cycles' => 0,
                            'pricing_scheme' => [
                                'fixed_price' => [
                                    'value' => '19.99',
                                    'currency_code' => 'USD',
                                ],
                            ],
                        ],
                    ],
                    'payment_preferences' => [
                        'auto_bill_outstanding' => true,
                        'setup_fee' => [
                            'value' => '0',
                            'currency_code' => 'USD',
                        ],
                        'setup_fee_failure_action' => 'CONTINUE',
                        'payment_failure_threshold' => 3,
                    ],
                ],
            ]);
            
            $planData = json_decode($planResponse->getBody(), true);
            $planId = $planData['id'];

            // Redirect user to subscription creation route with the plan ID
            return redirect()->route('paypal.subscription.create', ['plan_id' => $planId]);
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }
    
    public function createSubscription($planId)
    {
        $accessToken = $this->getAccessToken();
        $client = new Client();

        try {
            $subscriptionResponse = $client->post('https://api-m.paypal.com/v1/billing/subscriptions', [
            // $subscriptionResponse = $client->post('https://api-m.sandbox.paypal.com/v1/billing/subscriptions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'plan_id' => $planId,
                    'subscriber' => [
                        'name' => [
                            'given_name' => auth()->user()->name,
                        ],
                        'email_address' => auth()->user()->email,
                    ],
                    'application_context' => [
                        'brand_name' => 'Your Brand',
                        'return_url' => url('/subscription/success'),
                        'cancel_url' => url('/subscription/cancel'),
                    ],
                ],
            ]);
            $subscriptionData = json_decode($subscriptionResponse->getBody(), true);
            $approvalUrl = collect($subscriptionData['links'])->firstWhere('rel', 'approve')['href'];

            // Redirect user to PayPal for subscription approval
            return redirect($approvalUrl);
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }
    
    public function handlePayPalSubscriptionSuccess(Request $request)
    {
        $accessToken = $this->getAccessToken();
        $client = new Client();
    
        try {
            $subscriptionId = $request->query('subscription_id');
    
            // Retrieve the subscription details from PayPal
            $response = $client->get('https://api-m.paypal.com/v1/billing/subscriptions/' . $subscriptionId, [
                // $response = $client->get('https://api-m.sandbox.paypal.com/v1/billing/subscriptions/'. $subscriptionId, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
            ]);
    
            $subscriptionData = json_decode($response->getBody(), true);
    
            // Check if the subscription status is 'ACTIVE'
            if ($subscriptionData['status'] === 'ACTIVE') {
                $user = auth()->user();
                $subscriptionModel = SubscriptionModel::where('user_id', $user->id)->first();
    
                if (!$subscriptionModel) {
                    $subscriptionModel = new SubscriptionModel();
                }
    
                $subscriptionModel->user_id = $user->id;
                $subscriptionModel->subscription_id = $subscriptionData['id'];
    
                $subscriptionModel->amount = $subscriptionData['billing_info']['last_payment']['amount']['value'] ?? 0; // Adjust if needed
                $subscriptionModel->starts_at = date('Y-m-d H:i:s', strtotime($subscriptionData['start_time']));
                $subscriptionModel->ends_at = date('Y-m-d H:i:s', strtotime($subscriptionData['billing_info']['next_billing_time'])); // Adjust if needed
                
    
                $subscriptionModel->customer_id = $subscriptionData['subscriber']['payer_id'] ?? 'N/A';
                $subscriptionModel->response = json_encode($subscriptionData);
                $subscriptionModel->status = 'active';
                $subscriptionModel->save();
    
                $user->membership_status = 1;
                $user->save();
    
                return redirect()->route('home')->with('success', 'Subscription successful!');
            } else {
                return redirect()->route('home')->with('error', $e->getMessage());
            }
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }


}

