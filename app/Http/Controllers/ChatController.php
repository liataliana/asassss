<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'user', 403);

        $conversation = Conversation::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return view('chat.index', compact('conversation'));
    }

    public function messages(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'user', 403);

        $conversation = Conversation::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        // Tandai balasan admin yang sudah dilihat user.
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->latest('id')
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages->map(fn ($message) => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'is_mine' => $message->sender_id === $request->user()->id,
                'created_at' => $message->created_at->format('H:i'),
                'read_at' => $message->read_at,
            ]),
        ]);
    }

    public function send(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'user', 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $conversation = Conversation::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        $conversation->update([
            'last_message_at' => $message->created_at,
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'sender_id' => $message->sender_id,
                'sender_name' => $request->user()->name,
                'is_mine' => true,
                'created_at' => $message->created_at->format('H:i'),
                'read_at' => null,
            ],
        ], 201);
    }
}
