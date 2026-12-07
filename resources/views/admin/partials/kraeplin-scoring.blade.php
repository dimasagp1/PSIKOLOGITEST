@include('admin.partials.scoring-styles')

@php
    $meta = $scoring['meta'] ?? [];
    $components = $scoring['components'] ?? [];
    $series = $scoring['series'] ?? [];
@endphp

<div class="scoring-shell" style="margin-bottom: 18px;">
    <div class="scoring-banner">
        <strong>{{ config('scoring.disclaimer') }}</strong>
        <span>Empat komponen dihitung terpisah, tanpa nilai gabungan.</span>
        <span class="scoring-version">{{ $meta['norm_version'] ?? config('scoring.version') }} &middot; {{ $meta['norm_group'] ?? config('scoring.norm_group') }}</span>
    </div>

    <div class="scoring-head">
        <div>
            <h2 class="scoring-title">Skoring Kraepelin</h2>
            <p class="scoring-subtitle">{{ $test->user->name }} &middot; {{ $test->user->email }}</p>
        </div>
        <div class="scoring-meta">
            <strong>{{ $test->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
            <span>{{ $test->correct_answers }}/50 jawaban benar</span>
        </div>
    </div>

    @if(!empty($components))
        <div class="scoring-grid">
            @foreach($components as $key => $component)
                @php
                    $value = (float) $component['value'];
                    $barWidth = match ($key) {
                        'panker' => $value * 100,
                        'tianker' => (($component['value'] >= 0 ? (50 - min(50, $component['value'])) / 50 : 0) * 100),
                        'janker' => ((0.5 - min(0.5, $value)) / 0.5) * 100,
                        'hanker' => (($value + 1) / 2) * 100,
                        default => 0,
                    };
                @endphp
                <div class="scoring-card">
                    <h4>{{ $component['label'] }}</h4>
                    <div class="scoring-value">
                        @if($key === 'tianker')
                            {{ (int) $component['value'] }}
                        @else
                            {{ number_format($value, 3, ',', '.') }}
                        @endif
                    </div>
                    <p class="scoring-caption">{{ $component['category'] }}</p>
                    <div class="scoring-bar" style="margin-top: 8px;">
                        <span style="width: {{ min(100, max(0, $barWidth)) }}%"></span>
                    </div>
                    <p class="scoring-caption" style="margin-top: 8px;">{{ $component['description'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="scoring-section">
            <h3>Jawaban benar per lajur</h3>
            <div class="scoring-series">
                @foreach($series as $index => $value)
                    <i class="{{ $value ? 'on' : '' }}" style="height: {{ $value ? 100 : 16 }}%" title="Lajur {{ $index + 1 }}: {{ $value ? 'benar' : 'salah/terlewat' }}"></i>
                @endforeach
            </div>
            <div class="scoring-legend">
                <span><i class="on"></i>Benar</span>
                <span><i></i>Salah atau terlewat</span>
            </div>
        </div>
    @else
        <div class="scoring-note">Belum ada data jawaban Kraepelin untuk dihitung.</div>
    @endif

    @if(!empty($scoring['interpretation']))
        <p class="scoring-note">{{ $scoring['interpretation'] }}</p>
    @endif
</div>
