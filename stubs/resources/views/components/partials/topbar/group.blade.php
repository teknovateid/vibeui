@php
    $isGroupActive = request()->routeIs('[route].*');
@endphp
<li class="topbar-dropdown{{ $isGroupActive ? ' is-active' : '' }}">
    <button
        type="button"
        class="topbar-subtrigger topbar-submenu-trigger inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium leading-tight transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring {{ $isGroupActive ? 'bg-nav-active-bg text-nav-active-fg font-semibold shadow-[inset_0_0_0_1px_color-mix(in_oklab,var(--border)_85%,transparent)]' : 'text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg' }}"
        popovertarget="topbar-sub-{{ str()->slug('[route]') }}"
        aria-expanded="false"
        aria-controls="topbar-sub-{{ str()->slug('[route]') }}"
    >
        <span>[Title]</span>
        <svg class="size-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </button>
    <ul id="topbar-sub-{{ str()->slug('[route]') }}" class="topbar-submenu fixed inset-auto m-0 z-60 hidden [&:popover-open]:grid [&.\:popover-open]:grid min-w-54 max-w-[min(46rem,calc(100dvw-2rem))] p-2 gap-0.5 list-none rounded-2xl bg-popover text-popover-foreground border border-border shadow-xl">
        <li>
            <a href="{{ route('[route].index') }}" wire:navigate class="topbar-link flex w-full items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-medium no-underline transition-colors text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg aria-[current=page]:bg-nav-active-bg aria-[current=page]:text-nav-active-fg aria-[current=page]:font-semibold" @if (request()->routeIs('[route].index')) aria-current="page" @endif>
                List [Title]
            </a>
        </li>
        <li>
            <a href="{{ route('[route].create') }}" wire:navigate class="topbar-link flex w-full items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-medium no-underline transition-colors text-muted-foreground hover:bg-nav-hover-bg hover:text-nav-hover-fg aria-[current=page]:bg-nav-active-bg aria-[current=page]:text-nav-active-fg aria-[current=page]:font-semibold" @if (request()->routeIs('[route].create')) aria-current="page" @endif>
                Create [Title]
            </a>
        </li>
    </ul>
</li>
