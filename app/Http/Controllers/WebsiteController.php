<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchRoomModel;
use App\Models\Website;

class WebsiteController extends Controller
{
    public function home()
    {
        $latest_games = $this->game_list(true);
        return view('website.index', compact('latest_games'));
    }

    public function about()
    {
        return view('website.about-us');
    }

    public function on_going_games()
    {
        $on_going_games = $this->game_list(true,true);
        $latest_games = $this->game_list(true);
        
        // dd($on_going_games);
        return view('website.on-going-games',compact('on_going_games','latest_games'));
    }

    public function blog()
    {
        return view('website.blog');
    }

    public function contact()
    {
        $websiteContacts = Website::where('id', '1')->first();
        return view('website.contact-us', compact('websiteContacts'));
    }

    public function howToPlay()
    {
        return view('website.how-to-play');
    }

    public function playGame()
    {
        $rooms = $this->game_list();
        return view('website.play-game', compact('rooms'));
    }


}
