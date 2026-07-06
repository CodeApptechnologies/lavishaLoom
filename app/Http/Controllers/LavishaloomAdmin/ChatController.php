<?php

namespace App\Http\Controllers\LavishaloomAdmin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $sessions = ChatSession::with('customer')
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('sender', 'customer')
                      ->where('is_read_by_admin', false);
            }])
            ->orderByDesc('last_message_at')
            ->get();

        return view('lavishaloom_admin.chats.index', compact('sessions'));
    }

    public function show(ChatSession $chat)
    {
        $chat->load(['customer', 'messages']);

        $chat->messages()
            ->where('sender', 'customer')
            ->where('is_read_by_admin', false)
            ->update(['is_read_by_admin' => true]);

        return view('lavishaloom_admin.chats.show', compact('chat'));
    }

    public function fetchMessages(ChatSession $chat, Request $request)
    {
        $messages = $chat->messages();

        if ($request->filled('last_id')) {
            $messages->where('id', '>', $request->query('last_id'));
        }

        return response()->json([
            'success' => true,
            'messages' => $messages->get(),
        ]);
    }

    public function sendMessage(Request $request, ChatSession $chat)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        if ($chat->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'Cannot send message to a closed chat.'], 422);
        }

        $message = ChatMessage::create([
            'chat_session_id' => $chat->id,
            'sender' => 'admin',
            'message' => $request->message,
            'is_read_by_admin' => true,
            'is_read_by_customer' => false,
        ]);

        $chat->update(['last_message_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('lavishaloom_admin.chats.show', $chat);
    }

    public function end(ChatSession $chat)
    {
        if ($chat->status !== 'closed') {
            $chat->update(['status' => 'closed']);
        }

        return redirect()->route('lavishaloom_admin.chats.show', $chat)
            ->with('success', 'Chat ended successfully.');
    }

    public function notifications()
    {
        $unreadCount = ChatMessage::where('sender', 'customer')
            ->where('is_read_by_admin', false)
            ->count();

        return response()->json([
            'success' => true,
            'unreadCount' => $unreadCount,
        ]);
    }
}
