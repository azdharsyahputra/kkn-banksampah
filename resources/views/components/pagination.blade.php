@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="flex items-center gap-1.5" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300" aria-hidden="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-green-600 hover:text-green-700" aria-label="Halaman sebelumnya">‹</a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 1), min($paginator->lastPage(), $paginator->currentPage() + 1)) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="grid size-8 place-items-center rounded-lg bg-green-800 text-xs font-bold text-white shadow-sm" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 transition hover:border-green-600 hover:text-green-700">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-green-600 hover:text-green-700" aria-label="Halaman berikutnya">›</a>
        @else
            <span class="grid size-8 place-items-center rounded-lg border border-slate-200 bg-slate-50 text-slate-300" aria-hidden="true">›</span>
        @endif
    </nav>
@endif
