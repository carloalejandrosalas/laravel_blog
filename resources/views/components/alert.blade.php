@props(['status' => null, 'type' => 'info'])

@php
    $alertClass = match ($type) {
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        default => 'alert-info',
    };
@endphp


@if ($status)
    <div class="alert {{ $alertClass }} mb-3">
        <span class="me-1 mt-2">
            @switch($type)
                @case('success')
                    <i data-feather="check-circle"></i>
                @break

                @case('error')
                    <i data-feather="x-circle"></i>
                @break

                @case('warning')
                    <i data-feather="alert-triangle"></i>
                @break

                @default
                    <i data-feather="info"></i>
            @endswitch
        </span>
        {{ $status }}
    </div>
@endif
