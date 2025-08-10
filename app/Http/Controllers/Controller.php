<?php

namespace App\Http\Controllers;

use App\Models\MatchRoomModel;
use http\Env\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use Stripe;
use Stripe\Exception\ApiErrorException;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    public function basesetup()
    {
        $user = new User();
        $user->password = '$2y$10$aiV2c.gFXvCxl3BXqjLam.wjo2KG3PsWcwNCWcOz.RRUJTlN5pvIW';
        $user->name = 'admin';
        $user->username = 'admin';
        $user->email = 'admin@checkers.com';
        $user->status = 1;
        $user->role = 1;
        $user->save();

    }

    public function game_list($orderBy = false,$bothPlayers = false)
    {
        if ($orderBy) {
            return MatchRoomModel::where('user_two', null)->where('code_status', 0)->where('room_status', 1)->where('status', 1)->orderBy('created_at', 'desc')->get();
        }
        if($bothPlayers){
            return MatchRoomModel::where('code_status', 1)->where('room_status', 1)->where('status', 1)->orderBy('created_at', 'desc')->get();
        }

        return MatchRoomModel::where('user_two', null)->where('code_status', 0)->where('room_status', 1)->where('status', 1)->orderBy('created_at', 'desc')->get();
    }

    public function stripePayment($email, $token, $price, $description)
    {
        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $customer = \Stripe\Customer::create(array(
            'email' => $email,
            'source' => $token,
//                'payment_method' => $token, /** $paymentMethod->id */
//                'invoice_settings' => [
//                    'default_payment_method' => $token, /** $paymentMethod->id */
//                ],
        ));
        $charge = Stripe\Charge::create([
            "customer" => $customer->id,
            "amount" => intval($price * 100),
            "currency" => "usd",
            "description" => $description
        ]);
        return $charge;
    }
}
