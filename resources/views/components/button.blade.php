@props(['variant' => 'primary', 'href' => '#'])

<a href="{{ $href }}" class="btn btn-{{ $variant }}">
    {{ $slot }}
</a>
