
@if ($paginator->hasPages())

    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();

        $pages = collect()
            // First 3 pages
            ->merge(range(1, min(3, $lastPage)))

            // Current page with previous and next
            ->merge(range(
                max(1, $currentPage - 1),
                min($lastPage, $currentPage + 1)
            ))

            // Last 2 pages
            ->merge(range(
                max(1, $lastPage - 1),
                $lastPage
            ))
            ->unique()
            ->sort()
            ->values();
    @endphp

    <nav aria-label="Pagination" class="cms-pagination">

        <ul class="pagination justify-content-center align-items-center flex-nowrap mb-0">

            {{-- Previous Page --}}
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span
                        class="page-link"
                        aria-disabled="true"
                        aria-label="Previous page"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </span>
                @else
                    <a
                        class="page-link"
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="Previous page"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif
            </li>

            {{-- Page Numbers --}}
            @foreach ($pages as $index => $page)

                {{-- Ellipsis --}}
                @if ($index > 0 && $page > ($pages[$index - 1] + 1))
                    <li class="page-item disabled pagination-ellipsis">
                        <span class="page-link" aria-hidden="true">...</span>
                    </li>
                @endif

                {{-- Page Link --}}
                <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">

                    @if ($page == $currentPage)
                        <span class="page-link" aria-current="page">
                            {{ $page }}
                        </span>
                    @else
                        <a
                            class="page-link"
                            href="{{ $paginator->url($page) }}"
                            aria-label="Go to page {{ $page }}"
                        >
                            {{ $page }}
                        </a>
                    @endif

                </li>

            @endforeach

            {{-- Next Page --}}
            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">

                @if ($paginator->hasMorePages())
                    <a
                        class="page-link"
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="Next page"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span
                        class="page-link"
                        aria-disabled="true"
                        aria-label="Next page"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @endif

            </li>

        </ul>

    </nav>

    <style>
        .cms-pagination {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 5px 2px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .cms-pagination::-webkit-scrollbar {
            display: none;
        }

        .cms-pagination .pagination {
            display: flex;
            flex-wrap: nowrap !important;
            justify-content: center;
            gap: 5px;
            width: max-content;
            min-width: 100%;
            padding: 0;
        }

        .cms-pagination .page-item {
            flex: 0 0 auto;
        }

        .cms-pagination .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 5px 10px;
            border-radius: 9px !important;
            font-size: 13px;
            font-weight: 600;
            color: var(--bs-body-color);
            background-color: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            text-decoration: none;
            box-shadow: none;
            transition: all .2s ease;
        }

        .cms-pagination .page-link:hover {
            color: #fff;
            background-color: #b9955b;
            border-color: #b9955b;
        }

        .cms-pagination .page-item.active .page-link {
            color: #fff;
            background-color: #b9955b;
            border-color: #b9955b;
        }

        .cms-pagination .page-item.disabled .page-link {
            color: var(--bs-secondary-color);
            background-color: var(--bs-tertiary-bg);
            opacity: .55;
            pointer-events: none;
        }

        .cms-pagination .pagination-ellipsis .page-link {
            min-width: 24px;
            padding-left: 3px;
            padding-right: 3px;
            border-color: transparent;
            background: transparent;
        }

        @media (max-width: 576px) {
            .cms-pagination .pagination {
                justify-content: flex-start;
                gap: 4px;
            }

            .cms-pagination .page-link {
                min-width: 32px;
                height: 32px;
                padding: 4px 8px;
                font-size: 12px;
                border-radius: 7px !important;
            }

            .cms-pagination .pagination-ellipsis .page-link {
                min-width: 18px;
                padding-left: 2px;
                padding-right: 2px;
            }
        }
    </style>

@endif
