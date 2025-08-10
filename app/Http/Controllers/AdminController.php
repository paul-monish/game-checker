<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\MatchRoomModel;
use App\Models\SubscriptionModel;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Website;
use App\Models\WithdrawlRequest;
use Stripe\Subscription;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $subscriptions = SubscriptionModel::with('user')->latest()->get();
        $newUsers = User::where('role', '!=', '1')->latest()->get();
        $users = User::where('role', '!=', '1')->orderBy('created_at', 'desc')->get();
        $matchRooms = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('room_status', 1)->latest()->get();

        return view('admin.index', compact('subscriptions', 'newUsers', 'users', 'matchRooms'));
    }

    public function profile()
    {
        return view('admin.player-profile');
    }
    
    public function updateProfile(Request $request)
    {
        if ($request->password) {
            $request->validate([
                'username' => 'required',
                'email' => 'required',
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
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return redirect()->back()->with('success', 'Your details has been updated successfully.');
    }
    
    public function config()
    {
        $website = Website::first();

        return view('admin.website', compact('website'));
    }
    
    public function matchroom()
    {
        return view('admin.matchroom');
    }
    
    public function config_data(Request $req)
    {
        $con = Website::where('id', '1')->first();
        $con->location = $req->location;
        $con->email = $req->email;
        $con->phone = $req->phone;
        $con->twitter = $req->twitter;
        $con->linkedin = $req->linkedin;
        $con->instagram = $req->instagram;
        $con->save();

        return redirect()->back();
    }



    // saad's work

    public function faqIndex()
    {
        $faqs = Faq::latest()->get();
        return view('admin.faq.index', compact('faqs'));
    }

    public function faqCreate()
    {
        return view('admin.faq.create');
    }

    public function faqStoreUpdate(Request $request, Faq $faqId)
    {

        $msg = $faqId->id ? "Faq Update successfully!" : "Faq Add successfully!";

        $request->validate([
            'question' => 'required',
            'ans' => 'required',
        ]);

        $faqId->question = $request->question;
        $faqId->ans = $request->ans;
        $faqId->save();

        return redirect()
            ->route('admin.faq.list')
            ->with('msg', $msg);
    }

    public function faqEdit(Faq $faqId)
    {
        return view('admin.faq.edit', compact('faqId'));
    }

    public function faqDelete(Faq $faqId)
    {
        $faqId->delete();
        return redirect()
            ->route('admin.faq.list')
            ->with('msg', "Faq Delete successfully!");
    }

    public function inquriesIndex()
    {

        $inquries = Inquiry::latest()->get();
        return view('admin.inquries.index', compact('inquries'));
    }

    public function usersIndex()
    {

        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function subscriptionsIndex()
    {

        $subscriptions = SubscriptionModel::with('user')->latest()->get();
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function matchRoomIndex()
    {
        $matchRoom = MatchRoomModel::with('getMatchUser_One', 'getMatchUser_Two', 'getMatchWinner_User')->where('room_status', 1)->latest()->get();
        return view('admin.match_rooms.index', compact('matchRoom'));
    }
    
    public function getWithdrawalRequests()
    {
        $withdrawls = WithdrawlRequest::with('user')->latest()->get();
        return view('admin.withdrawlRequests.index', compact('withdrawls'));
    }
    
    public function getWithdrawalRequestUpdate(Request $request, $id)
    {
        $withdrawl = WithdrawlRequest::where('id', $id)->first();
        $withdrawl->status = $request->status;
        $withdrawl->save();
        return redirect()->back()->with('success', 'Withdrawal request updated Successfully!');
    }
    
    public function getWithdrawalRequestDelete(Request $request, $id)
    {
        $withdrawl = WithdrawlRequest::where('id', $id)->first();
        
        if ($withdrawl) {
            $withdrawl->delete();
            return redirect()->back()->with('success', 'Withdrawal request deleted successfully!');
        }
    
        return redirect()->back()->with('error', 'Withdrawal request not found.');
    }
}
