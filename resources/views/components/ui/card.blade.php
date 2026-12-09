@props([
    'kicker' => null,
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'card border-0 shadow-sm']) }}
     style="border: 1px solid var(--color-border) !important; border-radius: var(--radius-card); background: var(--color-card);">
    @if($title || $kicker || isset($actions))
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between"
             style="background: var(--color-card); border-bottom: 1px solid var(--color-border); gap: 10px;">
            <div>
                @if($kicker)
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--color-muted);">
                        {{ $kicker }}
                    </div>
                @endif
                @if($title)
                    <h3 class="card-title mb-0" style="font-family: var(--font-heading); font-size: 16px; font-weight: 600; color: var(--color-ink);">
                        {{ $title }}
                    </h3>
                @endif
                @if($subtitle)
                    <p class="mb-0 mt-1" style="font-size: 13px; color: var(--color-muted);">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>
</div>
