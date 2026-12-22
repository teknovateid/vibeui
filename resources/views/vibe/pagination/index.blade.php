@props([
    'paginator',
    'scrollTo' => 'body',
    'elements' => null,
])

@php
$scrollToJs = $scrollTo !== false ? \Illuminate\Support\Js::from((string) $scrollTo) : null;
$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest({$scrollToJs}) || document.querySelector({$scrollToJs}))?.scrollIntoView()
    JS
    : '';
$resolvedElements = is_array($elements) ? $elements : (method_exists($paginator, 'hasPages') && $paginator->hasPages() && class_exists(\Illuminate\Pagination\UrlWindow::class) && $paginator instanceof \Illuminate\Pagination\LengthAwarePaginator
    ? (function ($window) {
        return array_filter([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ]);
    })(\Illuminate\Pagination\UrlWindow::make($paginator))
    : []);
@endphp

<div {{ ($attributes ?? new \Illuminate\View\ComponentAttributeBag())->twMerge(['class' => 'vibe-pagination']) }}>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="{{ __('vibe/pagination.navigation') }}" class="flex items-center justify-between gap-4">
            <div class="flex justify-between flex-1 sm:hidden gap-2">
                @if ($paginator->onFirstPage())
                    <vibe:button size="sm" variant="secondary" disabled>
                        {!! __('vibe/pagination.previous') !!}
                    </vibe:button>
                @else
                    <vibe:button size="sm" variant="secondary" vibe:shortcut:prev-page="true" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled">
                        {!! __('vibe/pagination.previous') !!}
                    </vibe:button>
                @endif

                @if ($paginator->hasMorePages())
                    <vibe:button size="sm" variant="secondary" vibe:shortcut:next-page="true" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled">
                        {!! __('vibe/pagination.next') !!}
                    </vibe:button>
                @else
                    <vibe:button size="sm" variant="secondary" disabled>
                        {!! __('vibe/pagination.next') !!}
                    </vibe:button>
                @endif
            </div>

            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-muted-foreground">
                        <span>{!! __('vibe/pagination.showing') !!}</span>
                        <span class="font-medium text-foreground">{{ $paginator->firstItem() }}</span>
                        <span>{!! __('vibe/pagination.to') !!}</span>
                        <span class="font-medium text-foreground">{{ $paginator->lastItem() }}</span>
                        <span>{!! __('vibe/pagination.of') !!}</span>
                        <span class="font-medium text-foreground">{{ $paginator->total() }}</span>
                        <span>{!! __('vibe/pagination.results') !!}</span>
                    </p>
                </div>

                <div>
                    <span class="relative z-0 inline-flex rtl:flex-row-reverse gap-1.5 items-center">
                        
                        @if ($paginator->onFirstPage())
                            <vibe:button size="icon-sm" variant="secondary" disabled aria-label="{{ __('vibe/pagination.previous') }}">
                                <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 19l-7-7 7-7" />
                                </svg>
                            </vibe:button>
                        @else
                            <vibe:button size="icon-sm" variant="secondary" vibe:shortcut:prev-page="true" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" aria-label="{{ __('vibe/pagination.previous') }}">
                                <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 19l-7-7 7-7" />
                                </svg>
                            </vibe:button>
                        @endif

                        @foreach ($resolvedElements as $element)
                            @if (is_string($element))
                                <vibe:button size="sm" variant="secondary" class="min-w-8" disabled aria-hidden="true" tabindex="-1">{{ $element }}</vibe:button>
                            @endif

                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <vibe:button size="sm" class="min-w-8" variant="primary" aria-current="page" aria-label="{{ __('vibe/pagination.goto_page', ['page' => $page]) }}" wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">{{ $page }}</vibe:button>
                                    @else
                                        <vibe:button size="sm" variant="secondary" class="min-w-8" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}" aria-label="{{ __('vibe/pagination.goto_page', ['page' => $page]) }}">{{ $page }}</vibe:button>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach

                        @if ($paginator->hasMorePages())
                            <vibe:button size="icon-sm" variant="secondary" vibe:shortcut:next-page="true" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" aria-label="{{ __('vibe/pagination.next') }}">
                                <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            </vibe:button>
                        @else
                            <vibe:button size="icon-sm" variant="secondary" disabled aria-label="{{ __('vibe/pagination.next') }}">
                                <svg class="size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            </vibe:button>
                        @endif
                    </span>
                </div>
            </div>
        </nav>
    @endif
</div>
