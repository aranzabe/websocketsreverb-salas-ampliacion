<?php

namespace App\Http\Controllers;

use App\Events\AldeanoMessageSent;
use App\Events\GameMessageSent;
use App\Events\NarradorMessageSent;
use App\Events\LoboMessageSent;
use App\Events\PrivateMessageSent;
use Illuminate\Http\Request;

class ChatController extends Controller
{


    // public function sendPrivate(Request $request)
    // {
    //     $msg  = $request->input('message');
    //     $to   = $request->input('to');
    //     $from = $request->input('from') ?? 'anon';

    //     event(new PrivateMessageSent([
    //         'text' => $msg,
    //         'to' => $to,
    //         'from' => $from,
    //     ]));

    //     return response()->json(['status'=>'ok']);
    // }

    public function sendPrivate(Request $request)
    {
        $msg  = $request->input('message');
        $gameId = $request->input('game_id');
        $from = $request->input('from') ?? 'anon';

        event(new GameMessageSent($msg, $gameId, $from));

        return response()->json(['status'=>'ok']);
    }

    public function sendMessage(Request $request)
    {
        $message = $request->message;
        $gameId = $request->game_id;
        $from = $request->from;

        if ($from === 'Lobo') {
            event(new LoboMessageSent($message, $gameId, $from));
        } elseif ($from === 'Narrador') {
            event(new NarradorMessageSent($message, $gameId, $from));
            event(new GameMessageSent($message, $gameId, $from));
        } else { // Aldeano
            event(new GameMessageSent($message, $gameId, $from));
        }

        return response()->json(['status' => 'ok']);
    }



    public function aldeanoPrivate(Request $request)
    {
        $msg  = $request->input('message');
        $gameId = $request->input('game_id');
        $from = $request->input('from') ?? 'anon';

        event(new AldeanoMessageSent($msg, $gameId, $from));

        return response()->json(['status'=>'ok']);
    }


    public function loboPrivate(Request $request)
    {
        $msg  = $request->input('message');
        $gameId = $request->input('game_id');
        $from = $request->input('from') ?? 'anon';

        event(new LoboMessageSent($msg, $gameId, $from));

        return response()->json(['status'=>'ok']);
    }

    public function narradorPrivate(Request $request)
    {
        $msg  = $request->input('message');
        $gameId = $request->input('game_id');
        $from = $request->input('from') ?? 'anon';

        event(new NarradorMessageSent($msg, $gameId, $from));

        return response()->json(['status'=>'ok']);
    }

}
