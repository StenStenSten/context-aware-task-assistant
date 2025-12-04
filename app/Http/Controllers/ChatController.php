<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function send(Request $request)
    {
        $message = $request->input('message');

        // TODO: integrate ai model
        $reply = "AI says: " . strrev($message);

        return response()->json([
            'reply' => $reply
        ]);
    }
}

