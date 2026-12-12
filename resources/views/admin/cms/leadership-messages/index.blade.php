
@extends('layouts.app')

@section('title', 'Leadership Messages')

@section('content')
    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Leadership Messages</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">CMS</li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Leadership Messages
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- App Content --}}
    <div class="app-content">
        <div class="container-fluid">

            {{-- Global Feedback Messages --}}
            @include('components.global-feedback')

            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">

                        {{-- Card Header --}}
                        <div class="card-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center">

                                <h3 class="card-title mb-0">
                                    Leadership Message Directory
                                </h3>

                                <a href="{{ route('admin.cms.leadership-messages.create') }}"
                                   class="btn btn-sm btn-success">

                                    <i class="bi bi-plus-circle me-1"></i>
                                    Add Leadership Message
                                </a>

                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="card-body p-0">
                            <div class="table-responsive">

                                <table class="table table-hover align-middle m-0">

                                    <thead>
                                        <tr>
                                            <th class="ps-3">Person</th>
                                            <th>Position</th>
                                            <th>Message</th>
                                            <th>Period</th>
                                            <th>Status</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($messages as $message)

                                            @php
                                                $fullMessage = trim($message->message ?? '');
                                                $messageLength = mb_strlen($fullMessage);

                                                $preview = $messageLength > 20
                                                    ? mb_substr($fullMessage, 0, 10)
                                                        . ' ... '
                                                        . mb_substr($fullMessage, -10)
                                                    : $fullMessage;
                                            @endphp

                                            <tr>

                                                {{-- Person Information --}}
                                                <td class="ps-3">
                                                    <div class="d-flex align-items-center">

                                                        @if ($message->photo)
                                                            <img
                                                                src="{{ asset('storage/' . $message->photo) }}"
                                                                alt="{{ $message->person_name }}"
                                                                class="rounded-circle me-2"
                                                                width="32"
                                                                height="32"
                                                                style="object-fit: cover;">
                                                        @else
                                                            <span
                                                                class="rounded-circle bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center me-2"
                                                                style="width: 32px; height: 32px; flex-shrink: 0;">
                                                                <i class="bi bi-person"></i>
                                                            </span>
                                                        @endif

                                                        <div>
                                                            <div class="fw-medium">
                                                                {{ $message->person_name }}
                                                            </div>

                                                            <small class="text-body-secondary">
                                                                {{ $message->designation ?: 'No designation' }}
                                                            </small>
                                                        </div>

                                                    </div>
                                                </td>

                                                {{-- Position --}}
                                                <td>
                                                    @if ($message->position === 'president')
                                                        <span class="badge text-bg-primary">
                                                            President
                                                        </span>
                                                    @elseif ($message->position === 'general_secretary')
                                                        <span class="badge text-bg-info">
                                                            General Secretary
                                                        </span>
                                                    @else
                                                        —
                                                    @endif
                                                </td>

                                                {{-- Message Preview --}}
                                                <td>
                                                    @if ($fullMessage !== '')
                                                        <div class="d-flex align-items-center gap-2">

                                                            <span class="small text-body-secondary">
                                                                {{ $preview }}
                                                            </span>

                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-outline-secondary flex-shrink-0"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#messageModal{{ $message->id }}"
                                                                title="View Full Message"
                                                                aria-label="View full message">

                                                                <i class="bi bi-eye"></i>
                                                            </button>

                                                        </div>
                                                    @else
                                                        <span class="text-body-secondary">—</span>
                                                    @endif
                                                </td>

                                                {{-- Effective Period --}}
                                                <td>
                                                    <div>
                                                        <small class="text-body-secondary">
                                                            From:
                                                        </small>
                                                        {{ $message->effective_from?->format('d M Y') ?? '—' }}
                                                    </div>

                                                    <div>
                                                        <small class="text-body-secondary">
                                                            Until:
                                                        </small>
                                                        {{ $message->effective_until?->format('d M Y') ?? '—' }}
                                                    </div>
                                                </td>

                                                {{-- Status --}}
                                                <td>
                                                    @if ($message->is_active)
                                                        <span class="badge text-bg-success">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge text-bg-secondary">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">
                                                    <div
                                                        class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                        role="group"
                                                        aria-label="Leadership message actions">

                                                        {{-- Edit --}}
                                                        <a href="{{ route('admin.cms.leadership-messages.edit', $message) }}"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           aria-label="Edit {{ $message->person_name }}"
                                                           title="Edit">

                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        {{-- Delete --}}
                                                        <form
                                                            method="POST"
                                                            action="{{ route('admin.cms.leadership-messages.destroy', $message) }}"
                                                            class="d-inline-flex m-0 js-delete-confirm"
                                                            data-delete-message="Are you sure you want to delete the leadership message of {{ $message->person_name }}? This action cannot be undone.">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                class="btn btn-sm btn-outline-danger"
                                                                aria-label="Delete {{ $message->person_name }}"
                                                                title="Delete">

                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="6" class="text-center py-5">

                                                    <i class="bi bi-chat-square-text fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No leadership messages found
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        Add a President or General Secretary leadership message.
                                                    </small>

                                                </td>
                                            </tr>

                                        @endforelse
                                    </tbody>

                                </table>

                            </div>
                        </div>

                        {{-- Reusable Pagination --}}
                        @include('layouts.partials.__pagination', [
                            'items' => $messages,
                            'label' => 'leadership messages',
                        ])

                    </div>
                </div>
            </div>

            {{-- Full Message Modals --}}
            @foreach ($messages as $message)

                @if (filled($message->message))

                    <div
                        class="modal fade"
                        id="messageModal{{ $message->id }}"
                        tabindex="-1"
                        aria-labelledby="messageModalLabel{{ $message->id }}"
                        aria-hidden="true">

                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                            <div class="modal-content">

                                {{-- Modal Header --}}
                                <div class="modal-header">
                                    <div>
                                        <h5
                                            class="modal-title"
                                            id="messageModalLabel{{ $message->id }}">
                                            Leadership Message
                                        </h5>

                                        <small class="text-body-secondary">
                                            {{ $message->person_name }}
                                            ·
                                            {{ $message->designation ?: ucfirst(str_replace('_', ' ', $message->position)) }}
                                        </small>
                                    </div>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Close">
                                    </button>
                                </div>

                                {{-- Modal Body --}}
                                <div class="modal-body">

                                    <div class="mb-3">
                                        <span class="badge {{ $message->position === 'president' ? 'text-bg-primary' : 'text-bg-info' }}">
                                            {{ $message->position === 'president' ? 'President' : 'General Secretary' }}
                                        </span>
                                    </div>

                                    <div class="text-body"
                                         style="white-space: pre-line; line-height: 1.8;">
                                        {{ $message->message }}
                                    </div>

                                </div>

                                {{-- Modal Footer --}}
                                <div class="modal-footer">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Close
                                    </button>
                                </div>

                            </div>

                        </div>
                    </div>

                @endif

            @endforeach

        </div>
    </div>
@endsection
