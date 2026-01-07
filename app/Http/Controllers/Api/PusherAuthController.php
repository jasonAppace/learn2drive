<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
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
        $validator = Validator::make($request->all(), [
            'socket_id' => 'required|',
            'channel_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()->all()
            ], 422);
        }

        try {
            $socketId = $request->socket_id;
            $channelName = $request->channel_name;

            if (Auth::guard('instructorApi')->check()) {

                $user = Auth::guard('instructorApi')->user();

                $authData = [
                    'user_id' => $user->id,
                    'user_info' => [
                        'name' => $user->f_name. " ". $user->l_name,
                        
                    ],
                ];

                $auth = $this->pusher->socket_auth($channelName, $socketId, json_encode($authData));

                return response()->json([
                    'status' => true,
                    'message' => 'Authenticated Successfully.',
                    'data' => $auth,
                ], 200);
            }


            return response()->json([
                'status' => false,
                'message' => 'Unauthorized User.',
            ], 403);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()]
            ], 500);
        }
    }
}
