@extends('layouts.admin')

@section('title', 'Message Details - Admin Panel')
@section('page-title', 'Message Details')

@section('admin-content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">From: {{ $contactMessage->name }}</h5>
                        <span class="text-muted">{{ $contactMessage->email }}</span>
                    </div>
                    <div>
                        @if($contactMessage->is_read)
                            <span class="badge bg-success">Read ✅</span>
                        @else
                            <span class="badge bg-danger">Unread 🔴</span>
                        @endif
                    </div>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block">Subject</small>
                    <span class="fw-semibold">{{ $contactMessage->subject ?? 'No subject' }}</span>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block">Message</small>
                    <div class="p-3 bg-light rounded-3">
                        {{ $contactMessage->message }}
                    </div>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted d-block">Received</small>
                    <span>{{ $contactMessage->created_at->format('M d, Y h:i A') }}</span>
                </div>
                
                <div class="d-flex gap-2">
                    @if(!$contactMessage->is_read)
                        <form action="{{ route('admin.contacts.mark-read', $contactMessage) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>Mark as Read
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('admin.contacts.destroy', $contactMessage) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this message?')">
                            <i class="fas fa-trash me-2"></i>Delete
                        </button>
                    </form>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection