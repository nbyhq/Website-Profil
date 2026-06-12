@props(['title' => '', 'footer' => ''])

<div class="card shadow-sm mb-4">
    @if ($title)
        <div class="card-header fw-bold">{{ $title }}</div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
    @if ($footer)
        <div class="card-footer text-muted">{{ $footer }}</div>
    @endif
</div>
