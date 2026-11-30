@props(['status'])

@php
    $normalized = strtolower((string) $status);
    $map = [
        'pending' => ['badge-pending', 'Pending'],
        'processing' => ['badge-processing', 'Processing'],
        'shipped' => ['badge-shipped', 'Shipped'],
        'completed' => ['badge-completed', 'Completed'],
        'cancelled' => ['badge-cancelled', 'Cancelled'],
        'paid' => ['badge-paid', 'Paid'],
        'unread' => ['badge-unread', 'Belum Dibaca'],
        'read' => ['badge-read', 'Sudah Dibaca'],
        'admin' => ['badge-admin', 'Admin'],
        'user' => ['badge-user', 'User'],
    ];

    [$badgeClass, $label] = $map[$normalized] ?? ['badge-user', ucfirst((string) $status)];
@endphp

<span class="badge {{ $badgeClass }}">{{ $label }}</span>
