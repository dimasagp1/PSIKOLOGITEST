@extends('layouts.app')

@section('title', 'Rekap Hasil Kandidat - ' . $user->name)

@section('content')
@include('admin.partials.scoring-styles')

@php
    $totalAssigned = $assignments->count();
    $completedCount = $assignments->where('status', 'completed')->count();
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="scoring-shell">
        <div class="scoring-head">
            <div>
                <p class="scoring-kicker">PSIKOLOGITEST &middot; Rekap Profil Kandidat</p>
                <h1 class="scoring-title">{{ $user->name }}</h1>
                <p class="scoring-subtitle">{{ $user->email }} &middot; Progres penugasan: {{ $completedCount }} dari {{ $totalAssigned }} tes selesai</p>
            </div>
            <div class="scoring-meta">
                <strong>{{ $user->has_taken_test ? 'Sudah mengerjakan tes' : 'Belum ada tes selesai' }}</strong>
                <span>Terdaftar: {{ $user->created_at?->format('d M Y') ?? '-' }}</span>
            </div>
        </div>

        <div class="scoring-actions" style="margin-top: 0;">
            <a href="{{ route('admin.test-results') }}" class="scoring-action">&larr; Kembali ke Hasil Tes</a>
            <a href="{{ route('admin.users.assignments', $user) }}" class="scoring-action">Atur Penugasan &amp; Urutan Tes</a>
            <a href="{{ route('admin.users') }}" class="scoring-action">{{ Auth::user()->isAdmin() ? 'Daftar User' : 'Daftar Kandidat' }}</a>
            @if(Auth::user()->isAdmin() && $user->role === 'user' && ($user->has_taken_test || $assignments->whereIn('status', ['in_progress', 'completed'])->isNotEmpty()))
                <button type="button" class="scoring-action" style="border-color: #FDBA74; color: #7C2D12; background: #FFEDD5;"
                        data-toggle="modal" data-target="#resetTestModal{{ $user->id }}">
                    <i class="fas fa-redo" aria-hidden="true"></i> Reset Tes
                </button>
            @endif
        </div>
    </div>

    <div class="scoring-shell">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Tes Kraepelin</h2>
                <p class="scoring-subtitle">
                    @if($kraeplinTest)
                        Selesai {{ $kraeplinTest->created_at?->format('d M Y, H:i') ?? '-' }}
                    @elseif($kraeplinAssignment)
                        Status penugasan: {{ $kraeplinAssignment->status }}
                    @else
                        Belum ditugaskan ke kandidat ini
                    @endif
                </p>
            </div>
            @if($kraeplinTest)
                <div class="scoring-meta">
                    <strong>
                        @if($kraeplinTest->isColumnFormat())
                            {{ $kraeplinTest->correct_answers }} jawaban benar ({{ $kraeplinTest->columnCount() }} kolom)
                        @else
                            {{ $kraeplinTest->correct_answers }}/50 jawaban benar
                        @endif
                    </strong>
                    <span>Waktu: {{ $kraeplinTest->completion_time }} detik</span>
                </div>
            @endif
        </div>

        @if($kraeplinTest)
            @php
                $components = $kraeplinScoring['components'] ?? [];
                $accuracy = $kraeplinTest->analysis_results['accuracy'] ?? null;
                $speed = $kraeplinTest->analysis_results['speed'] ?? null;
                $performanceLevel = $kraeplinTest->analysis_results['performance_level'] ?? '-';
            @endphp

            <div class="scoring-chips mb-3">
                <span class="scoring-chip"><b>Benar</b> {{ $kraeplinTest->correct_answers }}</span>
                <span class="scoring-chip alt"><b>Salah</b> {{ $kraeplinTest->wrong_answers }}</span>
                <span class="scoring-chip alt"><b>Dilewati</b> {{ $kraeplinTest->skipped_answers ?? 0 }}</span>
                @if($accuracy !== null)
                    <span class="scoring-chip"><b>Akurasi</b> {{ $accuracy }}%</span>
                @endif
                @if($speed !== null)
                    <span class="scoring-chip"><b>Kecepatan</b> {{ $speed }}/mnt</span>
                @endif
                <span class="scoring-chip"><b>Performa</b> {{ $performanceLevel }}</span>
            </div>

            @if(!empty($components))
                <div class="scoring-grid">
                    @foreach($components as $key => $component)
                        <div class="scoring-card">
                            <h4>{{ $component['label'] }}</h4>
                            <div class="scoring-value" style="font-size: 18px;">
                                @if($key === 'tianker')
                                    {{ (int) $component['value'] }}
                                @else
                                    {{ number_format((float) $component['value'], 3, ',', '.') }}
                                @endif
                            </div>
                            <p class="scoring-caption">{{ $component['category'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="scoring-actions">
                <a href="{{ route('admin.results.show', $kraeplinTest) }}" class="scoring-action primary">Lihat Detail Kraepelin</a>
                <a href="{{ route('admin.results.download', $kraeplinTest) }}" class="scoring-action">Download PDF</a>
            </div>
        @else
            <div class="scoring-note" style="margin-top: 0;">Belum ada hasil Tes Kraepelin yang selesai.</div>
        @endif
    </div>

    <div class="scoring-shell">
        <div class="scoring-head" style="margin-bottom: 12px;">
            <div>
                <h2 class="scoring-title" style="font-size: 17px;">Tes Psikologis (DISC, PAPI Kostick, MSDT)</h2>
                <p class="scoring-subtitle">Ringkasan dimensi utama untuk masing-masing sub-tes.</p>
            </div>
        </div>

        <div class="scoring-grid">
            @foreach($psychCards as $card)
                @php
                    $assignment = $card['assignment'];
                    $result = $card['result'];
                    $isDone = $result && $result->status === 'completed';
                    $scores = is_array($card['scoring']['final_score'] ?? null) ? $card['scoring']['final_score'] : [];
                @endphp
                <div class="scoring-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px;">
                            <h4 style="font-size: 13px; color: var(--brand-dark);">{{ $card['label'] }}</h4>
                            @if($isDone)
                                <span class="badge badge-success">Selesai</span>
                            @elseif($assignment)
                                <span class="badge badge-secondary">{{ $assignment->status === 'in_progress' ? 'Berlangsung' : 'Belum dimulai' }}</span>
                            @else
                                <span class="badge badge-light">Tidak ditugaskan</span>
                            @endif
                        </div>

                        @if($isDone)
                            @if(!empty($card['narrative']['headline']))
                                <p style="font-size: 13px; font-weight: 600; color: var(--brand-dark); margin: 0 0 4px;">
                                    {{ $card['narrative']['headline'] }}
                                </p>
                            @endif
                            @if(!empty($card['narrative']['summary']))
                                <p class="scoring-caption" style="margin: 0 0 8px; color: var(--ink); font-size: 12px;">
                                    {{ $card['narrative']['summary'] }}
                                </p>
                            @endif
                            <p class="scoring-caption" style="margin: 0 0 10px;">
                                {{ $card['summary'] ?? '-' }} &middot; Selesai {{ $result->completed_at?->format('d M Y, H:i') ?? '-' }}
                            </p>

                            @if($card['type'] === 'disc' && !empty($scores['most']))
                                <div class="scoring-chips mb-2">
                                    @foreach($scores['most'] as $trait => $val)
                                        <span class="scoring-chip"><b>M-{{ $trait }}</b> {{ $val }}</span>
                                    @endforeach
                                </div>
                            @elseif($card['type'] === 'msdt' && !empty($scores['dimensions']))
                                <div class="scoring-chips mb-2">
                                    @foreach($scores['dimensions'] as $code => $dim)
                                        <span class="scoring-chip"><b>{{ $code }}</b> {{ number_format((float) $dim['score'], 1, ',', '.') }}</span>
                                    @endforeach
                                </div>
                            @elseif($card['type'] === 'papi' && !empty($scores))
                                <div class="scoring-chips mb-2">
                                    <span class="scoring-chip"><b>Role</b> {{ $scores['role_total'] ?? 0 }}/{{ $scores['role_expected'] ?? 45 }}</span>
                                    <span class="scoring-chip"><b>Need</b> {{ $scores['need_total'] ?? 0 }}/{{ $scores['need_expected'] ?? 45 }}</span>
                                </div>
                            @endif
                        @else
                            <p class="scoring-caption">Belum ada hasil yang dikumpulkan untuk sub-tes ini.</p>
                        @endif
                    </div>

                    @if($isDone)
                        <div style="display: flex; gap: 6px; flex-wrap: wrap; margin-top: 10px;">
                            <a href="{{ route('admin.psychological-results.show', $result) }}" class="scoring-action primary" style="width: 100%;">
                                <i class="fas fa-eye" aria-hidden="true"></i> Detail &amp; Jawaban
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="scoring-shell">
        <h2 class="scoring-title" style="font-size: 17px; margin-bottom: 8px;">Catatan HR / Psikolog</h2>
        <form action="{{ route('admin.update-notes', $user) }}" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="candidate_admin_notes" class="sr-only">Catatan HR / Psikolog</label>
                <textarea id="candidate_admin_notes" name="admin_notes" class="scoring-textarea" rows="3" placeholder="Tulis ringkasan evaluasi, rekomendasi, atau catatan wawancara kandidat...">{{ $user->admin_notes }}</textarea>
            </div>
            <button type="submit" class="scoring-action primary">
                <i class="fas fa-save" aria-hidden="true"></i> Simpan Catatan
            </button>
        </form>
    </div>
</div>

@if(Auth::user()->isAdmin() && $user->role === 'user')
    @include('admin.partials.reset-test-modal', ['user' => $user, 'assignments' => $assignments])
@endif
@endsection
