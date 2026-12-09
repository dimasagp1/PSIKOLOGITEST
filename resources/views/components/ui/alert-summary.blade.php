@props([
    'type' => 'danger',
    'title' => null,
    'items' => [],
])

@php
    $isDanger = $type === 'danger';
    $bg = $isDanger ? 'var(--color-destructive-soft)' : 'var(--color-primary-soft)';
    $border = $isDanger ? '#FECACA' : 'var(--color-primary-line)';
    $accent = $isDanger ? 'var(--color-destructive)' : 'var(--color-primary)';
    $textColor = $isDanger ? '#7F1D1D' : 'var(--color-primary-strong)';
@endphp

<div {{ $attributes->merge([
    'role' => 'alert',
    'tabindex' => '-1',
]) }} style="background: {{ $bg }}; border: 1px solid {{ $border }}; border-left: 4px solid {{ $accent }}; border-radius: var(--radius-control); padding: 12px 16px; color: {{ $textColor }};">
    @if($title)
        <div style="font-family: var(--font-heading); font-weight: 600; font-size: 14px; margin-bottom: {{ count($items) > 0 || trim($slot) !== '' ? '6px' : '0' }};">
            {{ $title }}
        </div>
    @endif

    @if(count($items) > 0)
        <ul class="mb-0 pl-3" style="font-size: 13px; line-height: 1.5;">
            @foreach($items as $fieldId => $message)
                <li>
                    @if(is_string($fieldId))
                        <a href="#{{ $fieldId }}" style="color: inherit; text-decoration: underline;">{{ $message }}</a>
                    @else
                        {{ $message }}
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        <div style="font-size: 13.5px; line-height: 1.5;">{{ $slot }}</div>
    @endif
</div>
