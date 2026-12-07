@extends('layouts.app')

@section('title', 'Detail Hasil ' . config('tests.' . $result->test_type . '.label', $result->test_type))

@section('content')
@include('admin.partials.scoring-styles')

@php
    $label = config('tests.' . $result->test_type . '.label', $result->test_type);
    $scores = is_array($scoring['final_score'] ?? null) ? $scoring['final_score'] : [];
    $meta = $scores['meta'] ?? [];
    $isDisc = $result->test_type === 'disc';
@endphp

<div class="container-fluid">
    <div class="scoring-shell">
        <div class="scoring-banner">
            <strong>{{ config('scoring.disclaimer') }}</strong>
            <span>Skor dan interpretasi di halaman ini belum divalidasi.</span>
            <span class="scoring-version">{{ $meta['norm_version'] ?? config('scoring.version') }} &middot; {{ $meta['norm_group'] ?? config('scoring.norm_group') }}</span>
        </div>

        <div class="scoring-head">
            <div>
                <h1 class="scoring-title">Hasil {{ $label }}</h1>
                <p class="scoring-subtitle">{{ $result->user->name }} &middot; {{ $result->user->email }}</p>
            </div>
            <div class="scoring-meta">
                <strong>{{ $result->completed_at?->format('d M Y, H:i') ?? '-' }}</strong>
                <span>Status: {{ $result->status }}</span>
            </div>
        </div>

        @if($isDisc && !empty($scores))
            <div class="scoring-section" style="border-top: 0; margin-top: 0; padding-top: 0;">
                <h3>Skor mentah</h3>
                <div class="scoring-chips">
                    @foreach(($scores['most'] ?? []) as $trait => $value)
                        <span class="scoring-chip"><b>Most {{ $trait }}</b> {{ $value }}</span>
                    @endforeach
                    @foreach(($scores['least'] ?? []) as $trait => $value)
                        <span class="scoring-chip alt"><b>Least {{ $trait }}</b> {{ $value }}</span>
                    @endforeach
                </div>
            </div>

            <div class="scoring-section">
                <h3>Grafik posisi</h3>
                <p class="scoring-help">Rentang posisi {{ config('scoring.disc.scale.min') }} sampai {{ config('scoring.disc.scale.max') }}. Posisi dihitung dari frekuensi pilihan dengan konversi DUMMY-1.</p>
                <div class="scoring-bars">
                    @foreach(['position_most' => 'Grafik 1 - Most', 'position_least' => 'Grafik 2 - Least', 'position_change' => 'Grafik 3 - Change'] as $key => $heading)
                        <div class="scoring-bar-set">
                            <h4>{{ $heading }}</h4>
                            @foreach(($scores[$key] ?? []) as $trait => $value)
                                <div class="scoring-bar-row">
                                    <b>{{ $trait }}</b>
                                    <div class="scoring-bar"><span style="width: {{ min(100, max(0, (($value + 8) / 16) * 100)) }}%"></span></div>
                                    <em>{{ number_format($value, 1, ',', '.') }}</em>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        @elseif($result->test_type === 'papi' && !empty($scores))
            @php
                $roles = config('scoring.papi.role');
                $needs = config('scoring.papi.need');
                $maxAspect = (int) config('scoring.papi.max_aspect', 9);
            @endphp

            <div class="scoring-section" style="border-top: 0; margin-top: 0; padding-top: 0;">
                <h3>Total skor</h3>
                <div class="scoring-chips">
                    <span class="scoring-chip"><b>Role</b> {{ $scores['role_total'] ?? 0 }} / {{ $scores['role_expected'] ?? 45 }}</span>
                    <span class="scoring-chip"><b>Need</b> {{ $scores['need_total'] ?? 0 }} / {{ $scores['need_expected'] ?? 45 }}</span>
                </div>
                @if(($scores['role_total'] ?? 0) !== ($scores['role_expected'] ?? 45) || ($scores['need_total'] ?? 0) !== ($scores['need_expected'] ?? 45))
                    <p class="scoring-help" style="margin-top: 8px;">Total belum 45/45 karena tidak semua soal terjawab atau jawaban dikumpulkan sebelum batas waktu.</p>
                @endif
            </div>

            <div class="scoring-section">
                <h3>Role</h3>
                <div class="scoring-table-wrap">
                    <table class="scoring-table">
                        <thead>
                            <tr><th>Kode</th><th>Aspek</th><th>Skor</th><th style="width: 42%;">Grafik</th></tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $code => $name)
                                @php $value = (int) ($scores['role'][$code] ?? 0); @endphp
                                <tr>
                                    <td class="scoring-code">{{ $code }}</td>
                                    <td>{{ $name }}</td>
                                    <td class="scoring-num">{{ $value }}</td>
                                    <td><div class="scoring-bar"><span style="width: {{ min(100, max(0, ($value / $maxAspect) * 100)) }}%"></span></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="scoring-section">
                <h3>Need</h3>
                <div class="scoring-table-wrap">
                    <table class="scoring-table">
                        <thead>
                            <tr><th>Kode</th><th>Aspek</th><th>Skor</th><th style="width: 42%;">Grafik</th></tr>
                        </thead>
                        <tbody>
                            @foreach($needs as $code => $name)
                                @php $value = (int) ($scores['need'][$code] ?? 0); @endphp
                                <tr>
                                    <td class="scoring-code">{{ $code }}</td>
                                    <td>{{ $name }}</td>
                                    <td class="scoring-num">{{ $value }}</td>
                                    <td><div class="scoring-bar"><span style="width: {{ min(100, max(0, ($value / $maxAspect) * 100)) }}%"></span></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @elseif($result->test_type === 'msdt' && !empty($scores))
            <div class="scoring-section" style="border-top: 0; margin-top: 0; padding-top: 0;">
                <h3>Skor mentah A-H</h3>
                <div class="scoring-chips">
                    @foreach(($scores['raw'] ?? []) as $letter => $value)
                        <span class="scoring-chip"><b>{{ $letter }}</b> {{ $value }}</span>
                    @endforeach
                </div>
            </div>

            <div class="scoring-section">
                <h3>Dimensi</h3>
                <div class="scoring-grid">
                    @foreach(($scores['dimensions'] ?? []) as $code => $dimension)
                        <div class="scoring-card">
                            <h4>{{ $code }}</h4>
                            <div class="scoring-value">{{ number_format($dimension['score'], 1, ',', '.') }}</div>
                            <p class="scoring-caption">Raw {{ $dimension['raw'] }} &middot; {{ $dimension['high'] ? 'Tinggi' : 'Rendah' }}</p>
                            <div class="scoring-bar" style="margin-top: 8px;"><span style="width: {{ min(100, max(0, ($dimension['score'] / 4) * 100)) }}%"></span></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="scoring-section">
                <h3>Gaya kepemimpinan</h3>
                <div class="scoring-style">
                    <span>Gaya</span>
                    <strong>{{ $scores['style'] ?? '-' }}</strong>
                </div>
                <p class="scoring-help" style="margin-top: 8px;">Tinggi bila skor dimensi di atas {{ config('scoring.msdt.high_threshold') }}.</p>
            </div>
        @else
            <div class="scoring-section" style="border-top: 0; margin-top: 0; padding-top: 0;">
                <div class="scoring-note">Belum ada perhitungan skor untuk tes ini. Jawaban tetap disimpan sebagai data mentah.</div>
            </div>
        @endif

        @if(!empty($scoring['interpretation']))
            <p class="scoring-note">{{ $scoring['interpretation'] }}</p>
        @endif

        <div class="scoring-section">
            <h3>Jawaban peserta</h3>
            <details>
                <summary style="cursor: pointer; min-height: 44px; display: flex; align-items: center; color: #124F4B; font-size: 13px; font-weight: 600;">Lihat kembali jawaban</summary>
                <div class="scoring-table-wrap" style="margin-top: 10px;">
                    <table class="scoring-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                @if($isDisc)
                                    <th>Pernyataan</th>
                                    <th style="width: 170px;">Pilihan</th>
                                @else
                                    <th>Pilihan A</th>
                                    <th>Pilihan B</th>
                                    <th style="width: 110px;">Jawaban</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($result->answers ?? []) as $number => $answer)
                                @php $question = $questions->get((int) $number); @endphp
                                @if($question)
                                    <tr>
                                        <td class="scoring-code">{{ $number }}</td>
                                        @if($isDisc)
                                            @php
                                                $options = $question->question_text ?? [];
                                                $mappingP = $question->dimension_p ?? [];
                                                $mappingK = $question->dimension_k ?? [];
                                                $most = (int) ($answer['p'] ?? 0);
                                                $least = (int) ($answer['k'] ?? 0);
                                            @endphp
                                            <td>
                                                @foreach($options as $optionIndex => $text)
                                                    <div>{{ $optionIndex + 1 }}. {{ $text }}</div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <span class="scoring-chip"><b>P</b> {{ $most ?: '-' }} ({{ $mappingP[(string) $most] ?? '-' }})</span>
                                                <span class="scoring-chip alt"><b>K</b> {{ $least ?: '-' }} ({{ $mappingK[(string) $least] ?? '-' }})</span>
                                            </td>
                                        @else
                                            <td>{{ $question->option_a }}</td>
                                            <td>{{ $question->option_b }}</td>
                                            <td><span class="scoring-chip"><b>Opsi</b> {{ strtoupper($answer) }}</span></td>
                                        @endif
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        </div>

        <div class="scoring-actions">
            <a href="{{ route('admin.test-results') }}" class="scoring-action primary">&larr; Kembali ke daftar hasil</a>
        </div>
    </div>
</div>
@endsection
