@include('admin.partials.scoring-styles')

@php
    $meta = $scoring['meta'] ?? [];
    $components = $scoring['components'] ?? [];
    $series = $scoring['series'] ?? [];
    $attemptedSeries = $scoring['attempted_series'] ?? [];
    $isCol = !empty($scoring['is_column_format']) || $test->isColumnFormat();
    $colCount = $isCol ? max(1, (int) ($scoring['column_count'] ?? $test->columnCount())) : 0;
    $pairsPerCol = $isCol ? max(1, (int) ($scoring['pairs_per_column'] ?? 59)) : 1;
    $secPerCol = $isCol ? max(1, (int) ($scoring['seconds_per_column'] ?? 30)) : 15;
    $pankerScale = $secPerCol >= 25 ? 40.0 : 20.0;
    $tiankerScale = $secPerCol >= 25 ? 80.0 : 60.0;
    $jankerScale = $secPerCol >= 25 ? 8.0 : 6.0;
    $hankerHalf = $secPerCol >= 25 ? 8.0 : 5.0;
    $rawTestData = is_array($test->test_data) ? $test->test_data : [];
    $hideHeader = $hideHeader ?? false;
@endphp

<section class="scoring-shell" aria-label="Skoring empat komponen Kraepelin">
    @if(!$hideHeader)
        <div class="scoring-head">
            <div>
                <h2 class="scoring-title">Skoring Kraepelin</h2>
                <p class="scoring-subtitle">{{ $test->user->name }} &middot; {{ $test->user->email }}</p>
            </div>
            <div class="scoring-meta">
                <strong>{{ $test->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
                <span>
                    @if($isCol)
                        {{ $test->correct_answers }} jawaban benar ({{ $colCount }} kolom)
                    @else
                        {{ $test->correct_answers }}/50 jawaban benar
                    @endif
                </span>
            </div>
        </div>
    @else
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Skoring Kraepelin (Panker, Tianker, Janker, Hanker)</h2>
                <p class="scoring-subtitle">
                    {{ $isCol ? "Empat indikator performa dasar dari kurva kerja {$colCount} kolom vertikal." : 'Empat indikator performa dasar dari deret 50 soal.' }}
                </p>
            </div>
        </div>
    @endif

    @if(!empty($components))
        <div class="scoring-grid">
            @foreach($components as $key => $component)
                @php
                    $value = (float) $component['value'];
                    if ($isCol) {
                        $barWidth = match ($key) {
                            'panker' => ($value / $pankerScale) * 100,
                            'tianker' => (($tiankerScale - min($tiankerScale, max(0, $value))) / $tiankerScale) * 100,
                            'janker' => (($jankerScale - min($jankerScale, max(0, $value))) / $jankerScale) * 100,
                            'hanker' => (($value + $hankerHalf) / ($hankerHalf * 2)) * 100,
                            default => 0,
                        };
                    } else {
                        $barWidth = match ($key) {
                            'panker' => $value * 100,
                            'tianker' => (($component['value'] >= 0 ? (50 - min(50, $component['value'])) / 50 : 0) * 100),
                            'janker' => ((0.5 - min(0.5, $value)) / 0.5) * 100,
                            'hanker' => (($value + 1) / 2) * 100,
                            default => 0,
                        };
                    }
                @endphp
                <div class="scoring-card">
                    <h4>{{ $component['label'] }}</h4>
                    <div class="scoring-value">
                        @if($key === 'tianker')
                            {{ (int) $component['value'] }}
                        @else
                            {{ number_format($value, $isCol ? 2 : 3, ',', '.') }}
                        @endif
                    </div>
                    <p class="scoring-caption" style="color: #24211E; font-weight: 600;">{{ $component['category'] }}</p>
                    <div class="scoring-bar" style="margin-top: 8px;">
                        <span style="width: {{ min(100, max(0, $barWidth)) }}%"></span>
                    </div>
                    <p class="scoring-caption" style="margin-top: 8px; color: #57504A;">{{ $component['description'] }}</p>
                </div>
            @endforeach
        </div>

        @if($isCol)
            <div class="scoring-section">
                <h3>Grafik Capaian per Kolom (K1&ndash;K{{ $colCount }})</h3>
                <div class="scoring-series" role="img" aria-label="Grafik batang capaian jawaban benar per kolom dari K1 hingga K{{ $colCount }}">
                    @foreach($series as $index => $correctVal)
                        @php
                            $attVal = (int) ($attemptedSeries[$index] ?? $correctVal);
                            $pct = $pairsPerCol > 0 ? max(8, (int) round(($correctVal / $pairsPerCol) * 100)) : 8;
                        @endphp
                        <i class="{{ $correctVal > 0 ? 'on' : '' }}"
                           style="height: {{ min(100, $pct) }}%"
                           title="Kolom {{ $index + 1 }}: {{ $correctVal }} benar dari {{ $attVal }} dikerjakan"></i>
                    @endforeach
                </div>
                <div class="scoring-legend">
                    <span><i class="on"></i>Tinggi capaian benar per kolom (skala maksimal {{ $pairsPerCol }} soal/kolom)</span>
                    <span><i></i>Kolom kosong (0 benar)</span>
                </div>
            </div>
        @else
            <div class="scoring-section">
                <h3>Jawaban benar per soal (1&ndash;50)</h3>
                <div class="scoring-series" role="img" aria-label="Grafik batang jawaban benar per soal dari nomor 1 hingga 50">
                    @foreach($series as $index => $value)
                        @php
                            $item = $rawTestData[$index] ?? [];
                            $isSkipped = (bool) ($item['skipped'] ?? false) || ($item['user_answer'] ?? null) === null;
                            $statusText = $value ? 'Benar' : ($isSkipped ? 'Dilewati' : 'Salah');
                        @endphp
                        <i class="{{ $value ? 'on' : '' }}" style="height: {{ $value ? 100 : 18 }}%" title="Soal {{ $index + 1 }}: {{ $statusText }}"></i>
                    @endforeach
                </div>
                <div class="scoring-legend">
                    <span><i class="on"></i>Benar</span>
                    <span><i></i>Salah atau dilewati</span>
                </div>
            </div>
        @endif
    @else
        <div class="scoring-note">Belum ada data jawaban Kraepelin untuk dihitung.</div>
    @endif

    @if(!empty($scoring['interpretation']))
        <p class="scoring-note" style="color: #57504A;">{{ $scoring['interpretation'] }}</p>
    @endif
</section>
