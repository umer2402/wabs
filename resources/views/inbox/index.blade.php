@extends('layouts.app')

@section('content')
    <div class="page-title mb-4">WhatsApp Inbox</div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Conversations</div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($conversations as $conversation)
                            <a class="list-group-item list-group-item-action {{ $selectedPhone === $conversation['phone'] ? 'active' : '' }}" href="{{ route('inbox.index', ['phone' => $conversation['phone']]) }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold">{{ $conversation['customer']?->customer_name ?: $conversation['phone'] }}</div>
                                        <div class="small {{ $selectedPhone === $conversation['phone'] ? 'text-white-50' : 'text-muted' }}">
                                            {{ \Illuminate\Support\Str::limit($conversation['latest_message']->message_body, 40) }}
                                        </div>
                                    </div>
                                    @if($conversation['unread_count'])
                                        <span class="badge bg-danger rounded-pill">{{ $conversation['unread_count'] }}</span>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <div class="empty-state">No incoming WhatsApp messages yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-soft h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $selectedCustomer?->customer_name ?: ($selectedPhone ?: 'Select a conversation') }}</div>
                        <div class="text-muted small">{{ $selectedPhone }}</div>
                    </div>
                    @if($selectedPhone && ! $selectedCustomer)
                        <form action="{{ route('inbox.create-customer') }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input name="phone_number" type="hidden" value="{{ $selectedPhone }}">
                            <input class="form-control form-control-sm" name="customer_name" placeholder="Customer name" required>
                            <button class="btn btn-sm btn-outline-secondary" type="submit">Create Customer</button>
                        </form>
                    @endif
                </div>
                <div class="card-body">
                    <div class="mb-4" style="max-height: 420px; overflow-y: auto;">
                        @forelse($thread as $message)
                            <div class="mb-3">
                                <div class="small text-muted">{{ optional($message->received_at)->format('d M Y h:i A') }}</div>
                                <div class="p-3 rounded-4 bg-light">{{ $message->message_body ?: '[Non-text message]' }}</div>
                            </div>
                        @empty
                            <div class="empty-state">Select a conversation to view messages.</div>
                        @endforelse
                    </div>

                    @if($selectedPhone)
                        <form action="{{ route('inbox.reply') }}" method="POST" class="row g-3">
                            @csrf
                            <input name="phone_number" type="hidden" value="{{ $selectedPhone }}">
                            <input name="customer_id" type="hidden" value="{{ $selectedCustomer?->id }}">
                            <div class="col-12">
                                <textarea class="form-control" name="message" rows="4" placeholder="Write a reply..." required></textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <div class="small text-muted">Recent orders: {{ $recentOrders->count() }}</div>
                                <button class="btn text-white" style="background: #008283;" type="submit">Send Reply</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
