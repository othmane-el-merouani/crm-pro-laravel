@if ($paginator->hasPages())
<nav style="display:flex;align-items:center;justify-content:space-between">
    <div style="font-size:13px;color:var(--text-muted)">
        Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
        of {{ $paginator->total() }} results
    </div>
    <div style="display:flex;gap:6px">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span style="padding:6px 14px;border-radius:8px;background:var(--bg-hover);color:var(--text-muted);font-size:13px;cursor:not-allowed;opacity:0.5">
                ← Prev
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="padding:6px 14px;border-radius:8px;background:var(--bg-hover);color:var(--text-primary);font-size:13px;text-decoration:none;transition:background 0.2s"
               onmouseover="this.style.background='rgba(108,99,255,0.15)'"
               onmouseout="this.style.background='var(--bg-hover)'">
                ← Prev
            </a>
        @endif

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="padding:6px 14px;border-radius:8px;background:var(--accent);color:white;font-size:13px;text-decoration:none;font-weight:500;transition:opacity 0.2s"
               onmouseover="this.style.opacity='0.85'"
               onmouseout="this.style.opacity='1'">
                Next →
            </a>
        @else
            <span style="padding:6px 14px;border-radius:8px;background:var(--bg-hover);color:var(--text-muted);font-size:13px;cursor:not-allowed;opacity:0.5">
                Next →
            </span>
        @endif
    </div>
</nav>
@endif