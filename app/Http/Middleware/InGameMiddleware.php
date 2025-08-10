<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MatchRoomModel;

class InGameMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        $matchRoomModel = MatchRoomModel::where(function ($query) use ($user) {
            $query->where('user_one', $user->id)
                  ->orWhere('user_two', $user->id);
        })
        ->where('room_status', 1)
        ->first();

        if ($matchRoomModel) {
            return redirect()->route('game.Page',$matchRoomModel->id)->with('error', 'You are currently in a game.');
        }

        return $next($request);
    }
}
