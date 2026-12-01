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
                    <div class="size-16 rounded-xl border border-border bg-muted overflow-hidden shadow-2xs">
                        @if ($lightbox)
                            <button
                                type="button"
                                @click="openLightbox(idx)"
                                class="block size-full cursor-zoom-in focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                :aria-label="@js($previewAria).replace(':name', item.name)"
                                :title="item.name"
                            >
                                <img :src="item.previewUrl" :alt="item.name" class="size-full object-cover transition-transform duration-150 group-hover/att:scale-105" />
                            </button>
                        @else
                            <img :src="item.previewUrl" :alt="item.name" class="size-full object-cover" />
                        @endif
                    </div>
                </template>

                {{-- Non-Image File Chip --}}
                <template x-if="!item.isImage || !item.previewUrl">
                    <div class="flex items-center gap-2.5 max-w-56 pl-2.5 pr-7 py-2 rounded-xl border border-border bg-muted/40 text-xs shadow-2xs">
                        <div class="size-8 rounded-lg bg-background border border-border/80 flex flex-col items-center justify-center shrink-0 text-muted-foreground">
                            <svg class="size-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            <span class="text-[8px] font-bold leading-none tracking-tight uppercase mt-0.5" x-text="item.ext.slice(0, 4)"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-foreground truncate" x-text="item.name" :title="item.name"></p>
                            <p class="text-[10px] text-muted-foreground truncate" x-text="item.size"></p>
                        </div>
                    </div>
                </template>

                {{-- Remove Attachment Button --}}
                <button
                    type="button"
                    @click.stop="removeFile(idx)"
                    class="absolute -top-1.5 -right-1.5 size-5 rounded-full bg-background border border-border shadow-xs flex items-center justify-center text-muted-foreground hover:text-destructive hover:border-destructive/50 transition-all cursor-pointer opacity-95 sm:opacity-0 sm:group-hover/att:opacity-100 focus-visible:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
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
