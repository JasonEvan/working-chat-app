<?php

namespace App\Http\Controllers;

use App\Events\SendPrivateMessage;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request, ?User $user = null)
    {
        $allFriends = $request->user()->friends();

        if (!$user) {
            return view('chat', [
                'friends' => $allFriends,
            ]);
        }

        if ($user->id === $request->user()->id) {
            abort(404);
        }

        $messagesQuery = Message::where(function ($query) use ($request, $user) {
                $query->where('sender_id', $request->user()->id)
                    ->where('receiver_id', $user->id);
            })
            ->orWhere(function ($query) use ($request, $user) {
                $query->where('sender_id', $user->id)
                    ->where('receiver_id', $request->user()->id);
            });

        $messagesQuery->where('receiver_id', $request->user()->id)
                      ->update(['status' => 'read']);

        $messages = $messagesQuery->get();

        return view('chat', [
            'user' => $user,
            'friends' => $allFriends,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            abort(404);
        }

        Message::create($request->all());

        broadcast(new SendPrivateMessage($request->input('sender_id'), $request->input('receiver_id'), $request->input('content'), $request->input('created_at')));

        return response()->json(['status' => 'Message Sent!'], 201);
    }
}
