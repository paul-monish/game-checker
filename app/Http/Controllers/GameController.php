<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchRoomModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Helpers\GameLogicHelper;

class GameController extends Controller
{
    private $logic;

    public function __construct()
    {
        $this->logic = new GameLogicHelper();
    }

    public function gamePage($gameId)
    {
        $game = MatchRoomModel::with('getMatchUserOne', 'getMatchUserTwo')->where('id', $gameId)->where('status', 1)->first();

        if ($game) {
            if ($game->room_status == 1) {
                return view('website.game-page', compact('game'));
            } else {
                if ($game->winner_id) {
                    if ($game->winner_id == auth()->user()->id) {
                        return back()->with('success', 'Congrats! You won this game.');
                    } else {
                        return back()->with('error', 'Oops! You lose this match.');
                    }
                } else {
                    return view('website.game-page', compact('game'));
                }
            }
        } else {
            return back()->with('error', 'Match not found.!');
        }
    }

    public function newGame(Request $request)
    {
        $request->validate([
            'betting_amount' => 'required|in:5,10,15,20,25'
        ]);

        $user = auth()->user();

        $roomCode = Str::random(8);

        if ($user->balance >= $request->betting_amount) {
            $matchRoomModel = new MatchRoomModel();
            $matchRoomModel->user_one = $user->id;
            $matchRoomModel->bet_amount = $request->betting_amount;
            $matchRoomModel->room_code = $roomCode;
            $matchRoomModel->code_status = 0;
            $matchRoomModel->room_status = 1;
            $matchRoomModel->save();

            if ($matchRoomModel->save()) {
                $user->decrement('balance', $request->betting_amount);
                return redirect()->route('game.Page', $matchRoomModel->id);
            } else {
                return back()->with('error', 'Something went wrong.');
            }
        } else {
            return redirect()->route('payment.authorization')->with('error', 'Insufficient balance.');
        }
    }

    public function enterGame(Request $request)
    {
        $request->validate([
            'room_code' => 'required|min:8'
        ]);

        $user = auth()->user();
        $matchRoomModel = MatchRoomModel::where('room_code', $request->room_code)->where('room_status', 1)->where('status', 1)->first();

        if ($matchRoomModel) {
            if (!$matchRoomModel->user_two) {
                $betAmount = $matchRoomModel->bet_amount;

                if ($user->balance >= $betAmount) {
                    $user->decrement('balance', $betAmount);
                    $matchRoomModel->user_two = $user->id;
                    $matchRoomModel->code_status = 1;
                    $matchRoomModel->save();

                    return redirect()->route('game.Page', $matchRoomModel->id);
                } else {
                    return redirect()->route('payment.authorization')->with('error', 'Insufficient balance.');
                }
            } elseif ($matchRoomModel->user_two == $user->id) {
                return redirect()->route('game.Page', $matchRoomModel->id);
            } else {
                return back()->with('error', 'The match is already full.');
            }
        } else {
            return back()->with('error', 'Match not found.');
        }
    }

    public function leaveGame($roomId)
    {
        $user = auth()->user();
        $room = MatchRoomModel::where('id', $roomId)->where('room_status', 1)->first();

        if (!$room) {
            return back()->with('error', 'Match not found.');
        }

        if ($room->user_one == $user->id && $room->user_two == null) {
            $user->increment('balance', $room->bet_amount);
            $room->delete();
            return redirect()->route('play.Game')->with('success', 'Game exited successfully.');
        }

        if ($room->user_one == $user->id || $room->user_two == $user->id) {
            $opponent = ($room->user_one == $user->id) ? $room->user_two : $room->user_one;

            if ($opponent) {
                $winner = ($room->user_one == $user->id) ? $room->getMatchUserTwo : $room->getMatchUserOne;

                if ($winner) {
                    $winner->increment('balance', $room->bet_amount * 2);
                    $user->decrement('balance', $room->bet_amount);
                }
            }

            $room->room_status = 0;
            $room->winner_id = $opponent;
            $room->save();

            return redirect()->route('play.Game')->with('success', 'Game exited and opponent declared winner.');
        }

        return back()->with('error', 'Unable to leave game.');
    }

    public function GameCompleted($gameId)
    {
        $game = MatchRoomModel::find($gameId);

        if (!$game) {
            return back()->with('error', 'Game not found.');
        }

        if ($game->room_status === 0) {
            return back()->with('error', 'Game already completed.');
        }

        $winner_id = $this->determineWinner($game);
        $game->winner_id = $winner_id;
        $game->room_status = 0;
        $game->save();

        if ($winner_id == $game->user_one) {
            $game->getMatchUserOne->increment('balance', $game->bet_amount * 2);
        } else {
            $game->getMatchUserTwo->increment('balance', $game->bet_amount * 2);
        }

        return back()->with('success', 'Game completed successfully.');
    }

    private function determineWinner($game)
    {
        // Replace this logic with your real game result calculation
        return $game->user_one;
    }
}
