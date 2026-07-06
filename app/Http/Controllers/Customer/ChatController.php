<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    protected function getOpenSession($customer)
    {
        $session = ChatSession::where('customer_id', $customer->id)
            ->where('status', 'open')
            ->latest('id')
            ->first();

        if (!$session) {
            $session = ChatSession::create([
                'customer_id' => $customer->id,
                'status' => 'open',
                'last_message_at' => now(),
            ]);
        }

        return $session;
    }

    public function getSession()
    {
        $customer = Auth::guard('customer')->user();

        $session = $this->getOpenSession($customer);
        $messages = $session->messages()->get();

        return response()->json([
            'success' => true,
            'session' => $session,
            'messages' => $messages,
        ]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $customer = Auth::guard('customer')->user();

        $session = $this->getOpenSession($customer);

        $message = ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'customer',
            'message' => $request->message,
            'is_read_by_admin' => false,
            'is_read_by_customer' => true,
        ]);

        $session->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function fetchMessages(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $session = ChatSession::where('customer_id', $customer->id)
            ->where('status', 'open')
            ->latest('id')
            ->first();

        if (!$session) {
            return response()->json(['success' => true, 'messages' => []]);
        }

        $messages = $session->messages();

        if ($request->filled('last_id')) {
            $messages->where('id', '>', $request->query('last_id'));
        }

        return response()->json([
            'success' => true,
            'messages' => $messages->get(),
        ]);
    }

    public function endSession(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $session = ChatSession::where('customer_id', $customer->id)
            ->where('status', 'open')
            ->latest('id')
            ->first();

        if ($session) {
            $session->update(['status' => 'closed']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chat ended successfully.',
        ]);
    }
}
