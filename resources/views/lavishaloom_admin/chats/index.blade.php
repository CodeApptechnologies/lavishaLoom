@extends('lavishaloom_admin.layouts.app')

@section('content')
    <h2>Customer Chats</h2>

    <div class="table-responsive mt-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Unread</th>
                    <th>Last Activity</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    <tr>
                        <td>{{ $session->customer->name }}</td>
                        <td>{{ $session->customer->email }}</td>
                        <td>
                            @if($session->unread_count > 0)
                                <span class="badge bg-danger">{{ $session->unread_count }}</span>
                            @else
                                <span class="text-muted">0</span>
                            @endif
                        </td>
                        <td>{{ optional($session->last_message_at)->format('d M Y, h:i A') }}</td>
                        <td>
                            <a href="{{ route('lavishaloom_admin.chats.show', $session) }}" class="btn btn-sm btn-primary">
                                Open Chat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No chat sessions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
