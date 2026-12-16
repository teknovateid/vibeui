<li>
    <a href="{{ route('[route].index') }}" wire:navigate class="topbar-link w-full inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-medium leading-tight no-underline transition-colors cursor-pointer text-header-foreground/75 hover:bg-nav-hover-bg hover:text-nav-hover-fg aria-[current=page]:bg-nav-active-bg aria-[current=page]:text-nav-active-fg aria-[current=page]:font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring" @if (request()->routeIs('[route].*')) aria-current="page" @endif>
        [Title]
    </a>
</li>
