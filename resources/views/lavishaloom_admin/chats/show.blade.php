@extends('lavishaloom_admin.layouts.app')

@section('content')
    <style>
        .admin-chat-panel {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
        }

        .admin-chat-header {
            padding: 24px 28px;
            background: linear-gradient(135deg, #0d6efd, #2563eb);
            color: #fff;
        }

        .admin-chat-header h2 {
            margin-bottom: 6px;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .admin-chat-header .subtext {
            color: rgba(255,255,255,0.86);
            font-size: 0.95rem;
        }

        .admin-chat-thread {
            background: #f7f9fb;
            padding: 22px;
            min-height: 320px;
            max-height: 520px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .admin-chat-message {
            max-width: 80%;
            padding: 16px 20px;
            border-radius: 24px;
            box-shadow: 0 14px 28px rgba(15,23,42,0.06);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .admin-chat-message.admin {
            align-self: flex-start;
            background: #ffffff;
            color: #111827;
            border-bottom-left-radius: 6px;
        }

        .admin-chat-message.customer {
            align-self: flex-end;
            background: linear-gradient(135deg, #111827, #1f2937);
            color: #fff;
            border-bottom-right-radius: 6px;
        }

        .admin-chat-message small {
            display: block;
            margin-top: 10px;
            color: rgba(75,85,99,0.72);
            font-size: 0.82rem;
        }

        .admin-chat-footer {
            background: #fff;
            padding: 20px 24px 24px;
            border-top: 1px solid #e2e8f0;
        }

        .admin-chat-footer .form-control {
            border-radius: 18px;
            min-height: 50px;
            padding: 16px 18px;
            border: 1px solid #cbd5e1;
            resize: none;
        }

        .admin-chat-footer .btn-send {
            min-width: 120px;
            border-radius: 18px;
            padding: 14px 20px;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Support Chat with {{ $chat->customer->name }}</h2>
            <p class="text-muted mb-0">{{ $chat->customer->email }}</p>
            <p class="text-muted small mt-1">
                Session opened on {{ optional($chat->created_at)->format('d M Y, h:i A') }}
                · <span class="badge bg-{{ $chat->status === 'open' ? 'success' : 'secondary' }}">{{ ucfirst($chat->status) }}</span>
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($chat->status === 'open')
                <form action="{{ route('lavishaloom_admin.chats.end', $chat) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">End Chat</button>
                </form>
            @endif
            <a href="{{ route('lavishaloom_admin.chats.index') }}" class="btn btn-outline-secondary btn-sm">Back to Chats</a>
        </div>
    </div>

    <div class="admin-chat-panel">
        <div class="admin-chat-header">
            <div>
                <h2>Customer Conversation</h2>
                <p class="subtext">Reply in real time and help the customer instantly.</p>
            </div>
        </div>

        <div class="admin-chat-thread" id="adminChatMessages">
            @forelse($chat->messages as $message)
                <div class="admin-chat-message {{ $message->sender === 'admin' ? 'admin' : 'customer' }}" id="adminMessage_{{ $message->id }}">
                    <div>{{ $message->message }}</div>
                    <small>{{ $message->created_at->format('d M Y, h:i A') }}</small>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    No conversation yet. Send a message to start the chat.
                </div>
            @endforelse
        </div>

        <div class="admin-chat-footer">
            @if($chat->status === 'open')
                <form id="adminChatForm" action="{{ route('lavishaloom_admin.chats.messages.send', $chat) }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <textarea class="form-control" name="message" id="adminChatInput" rows="3" placeholder="Write a reply..." required></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button class="btn btn-dark btn-send" type="submit">Send Reply</button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary mb-0">
                    This chat has been ended. The customer can start a new session from the frontend.
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const messageList = document.getElementById('adminChatMessages');
        const messageInput = document.getElementById('adminChatInput');
        const adminChatForm = document.getElementById('adminChatForm');
        let lastMessageId = {{ $chat->messages->last()?->id ?? 0 }};

        function scrollMessages() {
            if (messageList) {
                messageList.scrollTop = messageList.scrollHeight;
            }
        }

        function appendAdminMessage(message) {
            if (!message || document.getElementById('adminMessage_' + message.id)) {
                return;
            }

            const wrapper = document.createElement('div');
            wrapper.className = 'mb-3 d-flex ' + (message.sender === 'admin' ? 'justify-content-start' : 'justify-content-end');

            const bubble = document.createElement('div');
            bubble.className = 'p-3 rounded-3';
            bubble.style.maxWidth = '75%';
            bubble.style.background = message.sender === 'admin' ? '#fff' : '#0d6efd';
            bubble.style.color = message.sender === 'admin' ? '#000' : '#fff';
            bubble.style.boxShadow = '0 8px 20px rgba(0,0,0,0.05)';
            bubble.id = 'adminMessage_' + message.id;
            bubble.innerHTML = '<div>' + message.message.replace(/\n/g, '<br>') + '</div>' +
                '<small class="text-muted">' + new Date(message.created_at).toLocaleString('en-IN', { hour: '2-digit', minute: '2-digit', day: 'numeric', month: 'short' }) + '</small>';

            wrapper.appendChild(bubble);
            messageList.appendChild(wrapper);
            scrollMessages();
            lastMessageId = Math.max(lastMessageId, message.id);
        }

        function fetchNewMessages() {
            fetch('{{ route('lavishaloom_admin.chats.messages.fetch', $chat) }}?last_id=' + lastMessageId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success || !Array.isArray(data.messages)) {
                    return;
                }
                data.messages.forEach(appendAdminMessage);
            })
            .catch(() => {});
        }

        adminChatForm.addEventListener('submit', function (event) {
            if (!messageInput.value.trim()) {
                event.preventDefault();
            }
        });

        scrollMessages();
        setInterval(fetchNewMessages, 5000);
    });
</script>
@endpush
