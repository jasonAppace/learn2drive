<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Pusher\Pusher;

class PusherAuthController extends Controller
{
    protected $pusher;

    public function __construct()
    {

        $this->pusher = new Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'useTLS' => true
            ]
        );
    }

    public function pusherAuth(Request $request)
    {
        $socketId = $request->socket_id;
        $channelName = $request->channel_name;

        if (Auth::check()) {
            $user = Auth::user();

            if ($user instanceof \App\Models\User) {
                $authData = [
                    'user_id' => $user->id,
                    'user_info' => [
                        'name' => $user->name,
                        'type' => 'user',
                    ],
                ];

                $auth = $this->pusher->socket_auth($channelName, $socketId, json_encode($authData));

                return response($auth);
            }
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }


}