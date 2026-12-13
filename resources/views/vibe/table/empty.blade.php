@blaze

@props([
    'title' =>  __('vibe/table.no_data'),
    'description' => null,
    'colspan' => 100,
])

<tr vibe:table:empty="true" {{ $attributes->twMerge(['class' => 'vibe-table-row vibe-table-empty hover:bg-transparent!']) }}>
    <td colspan="{{ $colspan }}" class="py-12 px-4 text-center">
        <div class="flex flex-col items-center justify-center gap-2 max-w-sm mx-auto">
            @if (isset($icon))
                <div class="text-muted-foreground/60 mb-1">
                    {{ $icon }}
                </div>
            @else
                <div class="size-10 rounded-full bg-muted flex items-center justify-center text-muted-foreground/70 mb-1">
                    <svg aria-hidden="true" class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11.5" cy="11.5" r="9.5"/>
                        <path d="M18.5 18.5L22 22"/>
                    </svg>
                </div>
            @endif

            <p class="text-sm font-semibold text-foreground">{{ $title }}</p>
            
            @if ($description)
                <p class="text-xs text-muted-foreground leading-relaxed">{{ $description }}</p>
            @endif

            @if ($slot->isNotEmpty())
                <div class="mt-2">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </td>
</tr>
