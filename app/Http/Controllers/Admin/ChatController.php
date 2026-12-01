<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        $conversations = Conversation::with([
                'user:id,name,email',
                'latestMessage',
            ])
            ->withCount([
                'messages as unread_count' => function ($query) {
                    $query->whereNull('read_at')
                        ->whereColumn('sender_id', 'conversations.user_id');
                },
            ])
            ->orderByDesc('last_message_at')
            ->get();

        return view('admin.chats.index', compact('conversations'));
    }

    public function conversations(): JsonResponse
{
    $conversations = Conversation::with([
            'user:id,name,email',
            'latestMessage',
        ])
        ->withCount([
            'messages as unread_count' => function ($query) {
                $query->whereNull('read_at')
                    ->whereColumn('sender_id', 'conversations.user_id');
            },
        ])
        ->orderByDesc('last_message_at')
        ->get();

    return response()->json([
        'conversations' => $conversations->map(fn ($conversation) => [
            'id' => $conversation->id,
            'user_name' => $conversation->user->name,
            'user_email' => $conversation->user->email,
            'last_message' => $conversation->latestMessage?->message,
            'last_message_at' => $conversation->last_message_at?->format('H:i'),
            'unread_count' => $conversation->unread_count,
        ]),
    ]);
}

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        // Tandai pesan dari user sebagai sudah dibaca admin.
        $conversation->messages()
            ->where('sender_id', $conversation->user_id)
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

    public function send(
        Request $request,
        Conversation $conversation
    ): JsonResponse {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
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
