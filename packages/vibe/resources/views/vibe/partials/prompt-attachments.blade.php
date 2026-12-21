@blaze

@props([
    'lightbox' => true,
    'previewAria' => 'Preview image :name',
    'removeAria' => 'Remove :name',
    'paddingClass' => 'px-3 pt-3 pb-1',
])

<template x-if="files.length > 0">
    <div class="vibe-prompt-attachments {{ $paddingClass }} flex flex-wrap items-center gap-2">
        <template x-for="(item, idx) in files" :key="item.id">
            <div class="relative group/att shrink-0">
                {{-- Image Thumbnail --}}
                <template x-if="item.isImage && item.previewUrl">
                    <div class="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs ring-1 ring-inset ring-foreground/5">
                        @if ($lightbox)
                            <button
                                type="button"
                                @click="openLightbox(idx)"
                                class="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                :aria-label="@js($previewAria).replace(':name', item.name)"
                                :title="item.name"
                            >
                                <img :src="item.previewUrl" :alt="item.name" class="size-full object-cover transition-transform duration-200 group-hover/att:scale-105" />
                            </button>
                        @else
                            <img :src="item.previewUrl" :alt="item.name" class="size-full object-cover" />
                        @endif
                    </div>
                </template>

                {{-- Non-Image File Tile (Matches size-16 square preview geometry) --}}
                <template x-if="!item.isImage || !item.previewUrl">
                    <div
                        class="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs p-1.5 flex flex-col justify-between text-left select-none"
                        :title="`${item.name} (${item.size})`"
                    >
                        <div class="flex items-center gap-1 min-w-0 pr-1">
                            <div class="size-5 rounded-md bg-background/85 border border-border/80 flex items-center justify-center shrink-0 text-muted-foreground">
                                <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <span class="text-[9px] font-bold leading-none tracking-tight uppercase text-muted-foreground truncate" x-text="item.ext.slice(0, 4)"></span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-medium text-foreground leading-tight truncate" x-text="item.name"></p>
                            <p class="text-[9px] text-muted-foreground leading-tight truncate tabular-nums mt-0.5" x-text="item.size"></p>
                        </div>
                    </div>
                </template>

                {{-- Remove Attachment Button --}}
                <button
                    type="button"
                    x-show="!isDisabled && !isReadonly"
                    @click.stop="removeFile(idx)"
                    class="absolute -top-1.5 -right-1.5 size-5 rounded-full bg-background/95 dark:bg-card/95 border border-border/90 shadow-sm flex items-center justify-center text-muted-foreground hover:text-destructive hover:border-destructive/50 hover:bg-background transition-all cursor-pointer opacity-90 hover:opacity-100 focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring before:content-[''] before:absolute before:-inset-1"
                    :aria-label="@js($removeAria).replace(':name', item.name)"
                    :title="@js($removeAria).replace(':name', item.name)"
                >
                    <svg class="size-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </template>
    </div>
</template>
