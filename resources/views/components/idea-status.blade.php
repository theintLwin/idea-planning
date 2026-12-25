@props(['idea'])

@php
    $class = "badge rounded-pill";
    if( $idea->status->label() === 'Pending') {
        $class .= " text-bg-primary";
    } elseif ($idea->status->label() === 'In Progress') {
        $class .= " text-bg-warning";
    } elseif ($idea->status->label() === 'Completed') {
        $class .= " text-bg-success";
    }
@endphp

<span class="{{ $class }}">
    {{ $idea->status->label() }}
</span>