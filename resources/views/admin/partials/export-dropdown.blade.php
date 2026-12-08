@php
    $btnClass = $btnClass ?? 'btn btn-sm btn-primary';
    $btnStyle = $btnStyle ?? 'background: var(--dash-accent); border-color: var(--dash-accent);';
    $label = $label ?? 'Export CSV';
    $searchParam = !empty($search ?? '') ? ['search' => $search] : [];
@endphp

<div class="btn-group {{ !empty($block) ? 'w-100' : '' }}">
    <button type="button" class="{{ $btnClass }} dropdown-toggle {{ !empty($block) ? 'w-100 text-left d-flex justify-content-between align-items-center' : '' }}" data-toggle="dropdown" aria-expanded="false" style="{{ $btnStyle }}">
        <span><i class="fas fa-file-csv mr-1"></i> {{ $label }}</span>
    </button>
    <div class="dropdown-menu {{ !empty($block) ? 'w-100' : 'dropdown-menu-right' }}">
        <h6 class="dropdown-header">Pilih Jenis Export (Excel)</h6>
        <a class="dropdown-item" href="{{ route('admin.export-results', array_merge(['type' => 'all'], $searchParam)) }}">
            <i class="fas fa-users mr-2 text-muted"></i> Semua Tes (Rekap Kandidat)
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="{{ route('admin.export-results', array_merge(['type' => 'kraeplin'], $searchParam)) }}">
            <i class="fas fa-calculator mr-2 text-muted"></i> Detail Tes Kraepelin
        </a>
        <a class="dropdown-item" href="{{ route('admin.export-results', array_merge(['type' => 'disc'], $searchParam)) }}">
            <i class="fas fa-clipboard-list mr-2 text-muted"></i> Detail DISC
        </a>
        <a class="dropdown-item" href="{{ route('admin.export-results', array_merge(['type' => 'papi'], $searchParam)) }}">
            <i class="fas fa-clipboard-list mr-2 text-muted"></i> Detail PAPI Kostick
        </a>
        <a class="dropdown-item" href="{{ route('admin.export-results', array_merge(['type' => 'msdt'], $searchParam)) }}">
            <i class="fas fa-clipboard-list mr-2 text-muted"></i> Detail MSDT
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item small text-muted" href="{{ route('admin.export-results', array_merge(['type' => ($activeType ?? 'all') ?: 'all', 'sep' => 'comma'], $searchParam)) }}">
            <i class="fas fa-table mr-2"></i> Unduh format koma (Google Sheets)
        </a>
    </div>
</div>
