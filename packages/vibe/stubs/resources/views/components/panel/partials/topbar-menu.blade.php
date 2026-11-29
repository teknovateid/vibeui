<li>
    <a href="{{ route('[path].index') }}" wire:navigate class="topbar-link" @if (request()->routeIs('[path].index')) aria-current="page" @endif>
        [Title]
    </a>
</li>
