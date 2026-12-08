@extends('layouts.app')

@section('title', 'Detail Hasil ' . config('tests.' . $result->test_type . '.label', $result->test_type))

@section('content')
@include('admin.partials.scoring-styles')

@php
    $label = config('tests.' . $result->test_type . '.label', $result->test_type);
    $scores = is_array($scoring['final_score'] ?? null) ? $scoring['final_score'] : [];
    $meta = $scores['meta'] ?? [];
    $isDisc = $result->test_type === 'disc';
    $hasNarrativeAnswers = !isset($narrative['has_answers']) || (bool) $narrative['has_answers'];
@endphp

<div class="container-fluid scoring-page-stack">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Header Hasil Psikologis (Seragam dengan Detail Kraepelin) -->
    <section class="scoring-shell" aria-label="Ringkasan identitas dan status tes psikologis">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <p class="scoring-kicker">PSIKOLOGITEST &middot; Detail Hasil {{ $label }}</p>
                <h1 class="scoring-title">Hasil {{ $label }}</h1>
                <p class="scoring-subtitle">
                    {{ $result->user->name }} &middot; {{ $result->user->email }} &middot;
                    Selesai {{ $result->completed_at?->format('d M Y, H:i') ?? '-' }}
                </p>
            </div>
            <div class="scoring-head-actions">
                <a href="{{ route('admin.test-results') }}" class="scoring-action">&larr; Hasil Tes</a>
                <a href="{{ route('admin.users.results', $result->user) }}" class="scoring-action">
                    <i class="fas fa-id-card mr-1" aria-hidden="true"></i> Rekap Kandidat
                </a>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px; padding-top: 12px; border-top: 1px solid var(--line);">
            <span class="scoring-chip">
                <b>Status</b> {{ $result->status === 'completed' ? 'Selesai' : $result->status }}
            </span>

            @if(!$hasNarrativeAnswers)
                <span class="scoring-chip alt">
                    <b>Catatan Data</b> Belum ada jawaban diisikan
                </span>
            @elseif($result->test_type === 'msdt' && !empty($scores['style']))
                <span class="scoring-chip">
                    <b>Gaya Dominan</b> {{ $scores['style'] }}
                </span>
            @elseif($result->test_type === 'papi' && !empty($scores))
                <span class="scoring-chip">
                    <b>Total Terisi</b> Role {{ $scores['role_total'] ?? 0 }}/{{ $scores['role_expected'] ?? 45 }} &middot; Need {{ $scores['need_total'] ?? 0 }}/{{ $scores['need_expected'] ?? 45 }}
                </span>
            @elseif($isDisc && !empty($scores['position_change']))
                @php
                    $topChange = $scores['position_change'];
                    arsort($topChange);
                    $topTrait = array_key_first($topChange);
                @endphp
                @if($topTrait)
                    <span class="scoring-chip">
                        <b>Dimensi Dominan</b> {{ $topTrait }}
                    </span>
                @endif
            @endif
        </div>
    </section>

    <!-- Ringkasan Analisis -->
    @if(!empty($narrative))
        <section class="scoring-shell" aria-label="Ringkasan analisis tes">
            <div class="scoring-head" style="margin-bottom: 12px;">
                <div>
                    <h2 class="scoring-title" style="font-size: 17px;">Ringkasan Analisis</h2>
                    <p class="scoring-subtitle">Interpretasi profil kandidat berdasarkan pola jawaban pada {{ $label }}.</p>
                </div>
            </div>

            <div class="scoring-card" style="background: var(--brand-soft); border-color: var(--brand-line);">
                <div style="font-size: 16px; font-weight: 600; color: var(--brand-dark);">{{ $narrative['headline'] }}</div>
                <p style="margin: 6px 0 0; font-size: 13px; color: var(--ink); line-height: 1.55;">{{ $narrative['summary'] }}</p>

                @if(!empty($narrative['strengths']) || !empty($narrative['attention']))
                    <div class="scoring-grid" style="margin-top: 12px;">
                        <div class="scoring-card" style="background: #ffffff;">
                            <h4>Kelebihan Utama</h4>
                            <p class="scoring-caption" style="color: var(--ink); font-size: 12px; margin-top: 6px;">{{ $narrative['strengths'] }}</p>
                        </div>
                        <div class="scoring-card" style="background: #ffffff;">
                            <h4>Perlu Diperhatikan</h4>
                            <p class="scoring-caption" style="color: var(--ink); font-size: 12px; margin-top: 6px;">{{ $narrative['attention'] }}</p>
                        </div>
                    </div>
                @endif

                @if(!empty($narrative['high_dims']) || !empty($narrative['low_dims']))
                    <div class="scoring-chips" style="margin-top: 12px;">
                        @foreach(($narrative['high_dims'] ?? []) as $dim)
                            <span class="scoring-chip"><b>Tinggi</b> {{ $dim }}</span>
                        @endforeach
                        @foreach(($narrative['low_dims'] ?? []) as $dim)
                            <span class="scoring-chip alt"><b>Rendah</b> {{ $dim }}</span>
                        @endforeach
                    </div>
                @endif

                @if(!empty($narrative['top_aspects']) || !empty($narrative['low_aspects']))
                    <div class="scoring-grid" style="margin-top: 12px;">
                        <div class="scoring-card" style="background: #ffffff;">
                            <h4>Aspek Menonjol (Skor Tinggi)</h4>
                            <div class="scoring-chips" style="margin-top: 8px;">
                                @foreach(($narrative['top_aspects'] ?? []) as $aspect)
                                    <span class="scoring-chip"><b>{{ $aspect['code'] }}</b> {{ $aspect['name'] }} ({{ $aspect['score'] }}/9)</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="scoring-card" style="background: #ffffff;">
                            <h4>Aspek Skor Rendah</h4>
                            <div class="scoring-chips" style="margin-top: 8px;">
                                @foreach(($narrative['low_aspects'] ?? []) as $aspect)
                                    <span class="scoring-chip alt"><b>{{ $aspect['code'] }}</b> {{ $aspect['name'] }} ({{ $aspect['score'] }}/9)</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Rincian Skor Sub-Tes -->
    <section class="scoring-shell" aria-label="Rincian skoring sub-tes">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Rincian Skoring {{ $label }}</h2>
                <p class="scoring-subtitle">Distribusi skor mentah dan grafik dimensi per aspek.</p>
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
                <p class="scoring-help">Rentang posisi {{ config('scoring.disc.scale.min') }} sampai {{ config('scoring.disc.scale.max') }}. Posisi dihitung dari frekuensi pilihan pada masing-masing aspek.</p>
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
                <div class="scoring-grid-2">
                    <div>
                        <h3>Role</h3>
                        <div class="scoring-table-wrap">
                            <table class="scoring-table">
                                <thead>
                                    <tr><th>Kode</th><th>Aspek</th><th>Skor</th><th style="width: 38%;">Grafik</th></tr>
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

                    <div>
                        <h3>Need</h3>
                        <div class="scoring-table-wrap">
                            <table class="scoring-table">
                                <thead>
                                    <tr><th>Kode</th><th>Aspek</th><th>Skor</th><th style="width: 38%;">Grafik</th></tr>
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
                    <strong>{{ (isset($narrative['has_answers']) && !$narrative['has_answers']) ? 'Belum cukup data jawaban' : ($scores['style'] ?? '-') }}</strong>
                </div>
                <p class="scoring-help" style="margin-top: 8px;">Tinggi bila skor dimensi di atas {{ config('scoring.msdt.high_threshold') }}.</p>
            </div>
        @else
            <div class="scoring-section" style="border-top: 0; margin-top: 0; padding-top: 0;">
                <div class="scoring-note" style="margin-top: 0;">Belum ada perhitungan skor untuk tes ini. Jawaban tetap disimpan sebagai data mentah.</div>
            </div>
        @endif

        @if(!empty($scoring['interpretation']))
            <p class="scoring-note">{{ $scoring['interpretation'] }}</p>
        @endif
    </section>

    <!-- Daftar Jawaban Peserta -->
    <section class="scoring-shell" aria-label="Jawaban peserta">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Jawaban Peserta</h2>
                <p class="scoring-subtitle">Klik tombol di bawah untuk meninjau pilihan per nomor soal.</p>
            </div>
        </div>

        <details>
            <summary class="scoring-summary-toggle">
                <i class="fas fa-chevron-right scoring-chevron" aria-hidden="true"></i>
                <span>Lihat kembali jawaban ({{ count($result->answers ?? []) }} nomor tersimpan)</span>
            </summary>
            <div class="scoring-table-wrap" style="margin-top: 12px;">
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

        <div class="scoring-actions">
            <a href="{{ route('admin.test-results') }}" class="scoring-action primary">&larr; Kembali ke daftar hasil</a>
            <a href="{{ route('admin.users.results', $result->user) }}" class="scoring-action">Rekap Kandidat</a>
        </div>
    </section>
</div>
@endsection
