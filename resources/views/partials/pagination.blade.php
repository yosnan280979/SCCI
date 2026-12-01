@if($paginator->hasPages())
    @php
        $en = session('scci_locale') === 'en';
        $queryParams = request()->all();
    @endphp
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            @if($en)
                Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ number_format($paginator->total()) }} records
            @else
                Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ number_format($paginator->total()) }} registros
            @endif
        </div>
        <nav>
            <ul class="pagination mb-0">
                <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                    @php $queryParams['page'] = 1; @endphp
                    <a class="page-link" href="{{ route($routeName, $queryParams) }}">{{ $en ? '« First' : '« Primera' }}</a>
                </li>
                <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                    @php $queryParams['page'] = max(1, $paginator->currentPage() - 1); @endphp
                    <a class="page-link" href="{{ route($routeName, $queryParams) }}">‹</a>
                </li>
                <li class="page-item disabled">
                    <span class="page-link">{{ $en ? 'Page' : 'Página' }} {{ $paginator->currentPage() }} {{ $en ? 'of' : 'de' }} {{ $paginator->lastPage() }}</span>
                </li>
                <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                    @php $queryParams['page'] = min($paginator->lastPage(), $paginator->currentPage() + 1); @endphp
                    <a class="page-link" href="{{ route($routeName, $queryParams) }}">›</a>
                </li>
                <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                    @php $queryParams['page'] = $paginator->lastPage(); @endphp
                    <a class="page-link" href="{{ route($routeName, $queryParams) }}">{{ $en ? 'Last »' : 'Última »' }}</a>
                </li>
            </ul>
        </nav>
    </div>
@endif
