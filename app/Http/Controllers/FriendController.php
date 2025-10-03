<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $myFriends = Friendship::with('friend')
            ->where('user_id', $user->id)
            ->get();

        $friendsOf = Friendship::with('requester')
            ->where('friend_id', $user->id)
            ->get();

        $allFriendship = $myFriends->merge($friendsOf);

        return view('friend', [
            'friends' => $allFriendship,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $friend = User::where('email', $request->input('email'))->first();
        $user = $request->user();

        // Prevent adding oneself as a friend
        if ($friend->id === $user->id) {
            return back()->withErrors(['email' => 'You cannot add yourself as a friend.']);
        }

        // Check if the friendship already exists
        $existingFriendship = Friendship::where(function ($query) use ($user, $friend) {
            $query->where('user_id', $user->id)
                  ->where('friend_id', $friend->id);
        })->orWhere(function ($query) use ($user, $friend) {
            $query->where('user_id', $friend->id)
                  ->where('friend_id', $user->id);
        })->first();

        if ($existingFriendship) {
            return back()->withErrors(['email' => 'You are already friends with this user.']);
        }
        
        Friendship::create([
            'user_id' => $request->user()->id,
            'friend_id' => $friend->id,
        ]);

        return back()->with('success', 'Friend request sent!');
    }
}
