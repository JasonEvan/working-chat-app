<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use Illuminate\Http\Request;

class FriendRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $friendRequests = Friendship::with('requester')
            ->where('friend_id', $user->id)
            ->where('status', 'pending')
            ->get();

        return view('friend-request', [
            'friendRequests' => $friendRequests,
        ]);
    }

    public function accept(Friendship $friendship)
    {
        $friendship->update(['status' => 'accepted']);

        return back()->with('success', 'Friend request accepted.');
    }
    
    public function reject(Friendship $friendship)
    {
        $friendship->update(['status' => 'blocked']);
        
        return back()->with('success', 'Friend request rejected.');
    }
}
