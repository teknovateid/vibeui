@aware(['tableName', 'primaryKey', 'isTailwind', 'isBootstrap', 'localisationPath'])
@props(['row', 'rowIndex'])

@php
    $tdAttributes = $this->getBulkActionsTdAttributes;
    $tdCheckboxAttributes = $this->getBulkActionsTdCheckboxAttributes;
@endphp

@if ($this->showBulkActionsSections())
    @php($hasLeftPin = method_exists($this, 'hasLeftPinnedColumns') && $this->hasLeftPinnedColumns())
    <td
        wire:key="{{ $tableName }}-tbody-td-bulk-actions-td-{{ $row->{$primaryKey} }}"
        @if ($hasLeftPin) vibe:datatable:pin="left" @endif
        {{ 
            $attributes->merge($tdAttributes)
                ->class([
                    'vibe-datatable-bulk-cell',
                    'vibe-table-pin-left' => $hasLeftPin,
                    'w-14 min-w-14 px-2 py-3.5 text-center align-middle text-foreground select-none' => ($tdAttributes['default'] ?? true),
                ])
                ->except(['default', 'default-styling', 'default-colors']) 
        }}
    >
        @if ($this->rowIsSelectable($row))
            @php($cbAttrs = $attributes->merge($tdCheckboxAttributes ?? [])->except(['default', 'default-styling', 'default-colors']))
            <div class="flex items-center justify-center">
                <label class="vibe-checkbox relative inline-flex size-4 shrink-0 items-center justify-center rounded-sm cursor-pointer select-none has-disabled:opacity-50 has-disabled:cursor-not-allowed" wire:key="{{ $tableName . '-selectedItems-' . $row->{$primaryKey} }}" x-show="!currentlyReorderingStatus">
                    <input
                        type="checkbox"
                        value="{{ $row->{$primaryKey} }}"
                        aria-label="{{ __($localisationPath.'row').' '.$row->{$primaryKey} }}"
                        {{ $cbAttrs->class(['peer absolute inset-0 m-0 h-full w-full cursor-pointer appearance-none opacity-0 z-10']) }}
                    />
                    <span aria-hidden="true" class="flex size-4 items-center justify-center rounded-sm border border-input dark:border-foreground/30 bg-transparent text-primary-foreground transition-colors peer-checked:border-primary peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-background peer-checked:[&_svg]:opacity-100">
                        <svg class="size-3 opacity-0 transition-opacity" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 8.5 6.5 11.5 12.5 4.5" /></svg>
                    </span>
                </label>
            </div>
        @endif
    </td>
@endif
