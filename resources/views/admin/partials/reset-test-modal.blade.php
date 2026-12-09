@php
    $assignmentsByType = ($assignments ?? $user->testAssignments)
        ->where('status', '!=', 'cancelled')
        ->keyBy('test_type');
    $hasKraeplin = $user->kraeplinTests->isNotEmpty()
        || in_array($assignmentsByType->get('kraeplin')?->status, ['in_progress', 'completed'], true);
    $psychResultsByType = $user->psychologicalTestResults->keyBy('test_type');

    $resettableTests = [];
    foreach (config('tests') as $type => $cfg) {
        $assign = $assignmentsByType->get($type);
        $hasData = $type === 'kraeplin'
            ? $hasKraeplin
            : ($psychResultsByType->has($type) || in_array($assign?->status, ['in_progress', 'completed'], true));

        $resettableTests[$type] = [
            'label' => $cfg['label'] ?? strtoupper($type),
            'has_data' => $hasData,
            'status' => $assign?->status ?? ($hasData ? 'completed' : 'none'),
        ];
    }
    $hasAnyResettable = collect($resettableTests)->contains('has_data', true) || $user->has_taken_test;
@endphp

<div class="modal fade" id="resetTestModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: #9A3412; color: #FFFFFF;">
                <h5 class="modal-title">
                    <i class="fas fa-redo mr-2"></i>Reset Tes &mdash; {{ $user->name }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <form action="{{ route('admin.users.reset-test', $user) }}" method="POST" class="js-reset-test-form">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning small mb-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Hasil tes yang direset akan dihapus permanen, sedangkan penugasan dikembalikan ke status <strong>Ditugaskan</strong> agar peserta dapat mengerjakan ulang.
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold d-block mb-2">Pilihan Reset</label>
                        <div class="custom-control custom-radio mb-2">
                            <input type="radio" id="resetScopeAll{{ $user->id }}" name="scope" value="all"
                                   class="custom-control-input js-reset-scope" data-box="#resetBox{{ $user->id }}" checked>
                            <label class="custom-control-label font-weight-bold" for="resetScopeAll{{ $user->id }}">
                                Reset Seluruh Tes
                                <small class="d-block text-muted font-weight-normal">Menghapus semua hasil Kraepelin, DISC, PAPI Kostick, dan MSDT milik peserta ini.</small>
                            </label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="resetScopeSelected{{ $user->id }}" name="scope" value="selected"
                                   class="custom-control-input js-reset-scope" data-box="#resetBox{{ $user->id }}">
                            <label class="custom-control-label font-weight-bold" for="resetScopeSelected{{ $user->id }}">
                                Pilih Tes Tertentu Saja
                                <small class="d-block text-muted font-weight-normal">Hanya mereset sub-tes yang dicentang; hasil tes lainnya tetap aman.</small>
                            </label>
                        </div>
                    </div>

                    <div id="resetBox{{ $user->id }}" class="border rounded p-3 bg-light" style="display: none;">
                        <p class="small font-weight-bold text-muted mb-2">Centang tes yang ingin direset:</p>
                        @foreach($resettableTests as $type => $info)
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox"
                                       class="custom-control-input js-reset-test-check"
                                       id="resetTest_{{ $user->id }}_{{ $type }}"
                                       name="tests[]"
                                       value="{{ $type }}"
                                       @if(!$info['has_data']) disabled @endif>
                                <label class="custom-control-label d-flex justify-content-between align-items-center" for="resetTest_{{ $user->id }}_{{ $type }}">
                                    <span class="{{ $info['has_data'] ? '' : 'text-muted' }}">{{ $info['label'] }}</span>
                                    @if($info['status'] === 'completed')
                                        <span class="admin-pill admin-pill--green ml-2">Selesai</span>
                                    @elseif($info['status'] === 'in_progress')
                                        <span class="admin-pill admin-pill--amber ml-2">Berlangsung</span>
                                    @elseif($info['has_data'])
                                        <span class="admin-pill admin-pill--teal ml-2">Ada Data</span>
                                    @else
                                        <span class="small text-muted ml-2">Belum ada hasil</span>
                                    @endif
                                </label>
                            </div>
                        @endforeach
                        @if(!$hasAnyResettable)
                            <p class="small text-muted mb-0">Peserta ini belum memiliki hasil tes yang perlu direset.</p>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-redo mr-1"></i> Reset Tes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@once
    @push('scripts')
    <script>
    document.addEventListener('change', function (e) {
        if (!e.target.classList.contains('js-reset-scope')) return;
        const form = e.target.closest('form');
        const box = document.querySelector(e.target.getAttribute('data-box'));
        if (!form || !box) return;
        const isSelected = e.target.value === 'selected' && e.target.checked;
        box.style.display = isSelected ? 'block' : 'none';
    });

    document.addEventListener('submit', function (e) {
        if (!e.target.classList.contains('js-reset-test-form')) return;
        const scope = e.target.querySelector('input[name="scope"]:checked')?.value || 'all';
        if (scope === 'selected') {
            const checkedCount = e.target.querySelectorAll('.js-reset-test-check:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Pilih minimal satu jenis tes yang ingin direset.');
                return;
            }
            if (!confirm('Reset tes yang dipilih? Hasil tes tersebut akan dihapus permanen.')) {
                e.preventDefault();
            }
        } else {
            if (!confirm('Reset SELURUH data tes user ini? Semua hasil tes yang sudah selesai akan dihapus permanen.')) {
                e.preventDefault();
            }
        }
    });
    </script>
    @endpush
@endonce
