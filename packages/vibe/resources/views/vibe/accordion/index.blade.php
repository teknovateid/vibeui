@blaze

@props([
    'type' => 'single', // 'single' | 'multiple'
    'collapsible' => true, // Pada mode single, apakah item yang sedang aktif bisa ditutup kembali
    'selected' => null, // Item yang terbuka di awal (string untuk single, string|array untuk multiple)
    'value' => null, // Alias untuk selected
    'default' => null, // Alias untuk selected
    'variant' => 'default', // 'default' | 'separated' | 'card' | 'flush' | 'filled' | 'muted'
    'size' => 'md', // 'xs' | 'sm' | 'md' | 'lg' | 'xl'
    'chevron' => true, // Tampilkan chevron icon
    'chevronPosition' => 'right', // 'right' | 'left'
    'disabled' => false,
    'id' => null,
    'animation' => 'auto',
])

@php
    $accId = $id ?? uniqid('accordion-');
    $initialRaw = $selected ?? $value ?? $default;

    if ($type === 'multiple') {
        $initialSelected = is_array($initialRaw) ? $initialRaw : ($initialRaw !== null && $initialRaw !== '' ? [$initialRaw] : []);
    } else {
        $initialSelected = is_array($initialRaw) ? ($initialRaw[0] ?? null) : $initialRaw;
    }

    $variantClasses = match ($variant) {
        'separated', 'card' => 'vibe-accordion-separated space-y-3',
        'flush' => 'vibe-accordion-flush divide-y divide-border border-b border-border',
        'filled', 'muted' => 'divide-y divide-border/60 bg-muted/35 border border-border/70 overflow-hidden',
        default => 'divide-y divide-border border border-border bg-card overflow-hidden shadow-2xs',
    };
@endphp

<div
    id="{{ $accId }}"
    {{ $attributes->twMerge(['class' => 'vibe-accordion w-full ' . $variantClasses]) }}
    x-data="{
        type: '{{ $type }}',
        collapsible: {{ $collapsible ? 'true' : 'false' }},
        selected: @js($initialSelected),
        variant: '{{ $variant }}',
        size: '{{ $size }}',
        chevron: {{ $chevron ? 'true' : 'false' }},
        chevronPosition: '{{ $chevronPosition }}',
        accordionDisabled: {{ $disabled ? 'true' : 'false' }},
        animation: @js($animation !== false && $animation !== 'false' && $animation !== 'none'),

        isOpen(val) {
            if (this.type === 'multiple') {
                return Array.isArray(this.selected) && this.selected.includes(val);
            }
            return this.selected === val;
        },

        toggle(val, itemDisabled = false) {
            if (this.accordionDisabled || itemDisabled) return;

            if (this.type === 'multiple') {
                if (!Array.isArray(this.selected)) {
                    this.selected = this.selected ? [this.selected] : [];
                }
                const idx = this.selected.indexOf(val);
                if (idx > -1) {
                    if (!this.collapsible && this.selected.length <= 1) return;
                    this.selected.splice(idx, 1);
                } else {
                    this.selected.push(val);
                }
            } else {
                if (this.selected === val) {
                    if (this.collapsible) {
                        this.selected = null;
                    }
                } else {
                    this.selected = val;
                }
            }

            const opened = this.isOpen(val);
            if (opened && this.animation && window.VibeMotion) {
                this.$nextTick(() => {
                    const container = document.getElementById('accordion-content-' + val);
                    const inner = container?.querySelector('.vibe-accordion-content-inner');
                    if (inner) {
                        window.VibeMotion.play(inner, { opacity: [0.001, 1], y: [4, 0] }, { duration: 0.22, ease: 'outExpo' });
                    }
                });
            }

            this.$dispatch('accordion-change', { 
                value: this.selected, 
                toggled: val,
                isOpen: opened 
            });
        }
    }"
>
    {{ $slot }}
</div>
