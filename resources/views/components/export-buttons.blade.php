@props(['pdf', 'docx', 'xlsx'])
{{-- PDF / Word / Excel buttons with symbols. Pass the three URLs. --}}
<span class="psd-exports" role="group" aria-label="Print or export">
    <a href="{{ $pdf }}" target="_blank" class="psd-exp psd-exp-pdf" title="Download PDF">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M9.5 16.5h1.2a1.2 1.2 0 0 0 0-2.4H9.5v4.2M13.5 18.3v-4.2h1a2.1 2.1 0 0 1 0 4.2z" stroke-width="1.2"/></svg>
        <span>PDF</span>
    </a>
    <a href="{{ $docx }}" target="_blank" class="psd-exp psd-exp-doc" title="Download Word">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M9 12l1.2 5 1.8-4.5 1.8 4.5 1.2-5" stroke-width="1.3"/></svg>
        <span>Word</span>
    </a>
    <a href="{{ $xlsx }}" target="_blank" class="psd-exp psd-exp-xls" title="Download Excel">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h16M4 15h16M10 4v16"/></svg>
        <span>Excel</span>
    </a>
</span>
