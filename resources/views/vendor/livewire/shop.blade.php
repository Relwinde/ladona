@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView({ behavior: 'smooth', block: 'start' })
    JS
    : '';

$pageName = $paginator->getPageName();
@endphp

<div>
    @if ($paginator->hasPages())
        <nav class="d-flex justify-items-center justify-content-between">
            <div class="th-pagination d-sm-none">
                <ul>
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li>
                            <a href="javascript:void(0)" wire:click.prevent="previousPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                        </li>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li>
                            <a href="javascript:void(0)" wire:click.prevent="nextPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                        </li>
                    @else
                        <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="d-none flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">
                <div>
                    <p class="small text-muted">
                        {!! __('De') !!}
                        <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
                        {!! __('à') !!}
                        <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
                        {!! __('sur') !!}
                        <span class="fw-semibold">{{ $paginator->total() }}</span>
                        {!! __('resultats') !!}
                    </p>
                </div>

                <div>
                    <ul class="th-pagination">
                        {{-- Previous Page Link --}}
                        @if ($paginator->onFirstPage())
                            <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                                <span aria-hidden="true">&lsaquo;</span>
                            </li>
                        @else
                            <li>
                                <a href="javascript:void(0)" wire:click.prevent="previousPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <li class="active" wire:key="paginator-{{ $pageName }}-page-{{ $page }}" aria-current="page"><span style="background: #a032a3; color: #ffffff;">{{ $page }}</span></li>
                                    @else
                                        <li wire:key="paginator-{{ $pageName }}-page-{{ $page }}"><a href="javascript:void(0)" wire:click.prevent="gotoPage({{ $page }}, '{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($paginator->hasMorePages())
                            <li>
                                <a href="javascript:void(0)" wire:click.prevent="nextPage('{{ $pageName }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                            </li>
                        @else
                            <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                                <span aria-hidden="true">&rsaquo;</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>
    @endif
</div>
