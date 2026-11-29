@blaze(fold: true)

<tfoot {{ $attributes->twMerge(['class' => 'table-foot border-t-2 border-table-border bg-table-footer font-medium text-xs text-table-header-foreground']) }}>
    <tr>
        {{ $slot }}
    </tr>
</tfoot>
