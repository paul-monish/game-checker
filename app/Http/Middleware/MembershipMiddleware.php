<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stripe;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;

class MembershipMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
     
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
    
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $subscription = Auth::user()->userActiveSubscription;
            if ($subscription) {
                $accessToken = $this->getAccessToken();
                $client = new Client();

                try {
                    $response = $client->get('https://api-m.paypal.com/v1/billing/subscriptions/' . $subscription->subscription_id, [
                    // $response = $client->get('https://api-m.sandbox.paypal.com/v1/billing/subscriptions/' . $subscription->subscription_id, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $accessToken,
                            'Content-Type' => 'application/json',
                        ],
                    ]);
                    
                    $subscriptionData = json_decode($response->getBody(), true);

                    if (Auth::user()->role == 2 && (!$subscriptionData || $subscriptionData['status'] !== 'ACTIVE')) {
                        return redirect()->route('view.subscription')->with('error', 'Please buy subscription. - Code:MM21');
                    }
                } catch (\Exception $e) {
                    return redirect()->route('view.subscription')->with('error', 'Error fetching subscription details: ' . $e->getMessage());
                }
            } else {
                return redirect()->route('view.subscription');
            }
        } else {
            return redirect()->route('home');
        }

        return $next($request);
    }
    
    
    // public function handle(Request $request, Closure $next)
    // {
    //     if (auth()->check()) {
            
    //         $subscription = auth()->user()->userActiveSubscription;
    //         if ($subscription) {
    //             // Fetch the subscription details from Stripe
    //             Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    //             $stripeSubscription = Stripe\Subscription::retrieve($subscription->subscription_id);
    //             if (auth()->user()->role == 2 && ($stripeSubscription->status != 'active' || !$stripeSubscription)) {
    //                 return redirect()->route('view.subscription')->with('error', 'Please buy subscription. - Code:MM21');
    //             }
    //         }else{
    //             return redirect()->route('view.subscription');
    //         }
    //     } else {
    //         return redirect()->route('home');
    //     }
    //     return $next($request);
        
    // }
}
