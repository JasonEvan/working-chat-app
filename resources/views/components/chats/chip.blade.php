@php
    $color = match ($status) {
        'accepted' => 'bg-green-500',
        'pending' => 'bg-yellow-500',
        default => 'bg-red-500',
    };
@endphp

<div class="p-1 shadow rounded-lg flex justify-center items-center {{ $color }} text-xs">
    {{ $slot }}
</div>
