<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use App\Http\Requests\ChatbotMessageRequest;
use Illuminate\Http\Request;
use App\Models\SupportTicket;

class ChatbotController extends Controller
{
    public function __invoke(ChatbotMessageRequest $request, ChatbotService $bot)
    {
        $data = $request->validated();
        return response()->json($bot->replyWithEngine($request->user(), $data['message']));
    }

    public function supportTicket(Request $request)
    {
        $data = $request->validate(['subject' => ['required', 'string', 'max:160'], 'message' => ['required', 'string', 'max:3000']]);
        $ticket = SupportTicket::create(['user_id' => $request->user()->id, 'subject' => $data['subject'], 'message' => $data['message']]);
        return response()->json(['created' => true, 'reference' => 'SUP-'.$ticket->id], 201);
    }
}
