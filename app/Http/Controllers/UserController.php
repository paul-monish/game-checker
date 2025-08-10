<?php

namespace App\Http\Controllers;

use App\Models\MatchRoomModel;
use App\Models\SubscriptionModel;
use App\Models\User;
use Illuminate\Http\Request;
use Auth;

class UserController extends Controller
{
    //
    public function userDashboard()
    {
        $user = Auth::user();

        // Get all the matches where the current user is the winner
        $wins = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
        ->where('winner_id', $user->id)
        ->count(); // Get the count of wins directly

        // Get all the matches where the current user is either player one or player two, but not the winner
        $lost = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
            ->where(function($query) use ($user) {
              $query->where('user_one', $user->id)
              ->orWhere('user_two', $user->id);
            })
            ->where('winner_id', '<>', $user->id) // Ensure the user is not the winner
            ->count(); // Get the count of losses directly

        // Total number of games played (wins + losses)
        $totalGamesPlayed = $wins + $lost;
        
        $allPlayedGames = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')
            ->where(function($query) use ($user) {
               $query->where('user_one', $user->id)
              ->orWhere('user_two', $user->id);
            })->get();
            
        // Calculate the win and lost ratios (protect from division by zero)
        $winRatio = $allPlayedGames->count() > 0 ? ($wins / $allPlayedGames->count()) * 100 : 0;
        $lostRatio = $allPlayedGames->count() > 0 ? ($lost / $allPlayedGames->count()) * 100 : 0;

        return view('userDashboard.index', compact('user', 'wins', 'lost', 'winRatio', 'lostRatio', 'allPlayedGames'));
    }
    public function user_active_games()
    {
        $matchRoom = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('room_status', 1)->latest()->get();
        return view('userDashboard.activeGames.index', compact('matchRoom'));
    }
    public function user_account_balance()
    {
        $SubscriptionModel = SubscriptionModel::where('user_id', auth()->user()->id)->get();
        $user = Auth::user();
        return view('userDashboard.balance.index', compact('SubscriptionModel', 'user'));
    }

    public function user_personal_winning()
    {
        $winningGames = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('winner_id', auth()->user()->id)->get();
        return view('userDashboard.winningGame.index', compact('winningGames'));
    }

    public function cancleSubscribtionList()
    {
        $subscriptionCancle = SubscriptionModel::where(['user_id' => auth()->user()->id, 'status' => 'active'])->first();
        $user = User::where('id', auth()->user()->id)->first();
        // dd($subscriptionCancle->toArray());

        return view('userDashboard.cancleSubcribtion.index', compact('subscriptionCancle', 'user'));
    }

    public function cancleSubscribtion()
    {
        $subscriptionCancle = SubscriptionModel::where(['user_id' => auth()->user()->id, 'status' => 'active'])->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        
      
        // dd($subscriptionCancle);
        $test = $stripe->subscriptions->cancel($subscriptionCancle->subscription_id, []);
        // status
        if ($test->status == 'canceled') {
            $subscriptionCancle->delete();
            User::where('id', auth()->user()->id)->update([
                'membership_status' => 0,
            ]);
        }
        return redirect()->back()->with('success', 'Subscription canceled successfully.');
    }

    public function user_details_edit()
    {
        $user = User::where('id', auth()->user()->id)->first();
        return view('userDashboard.userDetails.index', compact('user'));
    }

    public function user_details_update(Request $request)
    {
        if ($request->password) {
            $request->validate([
                'username' => 'required',
                'email' => 'required',
                // 'phone' => 'required',
                'password' => 'required',
                'c_password' => 'required|same:password',
            ], [
                'c_password.required' => 'The confirm password field is required.',
                'c_password.same' => 'The confirm password and password must match.',
            ]);
        } else {
            $request->validate([
                'username' => 'required',
                'email' => 'required',
                // 'phone' => 'required',
            ]);
        }

        $user = User::where('id', auth()->user()->id)->first();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->bio = $request->bio;

        $user->membership_status = $request->member_ship;

        if ($request->hasFile('image')) {
            $file = $request->image;
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('user-images'), $imageName);
            $user->image = $imageName;
        }

        if ($request->password) {
            $user->password = $request->password;
        }

        $user->save();
        return redirect()->back()->with('success', 'Your details has been updated successfully.');
    }
}
