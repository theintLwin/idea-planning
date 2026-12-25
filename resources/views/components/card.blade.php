@props(['idea', 'is'=> 'a'])

<{{ $is }} class="text-decoration-none d-block h-100" {{ $attributes }} >
    <div class="card border-0 shadow-sm h-100 rounded-4"
     style="background-color: #EAF2FF;">

    {{-- Card Body --}}
    {{ $slot }}

</div>
</{{ $is }}>